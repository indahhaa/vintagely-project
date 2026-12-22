# Vintagely — Proyek Laravel Utuh (Tanpa Copy-Paste Manual)

Seluruh struktur proyek Laravel (artisan, composer.json, package.json, auth login/register, models, migrations, controllers, views) sudah ada di satu folder ini.

## Cara Menjalankan di Laragon
1. Ekstrak folder `vintagely-laravel-project` ke `C:\laragon\www\` (boleh ganti nama jadi `vintagely`).
2. Pastikan MySQL Laragon menyala (port `3306`), lalu buat database baru bernama **`vintagely`**.
3. Klik dua kali **`setup.bat`** (atau jalankan perintah di dalamnya satu per satu via terminal Laragon).
4. Setelah selesai, jalankan:
   ```bash
   php artisan serve
   ```
   lalu buka **`http://127.0.0.1:8000`** di browser.

## Akun Demo (Seeder)
- Email: `owner@vintagely.id`
- Password: `password123`
