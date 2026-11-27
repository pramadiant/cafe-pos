@echo off
title Cafe POS - Selenium Automation Tests
cls
echo ====================================================================
echo         CAFE POS - AUTOMATION TEST RUNNER (SELENIUM PYTHON)
echo ====================================================================
echo.
echo Pastikan server Cafe POS sudah berjalan (misal via run.bat di port 8085).
echo.
echo Memulai pengujian otomatis 6 skrip Selenium...
echo.

cd "%~dp0\automation"
python run_all.py

echo.
pause
