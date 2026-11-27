
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait, Select
from selenium.webdriver.support import expected_conditions as EC
from selenium.common.exceptions import TimeoutException
from datetime import datetime

BASE_URL = "http://127.0.0.1:8000"

EMAIL = "admin@cafepos.com"
PASSWORD = "CafePos@123"

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 10)

# SKU unik agar tidak bentrok jika pengujian dijalankan ulang
sku = "AUT" + datetime.now().strftime("%y%m%d%H%M%S")
nama_produk = "Produk Selenium " + sku

try:
    # Login sebagai Admin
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

    # Buka halaman tambah produk
    driver.get(BASE_URL + "/admin/products/create")

    wait.until(
        EC.visibility_of_element_located((By.NAME, "sku"))
    )

    # Isi form produk
    driver.find_element(By.NAME, "sku").send_keys(sku)
    driver.find_element(By.NAME, "name").send_keys(nama_produk)

    # Pilih kategori pertama yang tersedia
    kategori = Select(driver.find_element(By.NAME, "category_id"))
    kategori.select_by_index(1)

    driver.find_element(By.NAME, "price").send_keys("25000")
    driver.find_element(By.NAME, "stock").send_keys("20")

    status = Select(driver.find_element(By.NAME, "is_active"))
    status.select_by_value("1")

    driver.find_element(
        By.NAME, "description"
    ).send_keys("Produk untuk pengujian otomatis Selenium.")

    # Simpan produk
    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    # Verifikasi produk berhasil disimpan
    wait.until(EC.url_contains("/admin/products"))

    wait.until(
        EC.presence_of_element_located(
            (By.XPATH, f"//*[contains(text(), '{nama_produk}')]")
        )
    )

    print("AUT-05: PASS - Produk berhasil ditambahkan")
    print("SKU:", sku)
    print("Nama:", nama_produk)

except Exception as e:
    print("AUT-05: FAIL - Pengujian tambah produk gagal")
    print("Penyebab:", e)
    print("URL:", driver.current_url)

finally:
    input("Tekan ENTER untuk menutup browser...")
    driver.quit()
