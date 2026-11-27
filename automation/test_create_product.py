"""
Pengujian Otomatis Selenium: AUT-05 (Tambah Produk Baru ke Katalog)
"""
import sys
import os
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))

from datetime import datetime
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait, Select
from selenium.webdriver.support import expected_conditions as EC
from config import BASE_URL, ADMIN_EMAIL, ADMIN_PASSWORD, get_driver, finish_test

def run_test(headless=False):
    driver = get_driver(headless=headless)
    wait = WebDriverWait(driver, 10)
    success = False

    # Generate SKU unik agar tidak bentrok jika pengujian dijalankan berulang
    sku = "AUT-" + datetime.now().strftime("%y%m%d%H%M%S")
    nama_produk = "Produk Selenium " + sku

    try:
        # 1. Login sebagai Admin
        driver.get(BASE_URL + "/login")
        wait.until(EC.visibility_of_element_located((By.NAME, "email"))).send_keys(ADMIN_EMAIL)
        driver.find_element(By.NAME, "password").send_keys(ADMIN_PASSWORD)
        login_btn = driver.find_element(By.CSS_SELECTOR, "button[type='submit']")
        driver.execute_script("arguments[0].click();", login_btn)
        wait.until(EC.url_contains("/dashboard"))

        # 2. Buka halaman tambah produk
        print(f"[AUT-05] Membuka formulir tambah produk: {BASE_URL}/admin/products/create")
        driver.get(BASE_URL + "/admin/products/create")

        wait.until(EC.visibility_of_element_located((By.NAME, "sku"))).send_keys(sku)
        driver.find_element(By.NAME, "name").send_keys(nama_produk)

        # Pilih kategori pertama yang tersedia
        kategori_select = Select(driver.find_element(By.NAME, "category_id"))
        if len(kategori_select.options) > 1:
            kategori_select.select_by_index(1)
        else:
            kategori_select.select_by_index(0)

        driver.find_element(By.NAME, "price").send_keys("25000")
        driver.find_element(By.NAME, "stock").send_keys("20")

        # Set status aktif jika elemen select tersedia
        try:
            status_select = Select(driver.find_element(By.NAME, "is_active"))
            status_select.select_by_value("1")
        except Exception:
            pass

        try:
            driver.find_element(By.NAME, "description").send_keys("Produk hasil uji otomatis Selenium.")
        except Exception:
            pass

        # 3. Klik tombol simpan menggunakan JavaScript click agar tidak terhalang layout
        submit_btn = driver.find_element(By.CSS_SELECTOR, "form button[type='submit']")
        driver.execute_script("arguments[0].scrollIntoView({block: 'center'}); arguments[0].click();", submit_btn)

        # 4. Verifikasi produk masuk ke daftar
        wait.until(EC.url_contains("/admin/products"))
        wait.until(
            EC.presence_of_element_located(
                (By.XPATH, f"//*[contains(text(), '{sku}') or contains(text(), '{nama_produk}')]")
            )
        )

        print(f"  -> AUT-05: PASS - Produk berhasil ditambahkan!")
        print(f"     SKU : {sku}")
        print(f"     Nama: {nama_produk}")
        success = True

    except Exception as e:
        print(f"  -> AUT-05: FAIL - Tambah produk gagal: {e}")
    finally:
        finish_test(driver)

    return success

if __name__ == "__main__":
    result = run_test()
    sys.exit(0 if result else 1)
