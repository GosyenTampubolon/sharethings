# ShareThings – Peer-to-Peer Rental Marketplace

**Share More, Earn More.**

ShareThings adalah aplikasi web berbasis Laravel yang memungkinkan pengguna menyewakan barang miliknya dan menyewa barang milik pengguna lain. Aplikasi ini dirancang untuk mempermudah proses penyewaan barang secara online, mulai dari pencarian barang, pengajuan penyewaan, pembayaran, hingga pengembalian barang.

## 1. Latar Belakang

Tidak semua orang perlu membeli barang yang hanya digunakan sesekali. Di sisi lain, banyak orang memiliki barang yang jarang digunakan tetapi masih memiliki nilai manfaat.

ShareThings hadir sebagai platform yang mempertemukan pemilik barang dan calon penyewa dalam satu sistem. Dengan demikian, pemilik dapat memperoleh penghasilan tambahan, sedangkan penyewa dapat menggunakan barang sesuai kebutuhan tanpa harus membelinya.

## 2. Tujuan Proyek

- Menyediakan platform penyewaan barang berbasis web.
- Memudahkan pengguna menawarkan barang untuk disewakan.
- Memudahkan pengguna mencari dan menyewa barang.
- Membantu mengelola proses penyewaan dan pembayaran.
- Membangun sistem penyewaan dengan alur yang terstruktur.

## 3. Fitur Utama

### Pengguna
- Registrasi dan login.
- Melihat dan mencari barang yang tersedia.
- Melihat detail barang.
- Menambahkan, mengubah, dan menghapus barang milik sendiri.
- Mengajukan penyewaan barang.
- Melihat riwayat penyewaan.
- Mengunggah bukti pembayaran.
- Melakukan konfirmasi pengembalian.
- Memberikan ulasan dan rating.
- Melaporkan barang atau pengguna.
- Mengelola profil.
- Melihat notifikasi.

### Pemilik Barang
- Mengelola daftar barang yang disewakan.
- Melihat permintaan penyewaan.
- Menyetujui atau menolak permintaan penyewaan.
- Melakukan konfirmasi serah terima dan pengembalian barang.

### Administrator
- Melihat dashboard administrasi.
- Memverifikasi pembayaran.
- Mengelola laporan pengguna.

## 4. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.4 | Bahasa pemrograman backend |
| Laravel 13 | Framework aplikasi web |
| MySQL | Database |
| Blade | Template halaman |
| HTML, CSS | Struktur dan tampilan |
| JavaScript | Interaksi halaman |
| Bootstrap | Komponen dan styling antarmuka |
| Git & GitHub | Version control |

## 5. Persyaratan Sistem

Pastikan perangkat sudah memiliki:
- PHP 8.4 atau versi yang kompatibel.
- Composer.
- MySQL.
- Node.js dan NPM.
- Git.

## 6. Instalasi dan Menjalankan Proyek

### A. Clone Repository

```bash
git clone https://github.com/GosyenTampubolon/sharethings.git
cd sharethings
```

### B. Install Dependencies

```bash
composer install
npm install
```

### C. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

```bash
cp .env.example .env
```

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sharethings
DB_USERNAME=root
DB_PASSWORD=
```

Buat database dengan nama `sharethings` pada MySQL.

### D. Generate Application Key

```bash
php artisan key:generate
```

### E. Migrasi dan Seeder Database

```bash
php artisan migrate --seed
```

### F. Storage Link

```bash
php artisan storage:link
```

### G. Build Frontend

```bash
npm run build
```

### H. Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser dan akses:

`http://127.0.0.1:8000`

## 7. Alur Penyewaan

1. Pengguna memilih barang yang ingin disewa.
2. Pengguna mengajukan permintaan penyewaan dengan menentukan tanggal.
3. Pemilik barang menyetujui atau menolak permintaan.
4. Jika disetujui, penyewa melakukan transfer dan mengunggah bukti pembayaran.
5. Administrator memverifikasi pembayaran.
6. Barang
