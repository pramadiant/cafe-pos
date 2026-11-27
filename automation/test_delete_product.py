"""
Pengujian Otomatis Selenium: AUT-08 (Hapus Produk / Delete Product)
"""
import sys
import os
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))

from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait, Select
from selenium.webdriver.support import expected_conditions as EC
from config import BASE_URL, ADMIN_EMAIL, ADMIN_PASSWORD, get_driver, finish_test

SKU_TARGET = "AUT-DEL-01"
NAMA_TARGET = "Produk Uji Hapus Selenium"

def run_test(headless=False):
    driver = get_driver(headless=headless)
    wait = WebDriverWait(driver, 10)
    success = False

    try:
        # 1. Login Admin
        driver.get(BASE_URL + "/login")
        wait.until(EC.visibility_of_element_located((By.NAME, "email"))).send_keys(ADMIN_EMAIL)
        driver.find_element(By.NAME, "password").send_keys(ADMIN_PASSWORD)
        login_btn = driver.find_element(By.CSS_SELECTOR, "button[type='submit']")
        driver.execute_script("arguments[0].click();", login_btn)
        wait.until(EC.url_contains("/dashboard"))

        # 2. Cari produk target hapus
        print(f"[AUT-08] Memeriksa keberadaan produk uji hapus: {SKU_TARGET}")
        driver.get(BASE_URL + "/admin/products?search=" + SKU_TARGET)
        tabel = wait.until(EC.visibility_of_element_located((By.XPATH, "//tbody")))

        # Jika belum ada, buat produk terlebih dahulu agar pengujian selalu mandiri
        if SKU_TARGET not in tabel.text:
            print(f"  -> Menyiapkan produk {SKU_TARGET} terlebih dahulu...")
            driver.get(BASE_URL + "/admin/products/create")
            wait.until(EC.visibility_of_element_located((By.NAME, "sku"))).send_keys(SKU_TARGET)
            driver.find_element(By.NAME, "name").send_keys(NAMA_TARGET)
            kategori_select = Select(driver.find_element(By.NAME, "category_id"))
            kategori_select.select_by_index(1 if len(kategori_select.options) > 1 else 0)
            driver.find_element(By.NAME, "price").send_keys("15000")
            driver.find_element(By.NAME, "stock").send_keys("10")
            
            submit_create = driver.find_element(By.CSS_SELECTOR, "form button[type='submit']")
            driver.execute_script("arguments[0].scrollIntoView({block: 'center'}); arguments[0].click();", submit_create)
            
            wait.until(EC.url_contains("/admin/products"))
            driver.get(BASE_URL + "/admin/products?search=" + SKU_TARGET)
            tabel = wait.until(EC.visibility_of_element_located((By.XPATH, "//tbody")))

        # 3. Temukan baris produk dan klik tombol Hapus
        baris = driver.find_element(
            By.XPATH, f"//tr[td[contains(normalize-space(), '{SKU_TARGET}')]]"
        )
        tombol_hapus = baris.find_element(By.CSS_SELECTOR, "button[type='submit']")

        driver.execute_script("arguments[0].scrollIntoView({block: 'center'}); arguments[0].click();", tombol_hapus)

        # 4. Terima popup konfirmasi JavaScript (Alert)
        wait.until(EC.alert_is_present())
        alert = driver.switch_to.alert
        alert.accept()

        # 5. Verifikasi produk sudah terhapus
        wait.until(EC.url_contains("/admin/products"))
        driver.get(BASE_URL + "/admin/products?search=" + SKU_TARGET)
        tabel_setelah_hapus = wait.until(EC.visibility_of_element_located((By.XPATH, "//tbody")))

        empty_texts = ["Data produk tidak ditemukan", "Produk belum tersedia", "tidak ditemukan"]
        if SKU_TARGET not in tabel_setelah_hapus.text or any(msg in tabel_setelah_hapus.text for msg in empty_texts):
            print(f"  -> AUT-08: PASS - Produk {SKU_TARGET} berhasil dihapus dari sistem")
            success = True
        else:
            print(f"  -> AUT-08: FAIL - Produk {SKU_TARGET} masih ditemukan setelah dihapus")

    except Exception as e:
        print(f"  -> AUT-08: FAIL - Pengujian hapus produk gagal: {e}")
    finally:
        finish_test(driver)

    return success

if __name__ == "__main__":
    result = run_test()
    sys.exit(0 if result else 1)
