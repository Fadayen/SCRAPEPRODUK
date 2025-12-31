from playwright.sync_api import sync_playwright
import csv
import time

URL = "https://www.tokopedia.com/afareen-box-online-store"

with sync_playwright() as p:
    browser = p.chromium.launch(headless=False, slow_mo=150)
    page = browser.new_page(user_agent="Mozilla/5.0 (Windows NT 10.0; Win64; x64) "
                                       "AppleWebKit/537.36 (KHTML, like Gecko) "
                                       "Chrome/120.0.0.0 Safari/537.36")

    print("🔹 Opening store page...")
    page.goto(URL, timeout=0)
    time.sleep(5)

    # Klik tab Produk
    try:
        page.locator('a[href*="/product"]').first.click(timeout=5000)
        print("✅ Clicked on Produk tab.")
    except:
        print("⚠️ Produk tab not found, continuing...")

    # Tunggu dan scroll sampai produk muncul
    print("🔹 Scrolling to load all products...")
    found = False
    for i in range(30):
        page.mouse.wheel(0, 3000)
        time.sleep(2)
        produk_cards = page.query_selector_all(
            '[data-testid="product-card"], a[data-testid="lnkProductContainer"], a[href*="/afareen-box-online-store/"]'
        )
        if len(produk_cards) > 0:
            found = True
            break

    if not found:
        page.screenshot(path="debug_no_product.png", full_page=True)
        print("⚠️ No product found after scrolling. Saved screenshot debug_no_product.png for inspection.")
    else:
        print(f"✅ Found {len(produk_cards)} products.")

    links = list(set([card.get_attribute("href") for card in produk_cards if card.get_attribute("href")]))
    print(f"🔹 Total product links collected: {len(links)}")

    rows = []
    for idx, link in enumerate(links):
        print(f"🔹 [{idx+1}/{len(links)}] Visiting {link}")
        try:
            page.goto(link, timeout=0)
            # Delay agar halaman dan JS Tokopedia selesai load
            page.wait_for_load_state("networkidle")
            time.sleep(10)  # <= 10 detik delay page load

            nama = page.locator('h1[data-testid="lblPDPDetailProductName"]').inner_text()
            harga = page.locator('div[data-testid="lblPDPDetailProductPrice"]').inner_text()

            try:
                terjual = page.locator('span:has-text("Terjual")').first.inner_text()
            except:
                terjual = "Tidak diketahui"

            try:
                rating = page.locator('span[data-testid="lblPDPDetailProductRatingNumber"]').inner_text()
            except:
                rating = "-"

            try:
                stok = page.locator('span:has-text("Sisa")').first.inner_text()
            except:
                stok = "-"

            warna = [w.inner_text() for w in page.locator('[data-testid="PDPVariantContainer"]:has-text("warna") button').all()]
            ukuran = [u.inner_text() for u in page.locator('[data-testid="PDPVariantContainer"]:has-text("ukuran") button').all()]

            rows.append({
                "nama": nama,
                "harga": harga,
                "terjual": terjual,
                "rating": rating,
                "stok": stok,
                "warna": ", ".join(warna) if warna else "-",
                "ukuran": ", ".join(ukuran) if ukuran else "-",
                "link": link
            })

        except Exception as e:
            print(f"⚠️ Error scraping {link}: {e}")
            continue

        time.sleep(3)  # delay antar produk biar ga terlalu cepat

    browser.close()

# Simpan ke CSV
if len(rows) > 0:
    with open("products.csv", "w", newline="", encoding="utf-8") as f:
        writer = csv.DictWriter(f, fieldnames=rows[0].keys())
        writer.writeheader()
        writer.writerows(rows)
    print(f"✅ Done! Saved {len(rows)} products to products.csv")
else:
    print("❌ No product data collected.")
