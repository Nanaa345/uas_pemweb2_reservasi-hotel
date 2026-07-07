# Hotel Management System

Sistem manajemen hotel berbasis Laravel 11 dengan UI modern menggunakan Tailwind CSS. Dirancang untuk mengelola reservasi kamar, data tamu, kategori kamar, pengguna, hingga cetak voucher QR dan export laporan.

## Fitur Utama

- **Dashboard** — statistik real-time (total kamar, booking, tamu, pendapatan) dengan grafik Chart.js
- **Manajemen Kamar** — CRUD kamar dengan status (available / booked / occupied)
- **Kategori Kamar** — kelola tipe kamar beserta harga per malam
- **Booking** — reservasi multi-kamar, check-in / check-out, cetak voucher PDF dengan QR code
- **Data Tamu** — CRUD data tamu
- **Manajemen Pengguna** — CRUD pengguna dengan role admin / petugas
- **Activity Log** — audit trail otomatis untuk semua perubahan data
- **Dark Mode** — toggle gelap/terang di sidebar
- **Export Laporan** — export booking ke Excel dan PDF

## Teknologi

- Laravel 11
- Tailwind CSS 4
- Alpine.js
- Chart.js (grafik dashboard)
- DomPDF (cetak voucher PDF)
- SimpleExcel (export Excel)
- SQLite (database default, bisa diganti MySQL)

## Instalasi

### Prasyarat

- PHP >= 8.2
- Composer
- Node.js & npm (untuk build asset)
- SQLite terbundel di PHP (atau MySQL/MariaDB)

### Langkah-langkah

```bash
# 1. Clone repo
git clone <url-repo>
cd hotel

# 2. Install dependensi PHP
composer install

# 3. Install dependensi Node
npm install

# 4. Copy .env
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Build asset frontend
npm run build

# 7. Buat database & jalankan migration + seed
touch database/database.sqlite
php artisan migrate:fresh --seed

# 8. Jalankan server
php artisan serve
```

Buka **http://127.0.0.1:8000** di browser.

### Akun Default (hasil seed)

| Role    | Email              | Password |
|---------|--------------------|----------|
| Admin   | admin@hotel.test   | password |
| Petugas | petugas@hotel.test | password |

## Struktur Project

```
app/
├── Http/Controllers/Admin/   — controller modul admin
├── Mail/                    — notifikasi email booking
├── Models/                  — model Eloquent
├── Observers/               — ActivityLogObserver
routes/
├── web.php                  — route utama
├── auth.php                 — route autentikasi
resources/views/
├── admin/                   — view modul admin
├── auth/                    — login / register
├── emails/                  — template email
├── layouts/                 — admin layout + guest layout
database/
├── factories/               — model factory
├── migrations/              — migrasi database
├── seeders/                 — database seeder
```

## Perintah Umuh

```bash
php artisan serve              # jalankan dev server
php artisan migrate:fresh --seed  # reset database + seed ulang
npm run build                  # build asset production
npm run dev                    # build asset watch mode
```

## Lisensi

MIT License
