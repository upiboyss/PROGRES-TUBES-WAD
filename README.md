# Modul Instruktur & Coach — versi Laravel

## Langkah pemasangan
1. Buat project baru (Laravel 10/11/12):
   composer create-project laravel/laravel instruktur-app
2. Salin isi folder ini ke dalam project (timpa file jika diminta):
   - app/Models/Instruktur.php
   - app/Http/Controllers/InstrukturController.php
   - database/migrations/2025_01_01_000000_create_instruktur_table.php
   - database/seeders/InstrukturSeeder.php
   - resources/views/layouts/app.blade.php
   - resources/views/instruktur/*
   - routes/web.php
   - public/css/style.css
3. Buat database `db_olahraga` di phpMyAdmin, lalu atur file .env:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_olahraga
   DB_USERNAME=root
   DB_PASSWORD=
4. Jalankan:
   php artisan migrate
   php artisan db:seed --class=InstrukturSeeder
   php artisan serve
5. Buka http://127.0.0.1:8000
