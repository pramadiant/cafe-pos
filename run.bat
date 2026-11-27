@echo off
title Cafe POS Server - Port 8085
echo ====================================================================
echo                CAFE POS - COFFEE SHOP MANAGEMENT SYSTEM
echo ====================================================================
echo.
echo Membuka server lokal pada port 8085...
echo URL Web      : http://127.0.0.1:8085
echo.
echo Kredensial Login:
echo   - Administrator : admin@cafepos.test / AdminCafe123!
echo   - Kasir / Staf  : kasir@cafepos.test / KasirCafe123!
echo.
echo Tekan Ctrl+C untuk menghentikan server.
echo ====================================================================
echo.
php artisan serve --port=8085
pause
