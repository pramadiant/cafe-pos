@echo off
title Cafe POS - Selenium Automation Tests
cls
echo ====================================================================
echo         CAFE POS - AUTOMATION TEST RUNNER (SELENIUM PYTHON)
echo ====================================================================
echo.
echo [1/2] Memeriksa dependensi Selenium Python...
python -c "import selenium" >nul 2>&1
if %errorlevel% neq 0 (
    echo       Library Selenium belum terpasang. Menginstall otomatis...
    pip install selenium
    echo.
) else (
    echo       Selenium sudah terpasang. Siap melanjutkan.
)

echo.
echo [2/2] Memastikan target web aktif dan menjalankan pengujian...
echo       (Pastikan web Cafe POS sudah menyala via run.bat di port 8085)
echo.

cd "%~dp0\automation"
python run_all.py

echo.
pause
