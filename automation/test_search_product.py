"""
Pengujian Otomatis Selenium: AUT-07A, AUT-07B, AUT-07C (Fitur Pencarian Produk)
"""
import sys
import os
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))

from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from selenium.common.exceptions import TimeoutException
from config import BASE_URL, ADMIN_EMAIL, ADMIN_PASSWORD, get_driver, finish_test

def run_test(headless=False):
    driver = get_driver(headless=headless)
    wait = WebDriverWait(driver, 10)
    results = {"AUT-07A": False, "AUT-07B": False, "AUT-07C": False}

    try:
        # 1. Login Admin
        driver.get(BASE_URL + "/login")
        wait.until(EC.visibility_of_element_located((By.NAME, "email"))).send_keys(ADMIN_EMAIL)
        driver.find_element(By.NAME, "password").send_keys(ADMIN_PASSWORD)
        driver.find_element(By.CSS_SELECTOR, "button[type='submit']").click()
        wait.until(EC.url_contains("/dashboard"))

        # 2. AUT-07A: Pencarian berdasarkan nama produk ("Espresso")
        print(f"[AUT-07A] Mencari produk dengan kata kunci: 'Espresso'")
        driver.get(BASE_URL + "/admin/products")
        search = wait.until(EC.visibility_of_element_located((By.NAME, "search")))
        search.clear()
        search.send_keys("Espresso")
        driver.find_element(By.CSS_SELECTOR, "form button[type='submit']").click()
        wait.until(EC.url_contains("search="))

        tabel = wait.until(EC.visibility_of_element_located((By.XPATH, "//tbody")))
        if "Espresso" in tabel.text:
            print("  -> AUT-07A: PASS - Pencarian nama produk berhasil ditemukan")
            results["AUT-07A"] = True
        else:
            print("  -> AUT-07A: FAIL - Produk 'Espresso' tidak ditemukan pada tabel")

        # 3. AUT-07B: Pencarian berdasarkan SKU ("CF-001")
        print(f"[AUT-07B] Mencari produk dengan SKU: 'CF-001'")
        driver.get(BASE_URL + "/admin/products")
        search = wait.until(EC.visibility_of_element_located((By.NAME, "search")))
        search.clear()
        search.send_keys("CF-001")
        driver.find_element(By.CSS_SELECTOR, "form button[type='submit']").click()
        wait.until(EC.url_contains("search="))

        tabel = wait.until(EC.visibility_of_element_located((By.XPATH, "//tbody")))
        if "CF-001" in tabel.text:
            print("  -> AUT-07B: PASS - Pencarian berdasarkan SKU berhasil")
            results["AUT-07B"] = True
        else:
            print("  -> AUT-07B: FAIL - SKU 'CF-001' tidak ditemukan pada tabel")

        # 4. AUT-07C: Pencarian kata kunci fiktif/tidak tersedia
        print(f"[AUT-07C] Mencari kata kunci yang tidak ada: 'PRODUKTIDAKADA999'")
        driver.get(BASE_URL + "/admin/products")
        search = wait.until(EC.visibility_of_element_located((By.NAME, "search")))
        search.clear()
        search.send_keys("PRODUKTIDAKADA999")
        driver.find_element(By.CSS_SELECTOR, "form button[type='submit']").click()

        tabel_kosong = wait.until(EC.visibility_of_element_located((By.XPATH, "//tbody")))
        empty_texts = ["Data produk tidak ditemukan", "Produk belum tersedia", "tidak ditemukan"]
        if any(msg in tabel_kosong.text for msg in empty_texts):
            print("  -> AUT-07C: PASS - Pencarian tanpa hasil ditangani dengan benar (tampil pesan kosong)")
            results["AUT-07C"] = True
        else:
            print("  -> AUT-07C: FAIL - Tampilan pencarian kosong tidak terdeteksi")

    except Exception as e:
        print(f"  -> Terjadi error pada pengujian: {e}")
    finally:
        finish_test(driver)

    return all(results.values())

if __name__ == "__main__":
    success = run_test()
    sys.exit(0 if success else 1)
