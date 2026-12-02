"""Tạo SQL 40 sản phẩm mỗi nhóm từ trang công khai. Python 3.10+."""

import concurrent.futures
import hashlib
import html
import json
import re
import sys
from html.parser import HTMLParser
from pathlib import Path
from urllib.parse import urljoin, urlsplit
from urllib.request import Request, urlopen

SOURCES = {
       "dien-thoai": ("Điện thoại", [
        "https://cellphones.com.vn/mobile.html",
        "https://cellphones.com.vn/mobile/apple.html",
        "https://cellphones.com.vn/mobile/samsung.html",
        "https://cellphones.com.vn/mobile/xiaomi.html",
        "https://cellphones.com.vn/mobile/oppo.html",
        "https://cellphones.com.vn/mobile/vivo.html",
        "https://cellphones.com.vn/mobile/honor.html",
        "https://cellphones.com.vn/mobile/realme.html",
    ]),
    "laptop": ("Laptop", ["https://gearvn.com/collections/laptop"]),
    "man-hinh": ("Màn hình", ["https://gearvn.com/collections/man-hinh"]),
    "tai-nghe": ("Tai nghe", ["https://gearvn.com/collections/tai-nghe-may-tinh"]),
    "ban-phim": ("Bàn phím", ["https://gearvn.com/collections/ban-phim-co"]),
    "phu-kien": ("Phụ kiện", [
        "https://gearvn.com/collections/chuot-may-tinh",
        "https://gearvn.com/collections/mouse-pad",
    ]),
}

PHONE_BRANDS = (
    r"iphone|samsung|xiaomi|redmi|poco|oppo|vivo|realme|honor|"
    r"nokia|tecno|infinix|oneplus|nothing"
)

CATEGORY_PATTERNS = {
    "dien-thoai": PHONE_BRANDS,
    "laptop": r"laptop|macbook",
    "man-hinh": r"màn hình",
    "tai-nghe": r"tai nghe|headset",
    "ban-phim": r"bàn phím",
    "phu-kien": r"chuột|mouse",
}

PHONE_EXCLUSIONS = (
    r"ốp lưng|bao da|cường lực|miếng dán|tablet|galaxy tab|"
    r"redmi pad|xiaomi pad|đồng hồ|airpods|máy cũ"
)


class Page(HTMLParser):
    def __init__(self, source):
        super().__init__()
        self.links = []
        self.meta = {}
        self.products = []
        self.read_json = False
        self.feed(source)

    def handle_starttag(self, tag, attrs):
        attrs = dict(attrs)

        if tag == "a" and attrs.get("href"):
            self.links.append(attrs["href"])

        if tag == "meta" and attrs.get("content"):
            key = attrs.get("property") or attrs.get("name")
            self.meta.setdefault(key, attrs["content"])

        if tag == "script":
            self.read_json = attrs.get("type") == "application/ld+json"

    def handle_endtag(self, tag):
        if tag == "script":
            self.read_json = False

    def handle_data(self, data):
        if not self.read_json:
            return

        try:
            self.collect(json.loads(data))
        except ValueError:
            pass

    def collect(self, value):
        if isinstance(value, list):
            for item in value:
                self.collect(item)
        elif isinstance(value, dict):
            schema_type = value.get("@type")
            if schema_type == "Product" or (
                isinstance(schema_type, list) and "Product" in schema_type
            ):
                self.products.append(value)
            self.collect(value.get("@graph"))


def read_page(url):
    request = Request(
        url,
        headers={"User-Agent": "Mozilla/5.0", "Accept": "text/html"},
    )
    with urlopen(request, timeout=15) as response:
        return Page(response.read().decode("utf-8", errors="replace"))


def product_links(page, base):
    hostname = urlsplit(base).hostname

    for link in page.links:
        parts = urlsplit(urljoin(base, link))
        if parts.scheme != "https" or parts.hostname != hostname:
            continue

        if hostname == "gearvn.com":
            valid = re.fullmatch(r"/products/[^/]+/?", parts.path)
        else:
            valid = (
                re.fullmatch(r"/[^/]+\.html", parts.path)
                and re.search(PHONE_BRANDS, parts.path, re.I)
                and not re.search(r"cu-|like-new|doi-tra|tra-gop", parts.path, re.I)
            )

        if valid:
            yield f"https://{hostname}{parts.path.rstrip('/')}"


def get_product(url):
    try:
        page = read_page(url)
    except OSError:
        return None

    data = next(iter(page.products), {})
    image = data.get("image") or page.meta.get("og:image")

    if isinstance(image, list):
        image = next(iter(image), None)
    if isinstance(image, dict):
        image = image.get("url") or image.get("contentUrl")

    name = data.get("name") or page.meta.get("og:title")
    offers = data.get("offers") or {}

    if isinstance(offers, list):
        offers = next(iter(offers), {})
    if not isinstance(offers, dict):
        offers = {}

    price = (
        offers.get("price")
        or offers.get("lowPrice")
        or page.meta.get("product:price:amount")
        or page.meta.get("og:price:amount")
    )

    try:
        price = int(float(price))
    except (ValueError, TypeError, OverflowError):
        return None

    if not isinstance(name, str) or not isinstance(image, str):
        return None
    if not 1_000 <= price <= 300_000_000:
        return None

    name = " ".join(html.unescape(name).split())
    image = urljoin(url, image)

    if not name or urlsplit(image).scheme != "https" or len(image) > 2048:
        return None

    return name[:160], image, price, url


def gather(sources, category, pool):
    seen_urls = set()
    products = {}

    for number in range(1, 9):
        for base in sources:
            page_url = base if number == 1 else f"{base}?page={number}"

            try:
                page = read_page(page_url)
            except OSError as error:
                print(f"  {page_url}: {error}", file=sys.stderr)
                continue

            urls = []
            for url in product_links(page, base):
                if url not in seen_urls:
                    seen_urls.add(url)
                    urls.append(url)

            for product in pool.map(get_product, urls):
                if product is None:
                    continue

                name = product[0].casefold()
                if not re.search(CATEGORY_PATTERNS[category], name):
                    continue
                if category == "dien-thoai" and re.search(PHONE_EXCLUSIONS, name):
                    continue

                products.setdefault(name, product)

            if len(products) >= 40:
                return list(products.values())[:40]

    return list(products.values())


def sql_string(value):
    # Dùng hex UTF-8 để dữ liệu không phụ thuộc chế độ escape của MySQL.
    return f"CONVERT(0x{value.encode('utf-8').hex()} USING utf8mb4)"


def make_sql(groups):
    statements = [
        "SET NAMES utf8mb4;",
        "SET @ddl = IF(EXISTS(SELECT 1 FROM information_schema.COLUMNS"
        " WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products'"
        " AND COLUMN_NAME = 'image_url'),"
        " 'SELECT 1', 'ALTER TABLE products ADD COLUMN image_url VARCHAR(2048) NULL');",
        "PREPARE ct_catalog_stmt FROM @ddl;",
        "EXECUTE ct_catalog_stmt;",
        "DEALLOCATE PREPARE ct_catalog_stmt;",
        "START TRANSACTION;",
    ]

    for slug, rows in groups.items():
        label = sql_string(SOURCES[slug][0])
        statements.append(
            f"INSERT INTO categories (name, slug) VALUES ({label}, '{slug}')"
            " ON DUPLICATE KEY UPDATE slug = VALUES(slug);"
        )

        for name, image, price, url in rows:
            key = "ct-" + hashlib.sha256(url.encode()).hexdigest()[:24]
            description = sql_string(
                f"{name}. Nguồn tham khảo sản phẩm và hình ảnh: {url}"
            )

            statements.append(
                "INSERT INTO products "
                "(category_id, sku, slug, name, description, price, is_active, image_url) "
                f"SELECT id, '{key}', '{key}', {sql_string(name)}, "
                f"{description}, {price}, 1, {sql_string(image)}"
                f" FROM categories WHERE slug = '{slug}' AND deleted_at IS NULL"
                " ON DUPLICATE KEY UPDATE image_url = VALUES(image_url);"
            )
            statements.append(
                "INSERT INTO inventory (product_id, quantity) "
                f"SELECT id, 10 FROM products WHERE sku = '{key}'"
                " ON DUPLICATE KEY UPDATE product_id = VALUES(product_id);"
            )

    return "\n".join(statements + ["COMMIT;", ""])


def main():
    groups = {}

    with concurrent.futures.ThreadPoolExecutor(max_workers=4) as pool:
        for slug, (name, sources) in SOURCES.items():
            groups[slug] = gather(sources, slug, pool)
            print(f"{name}: {len(groups[slug])}/40 sản phẩm", flush=True)

    if any(len(products) != 40 for products in groups.values()):
        sys.exit("Nguồn chưa trả đủ 240 mẫu. Chưa tạo file SQL.")

    destination = Path(__file__).with_name("CT_Tech_Store_Catalog_240.sql")
    destination.write_text(make_sql(groups), encoding="utf-8")
    print(f"Đã tạo: {destination}")


if __name__ == "__main__":
    main()