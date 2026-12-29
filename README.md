# Lumière Foto Studio

Aplikasi web **booking dan manajemen studio fotografi** berbasis **Laravel + MySQL + Blade + Bootstrap 5 (CDN)** yang siap dijalankan secara langsung di lingkungan **Laragon (Windows)** tanpa ketergantungan build frontend (`npm run dev` / Vite).

---

## Deskripsi Aplikasi

**Lumière Foto Studio** dirancang untuk memudahkan pelanggan memilih paket pemotretan, menjelajahi portofolio galeri, memeriksa ketersediaan slot jam studio secara real-time, memesan jadwal tanpa bentrok, mencetak bukti reservasi, hingga memberikan ulasan setelah sesi selesai. Di sisi pengelola, tersedia Panel Admin lengkap dengan analitik Chart.js 6 bulan terakhir, moderasi booking, serta CRUD katalog paket dan galeri berfitur unggah gambar.

---

## Fitur Utama

### Publik & Customer
- **Landing Page Editorial:** Hero section, filosofi & keunggulan studio, preview paket populer, galeri portofolio terbaru, testimoni terverifikasi beserta rata-rata rating, dan ajakan reservasi.
- **Katalog Paket Foto (`/paket`):** Filter kategori, pencarian nama/deskripsi paket, pagination Bootstrap 5, serta halaman detail (`/paket/{slug}`) dengan tombol pesan langsung.
- **Galeri Portofolio (`/galeri`):** Grid foto responsif dengan filter kategori real-time via JavaScript dan **Lightbox Modal JavaScript murni** (dukungan tombol `Esc`).
- **Autentikasi Manual (`/login`, `/register`):** Registrasi otomatis ber-role `customer`, hashing `Hash::make()`, regenerasi sesi, proteksi CSRF & XSS, dan pesan validasi Bahasa Indonesia.
- **Sistem Reservasi Anti-Bentrok (`/booking/buat`):** Ringkasan harga/durasi/foto real-time via JavaScript, pengecekan slot jam terisi via JSON (`/booking/cek-slot`), validasi anti-bentrok jadwal di backend dalam transaksi database, kode unik `FS-YYYYMMDD-XXXX`, serta kalkulasi harga murni di server.
- **Riwayat Booking & Struk Cetak (`/booking/saya`):** Daftar reservasi pribadi dengan proteksi anti-IDOR, badge status berwarna, bukti reservasi siap cetak (`window.print()`), pembatalan mandiri untuk status `pending`, dan ulasan bintang 1–5 interaktif untuk sesi `completed`.

### Panel Admin (`/admin/dashboard`)
- **Dashboard Analitik:** 4 kartu KPI (Total Booking, Menunggu Konfirmasi, Total Pendapatan Terkonfirmasi/Selesai, Paket Aktif), **Grafik Dual-Axis Chart.js** 6 bulan terakhir (jumlah booking & pendapatan), dan daftar 5 booking terbaru.
- **CRUD Kategori (`/admin/categories`):** Auto-slug unik, pencarian, pagination, dan jumlah relasi paket/galeri.
- **CRUD Paket Foto (`/admin/packages`):** Upload gambar (`jpg,jpeg,png,webp` maks. 2 MB), preview gambar sebelum upload via JavaScript, penghapusan file gambar lama saat update/delete, dan proteksi hapus jika sudah terikat booking.
- **CRUD Galeri Portofolio (`/admin/galleries`):** Upload gambar, pengelompokan kategori, filter admin, dan pembersihan file otomatis saat dihapus.
- **Manajemen Booking (`/admin/bookings`):** Filter tab status, pencarian kode/customer/paket, tombol aksi cepat (`Konfirmasi`, `Selesaikan`, `Batalkan`), dan hapus permanen dengan konfirmasi.
- **Moderasi Ulasan (`/admin/reviews`):** Daftar testimoni masuk, rata-rata rating, dan opsi hapus ulasan.

---

## Struktur Database & ERD Ringkas

Aplikasi menggunakan **6 tabel utama MySQL** (zona waktu `Asia/Jakarta`, mata uang Rupiah):

```mermaid
erDiagram
    users ||--o{ bookings : "membuat"
    users ||--o{ reviews : "menulis"
    categories ||--o{ packages : "mengelompokkan"
    categories ||--o{ galleries : "mengkategorikan"
    packages ||--o{ bookings : "dipesan pada"
    bookings ||--o| reviews : "memiliki maksimal 1"

    users {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin | customer"
        string phone nullable
    }
    categories {
        bigint id PK
        string name
        string slug UK
        text description nullable
    }
    packages {
        bigint id PK
        bigint category_id FK
        string name
        string slug UK
        text description
        bigint price
        int duration_minutes
        int included_photos
        string image nullable
        boolean is_active
    }
    galleries {
        bigint id PK
        bigint category_id FK nullable
        string title
        string image
        string caption nullable
    }
    bookings {
        bigint id PK
        string booking_code UK "FS-YYYYMMDD-XXXX"
        bigint user_id FK
        bigint package_id FK
        date booking_date
        time booking_time
        text notes nullable
        bigint total_price
        enum status "pending | confirmed | completed | cancelled"
    }
    reviews {
        bigint id PK
        bigint booking_id FK UK
        bigint user_id FK
        tinyint rating "1-5"
        text comment
    }
```

---

## Daftar Akun Demo

Seluruh akun demo di bawah dibuat otomatis melalui `php artisan migrate:fresh --seed`:

| Peran | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@fotostudio.test` | `password` |
| **Customer 1** | `customer@fotostudio.test` | `password` |
| **Customer 2** | `nadia@fotostudio.test` | `password` |

---

## Panduan Instalasi di Laragon (Windows)

1. **Siapkan folder proyek**
   Pastikan proyek berada di `C:\laragon\www\foto-studio` (atau clone dari GitHub):
   ```bash
   git clone https://github.com/fizanraka-eng/foto-studio.git C:\laragon\www\foto-studio
   cd C:\laragon\www\foto-studio
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Salin dan sesuaikan file environment**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Pastikan konfigurasi database di `.env` sesuai dengan MySQL Laragon:
   ```env
   APP_NAME="Lumière Foto Studio"
   APP_TIMEZONE=Asia/Jakarta
   APP_LOCALE=id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=foto_studio
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Jalankan Apache & MySQL di Laragon, lalu buat database**
   Buka HeidiSQL / phpMyAdmin dan buat database baru bernama:
   ```sql
   CREATE DATABASE foto_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. **Aktifkan ekstensi PHP `gd` & pastikan izin tulis folder**
   - Di Laragon, klik **Menu → PHP → Extensions → `gd`** (atau buka `php.ini`, hilangkan tanda `;` pada `;extension=gd`, lalu restart Apache). Ekstensi `gd` diperlukan agar seeder dapat membuat gambar sampel secara otomatis dan validasi gambar bekerja.
   - Pastikan folder `storage\` (beserta seluruh subfoldernya) dan `bootstrap\cache\` memiliki izin tulis penuh (writable). Jika proyek baru di-clone di Windows dan muncul error permission, pastikan tidak berstatus *Read-only* pada Properties folder atau jalankan melalui Command Prompt:
     ```bat
     icacls storage /grant Users:(OI)(CI)M /T
     icacls bootstrap\cache /grant Users:(OI)(CI)M /T
     ```

6. **Buat symlink storage & jalankan migrasi + seeder**
   ```bash
   php artisan storage:link
   php artisan migrate:fresh --seed
   ```
   > Seeder akan membuat gambar sampel JPEG valid secara otomatis ke `storage/app/public/packages/` dan `storage/app/public/galleries/` menggunakan ekstensi PHP GD sehingga seluruh gambar langsung tampil tanpa internet.

7. **Akses aplikasi di browser**
   - Via Virtual Host Laragon: `http://foto-studio.test`
   - Via subfolder Apache: `http://localhost/foto-studio/public`
   - Via Artisan Server: `php artisan serve` lalu buka `http://127.0.0.1:8000`

---

## Pembagian Kontribusi Tim

| Tahap | Anggota | Identitas / Username GitHub | Email | Branch | Fokus Modul |
| :---: | :--- | :--- | :--- | :--- | :--- |
| **1** | **Utama / Maintainer** | `fizanraka-eng` | `fizan.raka@mhs.itenas.ac.id` | `main` | Setup Laravel, konfigurasi `.env`/`.gitignore`, Role Auth, Middleware, Blade Layouts, CSS/JS Editorial, Landing Page, serta merge PR/branch |
| **2** | **Rapi** | `rafiseptiansyah` | `rafi.septiansyah@mhs.itenas.ac.id` | `feat/katalog-galeri` | Migrasi & Model `categories`, `packages`, `galleries`, Admin CRUD + upload gambar, katalog publik, filter real-time & Lightbox galeri |
| **3** | **Idham** | `idhamputras` | `idhamputraaa@gmail.com` | `feat/booking-reservasi` | Migrasi & Model `bookings`, validasi anti-bentrok jadwal, generator kode `FS-YYYYMMDD-XXXX`, kalkulasi harga server, riwayat customer & cetak struk |
| **4** | **Ilham** | `Ilham Bambang` | `ilham.bambang@mhs.itenas.ac.id` | `feat/admin-dashboard-review` | Migrasi & Model `reviews`, ulasan bintang customer, Dashboard KPI & Chart.js, moderasi booking & ulasan admin, `DatabaseSeeder` (GD offline), dan `README.md` |

---

## Catatan Keamanan

- Folder `.agent/`, file `.env`, `vendor/`, dan `node_modules/` dikecualikan melalui `.gitignore`.
- Semua form menggunakan token `@csrf`, output teks ter-escape via `{{ }}` (anti-XSS), validasi ketat di server-side, dan upload gambar dibatasi MIME `jpg,jpeg,png,webp` maks. 2 MB.
- Seluruh aksi melihat, membatalkan, dan mengulas booking memeriksa kepemilikan (`user_id === Auth::id()`) untuk mencegah celah IDOR.
