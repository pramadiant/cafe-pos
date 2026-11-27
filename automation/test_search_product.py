
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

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

    # 2. Pengujian pencarian berdasarkan nama produk
    driver.get(BASE_URL + "/admin/products")

    search = wait.until(
        EC.visibility_of_element_located((By.NAME, "search"))
    )

    search.send_keys("Americano")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    wait.until(EC.url_contains("search="))

    hasil_nama = wait.until(
        EC.visibility_of_element_located(
            (By.XPATH, "//tbody")
        )
    )

    if "Americano" in hasil_nama.text:
        print("AUT-07A: PASS - Pencarian nama produk berhasil")
    else:
        print("AUT-07A: FAIL - Produk Americano tidak ditemukan")

    # 3. Pengujian pencarian berdasarkan SKU
    driver.get(BASE_URL + "/admin/products")

    search = wait.until(
        EC.visibility_of_element_located((By.NAME, "search"))
    )

    search.send_keys("CF001")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    wait.until(EC.url_contains("search="))

    hasil_sku = wait.until(
        EC.visibility_of_element_located(
            (By.XPATH, "//tbody")
        )
    )

    if "CF001" in hasil_sku.text:
        print("AUT-07B: PASS - Pencarian SKU berhasil")
    else:
        print("AUT-07B: FAIL - SKU CF001 tidak ditemukan")

    # 4. Pengujian kata kunci yang tidak tersedia
    driver.get(BASE_URL + "/admin/products")

    search = wait.until(
        EC.visibility_of_element_located((By.NAME, "search"))
    )

    search.send_keys("PRODUKTIDAKADA999")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    hasil_kosong = wait.until(
        EC.visibility_of_element_located(
            (By.XPATH, "//tbody")
        )
    )

    if "Produk belum tersedia." in hasil_kosong.text:
        print("AUT-07C: PASS - Pencarian tanpa hasil ditangani dengan benar")
    else:
        print("AUT-07C: FAIL - Hasil pencarian tidak sesuai")

except Exception as e:
    print("Pengujian pencarian mengalami kesalahan")
    print("Penyebab:", e)
    print("URL:", driver.current_url)

finally:
    input("Tekan ENTER untuk menutup browser...")
    driver.quit()
