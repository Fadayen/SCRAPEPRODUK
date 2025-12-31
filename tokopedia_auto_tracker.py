from playwright.sync_api import sync_playwright
import csv, time, re, os, threading, schedule
from datetime import datetime

PRODUCT_URL = "https://www.tokopedia.com/afareen-box-online-store/afareen-celana-pria-sam-jaksel-chino-panjang-pria-wanita-unisex-chinos-pinggang-karet-reguler-stretch-melar-28-42-1729386216500070008"
CSV_FILE = "scrapeproduk.csv"
LOG_FILE = "tracker_log.txt"

def safe_text(page, selectors):
    for s in selectors:
        try:
            loc = page.locator(s)
            if loc.count() > 0:
                return loc.first.inner_text()
        except:
            continue
    return "-"

def scrape_product():
    print("🔹 Membuka halaman produk...")
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=False)
        page = browser.new_page()
        page.goto(PRODUCT_URL, timeout=0)
        page.wait_for_load_state("networkidle")

        # Tambahkan delay 10 detik agar semua elemen muncul
        time.sleep(10)

        nama = safe_text(page, ["h1[data-testid='lblPDPDetailProductName']", "h1"])
        terjual_text = safe_text(page, ["text=Terjual", "div:has-text('Terjual')"])

        # Ambil angka terjual
        terjual = 0
        if terjual_text and any(c.isdigit() for c in terjual_text):
            m = re.search(r"(\d+)", terjual_text.replace(".", ""))
            if m:
                terjual = int(m.group(1))

        tanggal = datetime.now().strftime("%Y-%m-%d %H:%M:%S")
        file_exists = os.path.exists(CSV_FILE)

        # Simpan ke CSV
        with open(CSV_FILE, "a", newline="", encoding="utf-8") as f:
            writer = csv.writer(f)
            if not file_exists:
                writer.writerow(["tanggal", "terjual"])
            writer.writerow([tanggal, terjual])

        browser.close()
    print(f"✅ {tanggal}: Data '{nama}' (terjual: {terjual}) disimpan ke {CSV_FILE}")

def hitung_periode():
    try:
        data = []
        with open(CSV_FILE, newline="", encoding="utf-8") as f:
            reader = csv.reader(f)
            next(reader)
            for row in reader:
                if len(row) >= 2:
                    try:
                        tgl = datetime.strptime(row[0], "%Y-%m-%d %H:%M:%S")
                    except:
                        continue
                    terjual = int(row[1]) if row[1].isdigit() else 0
                    data.append((tgl, terjual))

        if len(data) < 2:
            print("⚠️ Data belum cukup untuk analisis.")
            return

        data.sort(key=lambda x: x[0])
        terakhir = data[-1]
        satu_hari = next((d for d in reversed(data) if (terakhir[0]-d[0]).days>=1), data[0])
        seminggu = next((d for d in reversed(data) if (terakhir[0]-d[0]).days>=7), data[0])
        sebulan = next((d for d in reversed(data) if (terakhir[0]-d[0]).days>=30), data[0])

        hasil = f"""
📊 Rangkuman Penjualan ({terakhir[0].strftime('%Y-%m-%d')}):
📅 Harian   : {terakhir[1]-satu_hari[1]} unit
📆 Mingguan : {terakhir[1]-seminggu[1]} unit
🗓️ Bulanan  : {terakhir[1]-sebulan[1]} unit
"""
        print(hasil)
        with open(LOG_FILE,"a",encoding="utf-8") as f:
            f.write(f"[{datetime.now()}] {hasil}\n")
    except Exception as e:
        print(f"⚠️ Gagal menghitung periode: {e}")

def job():
    print("\n🕘 Menjalankan scraping otomatis...")
    scrape_product()
    hitung_periode()

# Jalankan langsung pertama kali
job()

# Jadwal otomatis tiap hari jam 09:00
schedule.every().day.at("09:00").do(job)
print("🕒 Tracker aktif — menunggu jadwal otomatis setiap hari jam 09:00...\n")

def run_scheduler():
    while True:
        schedule.run_pending()
        time.sleep(30)

threading.Thread(target=run_scheduler).start()
