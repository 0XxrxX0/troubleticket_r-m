@echo off
title SIMWT - PT Mada Wikri Tunggal
set PATH=C:\laragon\bin\php\php-8.3.16-Win32-vs16-x64;C:\laragon\bin\composer;C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin;%PATH%
echo ========================================================
echo  SIMWT - PT Mada Wikri Tunggal
echo  Menjalankan Server Laravel di http://127.0.0.1:8000
echo ========================================================
php artisan serve
pause
