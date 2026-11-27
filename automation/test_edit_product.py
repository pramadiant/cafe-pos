
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from selenium.common.exceptions import TimeoutException

BASE_URL = "http://127.0.0.1:8000"

EMAIL = "admin@cafepos.com"
PASSWORD = "CafePos@123"

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 10)

try:
    # 1. Login Admin
    driver.get(BASE_URL + "/login")

    wait.until(
        EC.visibility_of_element_located((By.NAME, "email"))
    ).send_keys(EMAIL)

    driver.find_element(
        By.NAME, "password"
    ).send_keys(PASSWORD)

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    wait.until(EC.url_contains("/dashboard"))
    print("Login Admin: PASS")

    # 2. Buka daftar produk
    driver.get(BASE_URL + "/admin/products")

    edit_link = wait.until(
        EC.element_to_be_clickable(
            (By.CSS_SELECTOR, "a[href*='/admin/products/'][href*='/edit']")
        )
    )

    edit_link.click()

    # 3. Tunggu halaman edit tampil
    wait.until(
        EC.visibility_of_element_located((By.NAME, "name"))
    )

    # 4. Ubah data produk
    nama_baru = "Produk Hasil Edit Selenium"

    nama = driver.find_element(By.NAME, "name")
    nama.clear()
    nama.send_keys(nama_baru)

    harga = driver.find_element(By.NAME, "price")
    harga.clear()
    harga.send_keys("30000")

    stok = driver.find_element(By.NAME, "stock")
    stok.clear()
    stok.send_keys("50")

    # 5. Simpan perubahan
    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    # 6. Verifikasi hasil
    wait.until(EC.url_contains("/admin/products"))

    wait.until(
        EC.presence_of_element_located(
            (By.XPATH, f"//*[contains(text(), '{nama_baru}')]")
        )
    )

    print("AUT-06: PASS - Produk berhasil diperbarui")
    print("Nama baru:", nama_baru)
    print("Harga baru: Rp30.000")
    print("Stok baru: 50")

except Exception as e:
    print("AUT-06: FAIL - Pengujian edit produk gagal")
    print("Penyebab:", e)
    print("URL:", driver.current_url)

finally:
    input("Tekan ENTER untuk menutup browser...")
    driver.quit()
