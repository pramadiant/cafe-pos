"""
Test Suite Runner: Menjalankan Seluruh Pengujian Otomatis Selenium (Cafe POS)
"""
import os
import sys
import time

# Pastikan path folder automation dikenali
current_dir = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, current_dir)
os.environ["AUTOMATION_RUNNER"] = "1"

import config

TESTS = [
    ("test_login.py", "AUT-01, AUT-02: Otentikasi Admin & Validasi Password"),
    ("test_role_access.py", "AUT-03, AUT-04: Hak Akses Kasir & Proteksi URL"),
    ("test_search_product.py", "AUT-07A/B/C: Pencarian Nama, SKU, & Kata Kunci Kosong"),
    ("test_create_product.py", "AUT-05: Penambahan Produk Baru ke Database"),
    ("test_edit_product.py", "AUT-06: Pembaruan Data Menu Produk"),
    ("test_delete_product.py", "AUT-08: Penghapusan Item Menu Produk"),
]

def main():
    headless = "--headless" in sys.argv or os.environ.get("HEADLESS", "0") == "1"
    
    print("=" * 68)
    print("        CAFE POS - AUTOMATION TEST RUNNER (SELENIUM WEBDRIVER)")
    print("=" * 68)
    print(f" Target URL : {config.BASE_URL}")
    print(f" Akun Admin : {config.ADMIN_EMAIL}")
    print(f" Akun Kasir : {config.CASHIER_EMAIL}")
    print(f" Browser    : Google Chrome (Headless: {headless})")
    print("-" * 68)

    results = []
    total_start = time.time()

    for filename, label in TESTS:
        module_name = filename[:-3]
        print(f"\n>> Menjalankan: {filename} ({label})...")
        t0 = time.time()

        try:
            # Import and run test function
            module = __import__(module_name)
            passed = module.run_test(headless=headless)
        except Exception as e:
            print(f"   [ERROR] Gagal mengeksekusi modul {filename}: {e}")
            passed = False

        duration = time.time() - t0
        status_str = "PASS" if passed else "FAIL"
        results.append((filename, label, status_str, duration))

    total_time = time.time() - total_start

    print("\n" + "=" * 68)
    print("                        REKAP HASIL PENGUJIAN")
    print("=" * 68)
    print(f"{'No':<3} | {'Nama File Skrip':<24} | {'Status':<6} | {'Durasi':<8} | {'Keterangan'}")
    print("-" * 68)

    passed_count = sum(1 for r in results if r[2] == "PASS")
    failed_count = len(results) - passed_count

    for i, (fname, label, status, dur) in enumerate(results, 1):
        status_display = f"[{status}]"
        print(f"{i:<3} | {fname:<24} | {status_display:<6} | {dur:5.2f}s  | {label[:28]}")

    print("-" * 68)
    success_rate = (passed_count / len(results)) * 100
    print(f"TOTAL: {len(results)} Skrip | LULUS: {passed_count} | GAGAL: {failed_count} | RATE: {success_rate:.0f}%")
    print(f"Waktu Total Pengujian: {total_time:.2f} detik")
    print("=" * 68)

    if failed_count == 0:
        print("\n [SUKSES] Seluruh skrip pengujian otomatis berjalan 100% LULUS!\n")
        return 0
    else:
        print(f"\n [PERINGATAN] Ada {failed_count} skrip yang memerlukan perhatian.\n")
        return 1

if __name__ == "__main__":
    exit_code = main()
    sys.exit(exit_code)
