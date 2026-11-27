"""
Pengujian Otomatis Selenium: AUT-03 & AUT-04 (Login Kasir & Proteksi Role Access)
"""
import sys
import os
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))

from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from selenium.common.exceptions import TimeoutException
from config import BASE_URL, CASHIER_EMAIL, CASHIER_PASSWORD, get_driver, finish_test

EMAIL = CASHIER_EMAIL
PASSWORD = CASHIER_PASSWORD

def run_test(headless=False):
    driver = get_driver(headless=headless)
    wait = WebDriverWait(driver, 10)
    results = {"AUT-03": False, "AUT-04": False}

    try:
        # AUT-03: Login sebagai Kasir
        driver.get(BASE_URL + "/login")
        print(f"[AUT-03] Login sebagai Kasir ({EMAIL})")

        email_input = wait.until(
            EC.visibility_of_element_located((By.NAME, "email"))
        )
        password_input = driver.find_element(By.NAME, "password")

        email_input.clear()
        email_input.send_keys(EMAIL)
        password_input.clear()
        password_input.send_keys(PASSWORD)

        driver.find_element(By.CSS_SELECTOR, "button[type='submit']").click()

        try:
            wait.until(EC.url_contains("/dashboard"))
            print("  -> AUT-03: PASS - Kasir berhasil login ke Dashboard")
            results["AUT-03"] = True
        except TimeoutException:
            print(f"  -> AUT-03: FAIL - Kasir gagal login (URL: {driver.current_url})")

        # AUT-04: Kasir mencoba membuka halaman Admin yang diproteksi
        print(f"[AUT-04] Menguji pembatasan hak akses: membuka {BASE_URL}/admin/products")
        driver.get(BASE_URL + "/admin/products")

        try:
            wait.until(
                lambda d: "403" in d.find_element(By.TAG_NAME, "body").text
                or "Akses ditolak" in d.find_element(By.TAG_NAME, "body").text
                or "Forbidden" in d.find_element(By.TAG_NAME, "body").text
            )
            print("  -> AUT-04: PASS - Akses halaman Admin berhasil ditolak (HTTP 403)")
            results["AUT-04"] = True
        except TimeoutException:
            print(f"  -> AUT-04: FAIL - Penolakan akses tidak terdeteksi (URL: {driver.current_url})")

    except Exception as e:
        print(f"  -> Terjadi error pada pengujian: {e}")
    finally:
        finish_test(driver)

    return all(results.values())

if __name__ == "__main__":
    success = run_test()
    sys.exit(0 if success else 1)
