<p align="center">
  <img src="public/images/logo-rt.jpg" alt="Logo Inventaris RT" width="120" />
</p>

<h1 align="center">Inventaris RT — Sistem Pencatatan Barang Bagian Rumah Tangga</h1>

<p align="center">
  Aplikasi pencatatan inventaris Bagian Rumah Tangga (RT) berbasis <strong>Laravel 13 + PHP 8.3 + MySQL 8.0</strong> dengan integrasi <strong>AI Smart Scan</strong>, <strong>QR Code</strong>, <strong>Export Excel (.xlsx)</strong>, dan desain <strong>Neobrutalism</strong> yang ramah pengguna tanpa perlu panduan panjang.
</p>

> 📄 **Catatan Pengerjaan dengan AI:** Ingin membaca detail proses pembuatan, arsitektur, serta alasan uji coba API Key Gemini Free Tier? Klik dan buka langsung di [**PENGERJAAN_AI.txt**](PENGERJAAN_AI.txt).

---

## 1. Latar Belakang & Solusi

Sebelumnya, tim Bagian Rumah Tangga (RT) mencatat barang inventaris melalui tiga langkah manual yang terpisah:
1. Memfoto barang menggunakan HP/kamera.
2. Mengunggah foto secara manual ke Google Drive.
3. Membuka spreadsheet dan mengetik ulang data satu per satu.

**Inventaris RT** menyatukan seluruh proses tersebut ke dalam satu aplikasi web yang cepat dan intuitif:
- **1x Foto Barang:** Ambil foto langsung dari kamera HP atau unggah dari komputer.
- **Bantuan AI Smart Scan (Opsional + Fallback Lokal):** AI otomatis membantu mengisi Nama Barang, Kategori, Perkiraan Kondisi, dan Deskripsi singkat. Jika tanpa API Key atau offline, sistem otomatis memakai Mode Simulasi Lokal serta tetap mendukung input manual.
- **Tersimpan Rapi di MySQL:** Otomatis mendapatkan kode barang unik (`RT-ELK-0001`, dll) dan Stiker QR Code siap cetak.
- **Export Excel (.xlsx) Asli:** Unduh laporan rapi sekali klik tanpa popup peringatan format.

---

## 2. Arsitektur & Alur Kerja Sistem

```mermaid
flowchart TD
    A["Petugas / Admin RT"] --> B{"Halaman Welcome / Login"}
    B -->|"1-Klik Demo / Login"| C["Beranda (Dashboard & Grafik)"]
    C --> D["FOTO BARANG (Kamera / Upload)"]
    D --> E["SecureUploadService (Cek Magic Bytes + Kompres GD)"]
    E --> F{"AiVisionService"}
    F -->|"API Key Aktif"| G["Live AI Vision (Gemini / OpenRouter / Claude / OpenAI / Groq)"]
    F -->|"Tanpa Key / Offline"| H["Smart Fallback Lokal"]
    G --> I["Auto-Fill Formulir Barang"]
    H --> I
    I --> J["Simpan ke MySQL (items & item_logs)"]
    J --> K["Cetak Stiker QR Code"]
    J --> L["Export Excel (.xlsx) / CSV / Print"]
```

---

## 3. Entity Relationship Diagram (ERD) Database MySQL

Aplikasi menggunakan 6 tabel utama pada database MySQL (`inventaris_rt`):

```mermaid
erDiagram
    USERS ||--o{ ITEMS : "mencatat (created_by)"
    USERS ||--o{ ITEM_LOGS : "melakukan (user_id)"
    USERS ||--o{ AI_SETTINGS : "memperbarui (updated_by)"
    CATEGORIES ||--o{ ITEMS : "mengelompokkan (category_id)"
    LOCATIONS ||--o{ ITEMS : "menempatkan (location_id)"
    ITEMS ||--o{ ITEM_LOGS : "memiliki riwayat (item_id)"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin_rt | petugas_rt"
        string avatar_path
        boolean is_active
        json permissions
        timestamp created_at
    }

    CATEGORIES {
        bigint id PK
        string code UK
        string name
        text description
    }

    LOCATIONS {
        bigint id PK
        string code UK
        string name
        string floor
    }

    ITEMS {
        bigint id PK
        string code UK
        string name
        bigint category_id FK
        bigint location_id FK
        int quantity
        string unit
        enum condition "baik | perlu_servis | rusak_berat"
        string photo_path
        text description
        boolean ai_detected
        json ai_raw_response
        date recorded_at
        bigint created_by FK
        timestamp deleted_at
    }

    ITEM_LOGS {
        bigint id PK
        bigint item_id FK
        bigint user_id FK
        enum action_type "created | condition_updated | moved | updated"
        string from_condition
        string to_condition
        bigint from_location_id FK
        bigint to_location_id FK
        text notes
        string photo_path
        timestamp created_at
    }

    AI_SETTINGS {
        bigint id PK
        string provider
        string provider_label
        string model
        text encrypted_api_key
        string masked_key
        boolean is_active
        bigint updated_by FK
    }
```

---

## 4. Fitur Lengkap Aplikasi

### A. Halaman Umum & Autentikasi
1. **Halaman Welcome (`/`):** Latar animasi jaringan node AI interaktif, perbandingan Cara Lama vs Cara Baru, ringkasan fitur, serta tombol Demo 1-Klik.
2. **Halaman Login (`/login`):** Form masuk manual dan 2 tombol **Masuk Cepat (Demo Petugas RT & Demo Admin RT)** yang otomatis mengganti sesi aktif.

### B. Fitur Operasional (Petugas RT & Admin RT)
3. **Beranda (`/dashboard`):** 4 kartu metrik ringkas (Total Barang, Kondisi Baik, Perlu Servis, Rusak Berat), 2 grafik interaktif Chart.js, daftar barang terbaru, dan barang perlu perhatian.
4. **Foto & Catat Barang (`/items/create`):** Mendukung kamera belakang HP (`capture="environment"`), analisis AI otomatis atau fallback lokal, dan penomoran kode barang otomatis.
5. **Daftar Barang (`/items`):** Tampilan Kartu Foto dan Tabel, pencarian instan, filter Kategori/Ruangan/Kondisi, serta pagination (12 item/halaman).
6. **Detail Barang, QR Code & Riwayat (`/items/{id}`):** QR Code otomatis, tombol **Cetak Stiker QR**, form **Update Kondisi / Pindah Ruangan** beserta upload foto bukti, dan timeline riwayat lengkap.
7. **Laporan & Export Excel (`/reports`):** Pencarian, filter multi-kriteria, unduh **Excel (.xlsx) asli** (`SimpleXlsxExporter`), unduh **CSV**, dan tampilan **Cetak Laporan** resmi.

### C. Fitur Khusus Admin RT
8. **Master Kategori (`/categories`) & Lokasi Ruangan (`/locations`):** Tambah, Edit (modal cepat), dan Hapus kategori/ruangan.
9. **Akun & Hak Akses (`/users`):** Buat akun baru dan atur izin setiap pengguna secara real-time menggunakan **saklar geser ON/OFF** (Status Akun, Export Excel, Hapus Barang, Master Data, Kelola Akun).
10. **Daftar Akun (`/users/directory`):** Pencarian akun, **Lihat Profil** (modal detail + foto), **Edit / Reset Kata Sandi**, dan Hapus akun.
11. **API KEY AI (`/ai-settings`):** Tempel API Key dari provider mana saja (`Google Gemini`, `OpenRouter`, `Anthropic Claude`, `OpenAI`, `Groq`, `DeepSeek`) tanpa edit `.env` — sistem mendeteksi provider secara otomatis dan mengenkripsi key dengan **AES-256**.
12. **Pengaturan Profil (`/profile`):** Unggah foto profil, ubah nama/email/kata sandi, dan hapus akun sendiri dengan konfirmasi kata sandi.

---

## 5. Keamanan Siber & Skalabilitas

- **HTTP Security Headers:** `Content-Security-Policy`, `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, dan `Permissions-Policy: camera=(self)`.
- **Anti Brute-Force:** Rate limiter login maksimal 5 percobaan/menit per IP + email (`HTTP 429`).
- **Upload Foto Aman (`SecureUploadService`):** Verifikasi biner asli gambar (hanya JPG/PNG/WEBP), strip metadata EXIF & kompresi otomatis maksimal `1280px` via PHP GD, nama file UUID acak, serta `.htaccess` anti-eksekusi skrip di folder upload.
- **Anti Formula Injection:** Karakter rumus berbahaya (`=`, `+`, `-`, `@`) pada export CSV dinetralkan otomatis.
- **Enkripsi Data:** `SESSION_ENCRYPT=true` di MySQL dan enkripsi `Crypt::encryptString` (AES-256) untuk API Key AI.
- **Skalabilitas:** Pagination di seluruh tabel, `lazy(500)` pada export Excel/CSV, caching statistik dashboard, dan `loading="lazy"` pada gambar.

---

## 6. Persyaratan & Cara Instalasi

- **PHP:** 8.3+ (ekstensi `pdo_mysql`, `gd`, `mbstring`, `openssl`, `curl`)
- **Database:** MySQL 8.0+
- **Composer**

```bash
git clone https://github.com/BekaGensss/inventaris-rt.git
cd inventaris-rt
composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi MySQL pada `.env`:
```env
APP_NAME="Inventaris RT"
APP_TIMEZONE=Asia/Jakarta
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris_rt
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi dan seeder data contoh (32 data inventaris, 6 kategori, 8 ruangan, 2 akun demo):
```bash
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser. Tidak perlu `npm install` maupun `npm run dev`.

---

## 7. Akun Demo & Pengujian Otomatis

- **Petugas RT:** `petugas.rt@inventaris.local` / `password`
- **Admin RT:** `admin.rt@inventaris.local` / `password`
*(Atau gunakan tombol **Demo Petugas RT** / **Demo Admin RT** di halaman Welcome atau Login).*

Jalankan pengujian otomatis PHPUnit (`InventoryFlowTest` & `SecurityHardeningTest`):
```bash
php artisan test
```
Hasil verifikasi terakhir: **11 Skenario Test (111 Assertions) — Lulus Semua**.

---

## 8. Galeri Tampilan Aplikasi

Berikut adalah dokumentasi visual lengkap seluruh halaman pada aplikasi **Inventaris RT** (dari halaman awal hingga navigasi lengkap **Petugas RT** dan **Admin RT**):

### 1. Halaman Welcome (Landing Page)
![Welcome](docs/screenshots/01-welcome.png)
Halaman utama yang memperkenalkan konsep **1x Foto**, alur kerja terpadu, serta tombol **Demo Petugas RT**, **Demo Admin RT**, dan **Masuk Manual**.

### 2. Halaman Login
![Login](docs/screenshots/02-login.png)
Halaman autentikasi menggunakan email dan password, dilengkapi fitur *Remember Me* serta tombol akses cepat demo untuk pengujian.

### 3. Dashboard Admin RT (Navigasi Terbuka)
![Dashboard Admin RT](docs/screenshots/03-dashboard-admin.png)
Menampilkan ringkasan statistik inventaris secara *real-time* (total barang, kondisi baik, perlu servis, rusak berat), grafik distribusi kategori & ruangan, serta menu lengkap Admin RT di sidebar kiri.

### 4. Dashboard Admin RT (Navigasi Ditutup / Mini Sidebar)
![Dashboard Navigasi Ditutup](docs/screenshots/04-dashboard-sidebar-tutup.png)
Tampilan mode navigasi tertutup (*collapsed sidebar*) yang hanya menampilkan ikon agar area kerja utama lebih luas dan lapang.

### 5. Dashboard Petugas RT
![Dashboard Petugas RT](docs/screenshots/05-dashboard-petugas.png)
Tampilan dashboard saat masuk sebagai **Petugas RT** dengan menu navigasi yang lebih fokus ke operasional harian (Foto Barang, Beranda, Daftar Barang, dan Laporan & Excel).

### 6. Foto Barang (Smart Scan AI & Manual)
![Foto Barang](docs/screenshots/06-foto-barang.png)
Halaman input barang cukup dengan mengunggah/memotret foto. Mendukung **Smart Scan AI (Gemini Vision)** untuk mengisi nama, kategori, kondisi, dan deskripsi otomatis, serta mode *fallback* manual jika AI tidak digunakan.

### 7. Daftar Barang & Filter
![Daftar Barang](docs/screenshots/07-daftar-barang.png)
Halaman inventaris lengkap dengan fitur pencarian, filter berdasarkan kategori, ruangan, dan kondisi, pilihan tampilan Kartu Foto atau Tabel, serta cetak label QR.

### 8. Detail Barang & Stiker QR Code
![Detail & QR Code](docs/screenshots/08-detail-qr.png)
Menampilkan informasi lengkap aset beserta foto dan **Stiker QR Code** yang dapat langsung dicetak (*Print*) untuk ditempel pada barang fisik.

### 9. Laporan & Export Excel (.xlsx)
![Laporan Excel](docs/screenshots/09-laporan-excel.png)
Halaman rekapitulasi dan filter laporan inventaris sebelum diunduh ke format **Microsoft Excel (.xlsx)** yang rapi dan siap cetak.

### 10. Kelola Kategori
![Kelola Kategori](docs/screenshots/10-kategori.png)
Halaman manajemen master data kategori barang (tambah, ubah, dan hapus kategori) untuk menjaga pengelompokan aset tetap terstruktur.

### 11. Kelola Ruangan
![Kelola Ruangan](docs/screenshots/11-ruangan.png)
Halaman manajemen master data ruangan/lokasi penyimpanan barang agar pelacakan posisi aset lebih akurat.

### 12. Akun & Hak Akses (Role Admin)
![Akun & Hak Akses](docs/screenshots/12-akun-akses.png)
Halaman khusus **Admin RT** untuk mengatur peran (*role*) pengguna antara Admin RT dan Petugas RT serta memantau status aktif akun.

### 13. Daftar Akun Pengguna (Role Admin)
![Daftar Akun](docs/screenshots/13-daftar-akun.png)
Menampilkan daftar seluruh pengguna terdaftar beserta hak aksesnya, dilengkapi fitur tambah akun baru, edit data pengguna, dan hapus akun.

### 14. Pengaturan API Key AI (Role Admin)
![API Key AI](docs/screenshots/14-api-key-ai.png)
Halaman khusus **Admin RT** untuk mengelola konfigurasi **Gemini API Key** yang tersimpan aman (terenkripsi di database) guna mengaktifkan fitur Smart Scan AI.

### 15. Profil Pengguna
![Profil](docs/screenshots/15-profil.png)
Halaman pengaturan profil pribadi bagi pengguna yang sedang login untuk memperbarui nama, email, atau mengganti kata sandi (*password*).
