# Laravel Rumah Sakit & Pasien Management

Sistem manajemen data Rumah Sakit dan Pasien berbasis Laravel 10, dengan fitur DataTables (Yajra v10), autentikasi admin, dan seeder data dummy.

---

## Fitur Utama

-   Manajemen data Rumah Sakit (CRUD)
-   Manajemen data Pasien (CRUD, relasi ke Rumah Sakit)
-   Sidebar navigasi (Rumah Sakit & Pasien)
-   DataTables (Yajra v10) untuk tabel interaktif (filter, pagination)
-   Filter pasien berdasarkan rumah sakit
-   Seeder data dummy (user admin, rumah sakit, pasien)
-   Autentikasi admin

---

## Cara Setup Project

### 1. Clone & Install Dependency

```bash
git clone <repo-url>
cd laravel_adi94958
composer install
npm install
```

### 2. Copy & Konfigurasi Environment

```bash
cp .env.example .env
```

Edit `.env` sesuai database lokal Anda (MySQL):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Generate Key

```bash
php artisan key:generate
```

### 4. Migrasi & Seeder

```bash
php artisan migrate:fresh --seed
```

Seeder akan otomatis mengisi:

-   12 data rumah sakit
-   30 data pasien (acak, terhubung ke rumah sakit)
-   1 user admin (username: admin, password: password)

### 5. Jalankan Server

```bash
php artisan serve
```

Akses di http://localhost:8000

### 6. Install Yajra DataTables (sudah di composer.json)

Jika belum, jalankan:

```bash
composer require yajra/laravel-datatables-oracle:"~10.0"
```

---

## Akun Default

-   Username: `admin`
-   Password: `password`

---
