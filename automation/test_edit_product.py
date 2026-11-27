"""
Pengujian Otomatis Selenium: AUT-06 (Ubah Data Produk / Edit Product)
"""
import sys
import os
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))

from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from config import BASE_URL, ADMIN_EMAIL, ADMIN_PASSWORD, get_driver, finish_test

def run_test(headless=False):
    driver = get_driver(headless=headless)
    wait = WebDriverWait(driver, 10)
    success = False
    nama_baru = "Produk Hasil Edit Selenium"

    try:
        # 1. Login Admin
        driver.get(BASE_URL + "/login")
        wait.until(EC.visibility_of_element_located((By.NAME, "email"))).send_keys(ADMIN_EMAIL)
        driver.find_element(By.NAME, "password").send_keys(ADMIN_PASSWORD)
        driver.find_element(By.CSS_SELECTOR, "button[type='submit']").click()
        wait.until(EC.url_contains("/dashboard"))

        # 2. Buka daftar produk dan klik Edit pada produk pertama
        print(f"[AUT-06] Membuka daftar produk dan memilih tombol Edit")
        driver.get(BASE_URL + "/admin/products")

        edit_link = wait.until(
            EC.element_to_be_clickable(
                (By.CSS_SELECTOR, "a[href*='/admin/products/'][href*='/edit']")
            )
        )
        edit_link.click()

        # 3. Tunggu form edit tampil lalu perbarui field
        wait.until(EC.visibility_of_element_located((By.NAME, "name")))

        nama_input = driver.find_element(By.NAME, "name")
        nama_input.clear()
        nama_input.send_keys(nama_baru)

        harga_input = driver.find_element(By.NAME, "price")
        harga_input.clear()
        harga_input.send_keys("32000")

        stok_input = driver.find_element(By.NAME, "stock")
        stok_input.clear()
        stok_input.send_keys("50")

        # 4. Simpan perubahan
        driver.find_element(By.CSS_SELECTOR, "form button[type='submit']").click()

        # 5. Verifikasi perubahan tampil pada daftar produk
        wait.until(EC.url_contains("/admin/products"))
        wait.until(
            EC.presence_of_element_located(
                (By.XPATH, f"//*[contains(text(), '{nama_baru}')]")
            )
        )

        print(f"  -> AUT-06: PASS - Data produk berhasil diperbarui!")
        print(f"     Nama Baru : {nama_baru}")
        print(f"     Harga Baru: Rp 32.000")
        print(f"     Stok Baru : 50")
        success = True

    except Exception as e:
        print(f"  -> AUT-06: FAIL - Edit produk gagal: {e}")
    finally:
        finish_test(driver)

    return success

if __name__ == "__main__":
    result = run_test()
    sys.exit(0 if result else 1)
