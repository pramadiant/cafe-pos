
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

BASE_URL = "http://127.0.0.1:8000"

EMAIL = "admin@cafepos.com"
PASSWORD = "CafePos@123"

# Produk khusus untuk pengujian penghapusan
SKU_TARGET = "AUT-DELETE-001"
NAMA_TARGET = "Produk Uji Hapus Selenium"

driver = webdriver.Chrome()
wait = WebDriverWait(driver, 10)

try:
    # 1. Login sebagai Admin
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

    # 2. Cari produk khusus yang akan dihapus
    driver.get(
        BASE_URL + "/admin/products?search=" + SKU_TARGET
    )

    tabel = wait.until(
        EC.visibility_of_element_located((By.XPATH, "//tbody"))
    )

    if SKU_TARGET not in tabel.text:
        print("AUT-08: FAIL - Produk pengujian tidak ditemukan.")
        print("Tambahkan produk khusus dengan SKU:", SKU_TARGET)
    else:
        # 3. Temukan baris produk berdasarkan SKU
        baris = driver.find_element(
            By.XPATH,
            f"//tr[td[contains(normalize-space(), '{SKU_TARGET}')]]"
        )

        # 4. Klik tombol Hapus
        tombol_hapus = baris.find_element(
            By.CSS_SELECTOR, "button[type='submit']"
        )

        # Terima konfirmasi penghapusan
        driver.execute_script(
            "arguments[0].scrollIntoView({block: 'center'});",
            tombol_hapus
        )

        tombol_hapus.click()

        wait.until(EC.alert_is_present())
        driver.switch_to.alert.accept()

        # 5. Verifikasi produk sudah tidak ditemukan
        wait.until(
            EC.text_to_be_present_in_element(
                (By.XPATH, "//tbody"), "Produk belum tersedia."
            )
        )

        print("AUT-08: PASS - Produk berhasil dihapus")
        print("SKU yang dihapus:", SKU_TARGET)

except Exception as e:
    print("AUT-08: FAIL - Pengujian penghapusan gagal")
    print("Penyebab:", e)
    print("URL:", driver.current_url)

finally:
    input("Tekan ENTER untuk menutup browser...")
    driver.quit()
