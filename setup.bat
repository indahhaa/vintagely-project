@echo off
echo === Setup Otomatis Vintagely Laravel ===
if not exist .env copy .env.example .env
call composer install
call npm install
call npm run build
call php artisan key:generate
echo.
echo Pastikan database MySQL bernama "vintagely" sudah dibuat di Laragon!
pause
call php artisan migrate --seed
echo.
echo SELESAI! Jalankan: php artisan serve lalu buka http://127.0.0.1:8000
pause
