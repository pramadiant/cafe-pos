"""
Konfigurasi Terpusat untuk Pengujian Otomatis Selenium (Cafe POS)
"""
import os
import sys
import urllib.request
from selenium import webdriver
from selenium.webdriver.chrome.options import Options

def detect_base_url():
    """Mendeteksi apakah server aktif di port 8085 (default run.bat) atau 8000."""
    env_url = os.environ.get("BASE_URL")
    if env_url:
        return env_url.rstrip("/")

    # Prioritaskan port 8085, lalu fallback ke 8000
    for port in [8085, 8000]:
        try:
            url = f"http://127.0.0.1:{port}"
            res = urllib.request.urlopen(f"{url}/login", timeout=1.5)
            if res.status in [200, 302]:
                return url
        except Exception:
            continue

    # Default fallback
    return "http://127.0.0.1:8085"

BASE_URL = detect_base_url()

# Kredensial Akun (Sesuai Database Seeder Cafe POS)
ADMIN_EMAIL = os.environ.get("ADMIN_EMAIL", "admin@cafepos.test")
ADMIN_PASSWORD = os.environ.get("ADMIN_PASSWORD", "AdminCafe123!")

CASHIER_EMAIL = os.environ.get("CASHIER_EMAIL", "kasir@cafepos.test")
CASHIER_PASSWORD = os.environ.get("CASHIER_PASSWORD", "KasirCafe123!")

def get_driver(headless=False):
    """Menginisialisasi WebDriver Chrome dengan opsi optimal."""
    options = Options()
    is_headless = headless or (os.environ.get("HEADLESS", "0") == "1")
    if is_headless:
        options.add_argument("--headless=new")
    
    options.add_argument("--window-size=1280,800")
    options.add_argument("--disable-notifications")
    options.add_argument("--disable-infobars")
    options.add_argument("--log-level=3")  # suppress noisy Chrome logs
    
    driver = webdriver.Chrome(options=options)
    driver.implicitly_wait(3)
    return driver

def finish_test(driver):
    """Menutup browser setelah memberi jeda interaktif jika dijalankan manual."""
    try:
        # Hanya minta tekan ENTER jika dijalankan manual langsung di terminal interaktif
        is_runner = os.environ.get("AUTOMATION_RUNNER") == "1"
        if not is_runner and sys.stdin and hasattr(sys.stdin, "isatty") and sys.stdin.isatty():
            try:
                input("\nTekan ENTER untuk menutup browser...")
            except (EOFError, KeyboardInterrupt):
                pass
    finally:
        try:
            driver.quit()
        except Exception:
            pass
