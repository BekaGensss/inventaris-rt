# Inventaris RT - Bagian Rumah Tangga

Aplikasi pencatatan inventaris Bagian Rumah Tangga (RT) berbasis **Laravel + PHP 8.3 + MySQL** dengan integrasi **AI Smart Scan** dan desain **Neobrutalism** yang ramah pengguna (tanpa perlu panduan panjang).

## Fitur Utama
- **1x Foto, AI Langsung Mengisi Form**: Upload atau foto langsung dari kamera HP, AI membantu mengenali nama barang, kategori, perkiraan kondisi, dan deskripsi singkat (mendukung Gemini Vision / OpenAI Vision, serta Mode AI Simulasi otomatis jika tanpa API key).
- **Desain Neobrutalism Kontras Tinggi**: Border tegas, tombol besar **FOTO BARANG**, mudah dilihat di layar HP maupun PC.
- **QR Code & Cetak Stiker Label**: Setiap barang otomatis mendapat kode unik (`RT-ELK-0001`, dll) dan QR Code siap cetak.
- **Riwayat Kondisi & Mutasi Ruangan**: Mencatat perpindahan ruangan dan perubahan kondisi barang lengkap dengan foto bukti.
- **Export Excel (CSV) & Cetak Laporan**: Pengganti spreadsheet yang siap diunduh sekali klik atau dicetak resmi.
- **1-Klik Demo Login**: Tersedia tombol masuk cepat untuk **Petugas RT** dan **Admin RT**.

## Persyaratan
- PHP 8.3+
- MySQL 8.0+
- Composer

## Cara Instalasi
```bash
git clone <url-repo-anda>
cd inventaris-rt
composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi MySQL pada `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris_rt
DB_USERNAME=root
DB_PASSWORD=
```

*(Opsional)* Isi API key AI Vision jika ingin menggunakan AI real-time:
```env
GEMINI_API_KEY=
# atau
OPENAI_API_KEY=
```

Jalankan migrasi, seeder data demo, dan link storage:
```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## Akun Demo
- **Petugas RT**: `petugas.rt@inventaris.local` / `password`
- **Admin RT**: `admin.rt@inventaris.local` / `password`
*(Atau cukup klik tombol **Masuk Cepat** di halaman Login).*
