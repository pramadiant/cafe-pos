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
    # AUT-01: Membuka halaman login
    driver.get(BASE_URL + "/login")
    print("AUT-01: Halaman login berhasil dibuka")

    # Mengisi email dan password
    email_input = wait.until(
        EC.visibility_of_element_located((By.NAME, "email"))
    )

    password_input = driver.find_element(By.NAME, "password")

    email_input.send_keys(EMAIL)
    password_input.send_keys(PASSWORD)

    # Klik tombol login
    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    # AUT-01: Memeriksa login berhasil
    try:
        wait.until(EC.url_contains("/dashboard"))

        print("AUT-01: PASS - Login Admin berhasil")
        print("URL:", driver.current_url)

    except TimeoutException:
        print("AUT-01: FAIL - Login Admin gagal")
        print("URL:", driver.current_url)

    # AUT-02: Logout lalu uji password salah
    driver.get(BASE_URL + "/login")

    email_input = wait.until(
        EC.visibility_of_element_located((By.NAME, "email"))
    )

    password_input = driver.find_element(By.NAME, "password")

    email_input.send_keys(EMAIL)
    password_input.send_keys("password_salah_123")

    driver.find_element(
        By.CSS_SELECTOR, "button[type='submit']"
    ).click()

    try:
        wait.until(EC.url_contains("/dashboard"))
        print("AUT-02: FAIL - Password salah diterima")

    except TimeoutException:
        print("AUT-02: PASS - Password salah ditolak")

finally:
    input("Tekan ENTER untuk menutup browser...")
    driver.quit()
