
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from selenium.common.exceptions import TimeoutException

BASE_URL = "http://127.0.0.1:8000"

EMAIL = "kasir@cafepos.com"
PASSWORD = "CafePos@123"

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 10)

try:
    # AUT-03: Login sebagai Kasir
    driver.get(BASE_URL + "/login")

    email_input = wait.until(
        EC.visibility_of_element_located((By.NAME, "email"))
    )
    password_input = driver.find_element(By.NAME, "password")

    email_input.send_keys(EMAIL)
    password_input.send_keys(PASSWORD)

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    try:
        wait.until(EC.url_contains("/dashboard"))
        print("AUT-03: PASS - Kasir berhasil login")
    except TimeoutException:
        print("AUT-03: FAIL - Kasir gagal login")
        print("URL:", driver.current_url)
        raise

    # AUT-04: Kasir mencoba membuka halaman Admin
    driver.get(BASE_URL + "/admin/products")

    try:
        wait.until(
            lambda d: "403" in d.find_element(
                By.TAG_NAME, "body"
            ).text
            or "Akses ditolak" in d.find_element(
                By.TAG_NAME, "body"
            ).text
        )
        print("AUT-04: PASS - Akses Admin ditolak untuk Kasir")

    except TimeoutException:
        print("AUT-04: FAIL - Penolakan akses Admin tidak terdeteksi")
        print("URL:", driver.current_url)

finally:
    input("Tekan ENTER untuk menutup browser...")
    driver.quit()
