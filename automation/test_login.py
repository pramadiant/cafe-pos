"""
Pengujian Otomatis Selenium: AUT-01 & AUT-02 (Login Admin & Validasi Password)
"""
import sys
import os
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))

from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from selenium.common.exceptions import TimeoutException
from config import BASE_URL, ADMIN_EMAIL, ADMIN_PASSWORD, get_driver, finish_test

EMAIL = ADMIN_EMAIL
PASSWORD = ADMIN_PASSWORD

def run_test(headless=False):
    driver = get_driver(headless=headless)
    wait = WebDriverWait(driver, 10)
    results = {"AUT-01": False, "AUT-02": False}

    try:
        # AUT-01: Membuka halaman login
        driver.get(BASE_URL + "/login")
        print(f"[AUT-01] Membuka halaman login: {BASE_URL}/login")

        # Mengisi email dan password
        email_input = wait.until(
            EC.visibility_of_element_located((By.NAME, "email"))
        )
        password_input = driver.find_element(By.NAME, "password")

        email_input.clear()
        email_input.send_keys(EMAIL)
        password_input.clear()
        password_input.send_keys(PASSWORD)

        # Klik tombol login via JS click untuk mencegah intercept
        login_btn = driver.find_element(By.CSS_SELECTOR, "button[type='submit']")
        driver.execute_script("arguments[0].click();", login_btn)

        # AUT-01: Memeriksa login berhasil
        try:
            wait.until(EC.url_contains("/dashboard"))
            print("  -> AUT-01: PASS - Login Admin berhasil masuk ke Dashboard")
            results["AUT-01"] = True
        except TimeoutException:
            print(f"  -> AUT-01: FAIL - Login Admin gagal (URL: {driver.current_url})")

        # AUT-02: Logout dengan membersihkan session cookies, lalu uji password salah
        print("[AUT-02] Menguji penolakan password salah")
        driver.delete_all_cookies()
        driver.get(BASE_URL + "/login")

        email_input = wait.until(
            EC.visibility_of_element_located((By.NAME, "email"))
        )
        password_input = driver.find_element(By.NAME, "password")

        email_input.clear()
        email_input.send_keys(EMAIL)
        password_input.clear()
        password_input.send_keys("PasswordSalah123!")

        login_btn = driver.find_element(By.CSS_SELECTOR, "button[type='submit']")
        driver.execute_script("arguments[0].click();", login_btn)

        try:
            # Tunggu beberapa detik, pastikan TIDAK masuk ke dashboard
            WebDriverWait(driver, 3).until(EC.url_contains("/dashboard"))
            print("  -> AUT-02: FAIL - Password salah justru diterima sistem")
        except TimeoutException:
            print("  -> AUT-02: PASS - Password salah berhasil ditolak")
            results["AUT-02"] = True

    except Exception as e:
        print(f"  -> Terjadi error pada pengujian: {e}")
    finally:
        finish_test(driver)

    return all(results.values())

if __name__ == "__main__":
    success = run_test()
    sys.exit(0 if success else 1)
