# ShareThings – Peer-to-Peer Rental Marketplace

**Share More, Earn More.**

ShareThings adalah aplikasi web berbasis Laravel yang memungkinkan pengguna menyewakan barang miliknya dan menyewa barang milik pengguna lain. Aplikasi ini dirancang untuk mempermudah proses penyewaan barang secara online, mulai dari pencarian barang, pengajuan penyewaan, pembayaran, hingga pengembalian barang.

## 1. Latar Belakang

Tidak semua orang perlu membeli barang yang hanya digunakan sesekali. Di sisi lain, banyak orang memiliki barang yang jarang digunakan tetapi masih mempunyai nilai manfaat.

ShareThings hadir sebagai platform yang mempertemukan pemilik barang dan calon penyewa dalam satu sistem. Pemilik dapat memperoleh penghasilan tambahan, sedangkan penyewa dapat menggunakan barang sesuai kebutuhan tanpa harus membelinya.

## 2. Tujuan Proyek

- Menyediakan platform penyewaan barang berbasis web.
- Memudahkan pengguna menawarkan barang untuk disewakan.
- Memudahkan pengguna mencari dan menyewa barang.
- Membantu mengelola proses penyewaan dan pembayaran.
- Menyediakan sistem ulasan dan laporan pengguna.

## 3. Fitur Utama

### Pengguna
- Registrasi dan login.
- Melihat serta mencari barang yang tersedia.
- Melihat detail barang.
- Menambahkan, mengubah, dan menghapus barang milik sendiri.
- Mengajukan permintaan penyewaan.
- Melihat riwayat penyewaan.
- Mengunggah bukti pembayaran.
- Mengajukan pengembalian barang.
- Memberikan ulasan dan rating.
- Melaporkan barang atau pengguna.
- Mengelola profil.
- Melihat notifikasi.

### Pemilik Barang
- Mengelola barang yang disewakan.
- Melihat permintaan penyewaan.
- Menyetujui atau menolak permintaan penyewaan.
- Mengonfirmasi serah terima barang.
- Mengonfirmasi pengembalian barang.

### Administrator
- Mengakses dashboard administrator.
- Memverifikasi atau menolak pembayaran.
- Melihat dan mengelola laporan pengguna.

## 4. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.4 | Bahasa pemrograman backend |
| Laravel 13 | Framework aplikasi web |
| MySQL | Sistem manajemen database |
| Blade | Template halaman |
| HTML | Struktur halaman |
| CSS | Tampilan aplikasi |
| JavaScript | Interaksi halaman |
| Vite dan NPM | Pengelolaan aset frontend |
| Git dan GitHub | Version control |

## 5. Alur Penyewaan

1. Pengguna memilih barang yang ingin disewa.
2. Pengguna mengajukan permintaan penyewaan dengan menentukan tanggal.
3. Pemilik barang menyetujui atau menolak permintaan.
4. Jika disetujui, penyewa melakukan transfer dan mengunggah bukti pembayaran.
5. Administrator memverifikasi pembayaran.
6. Setelah pembayaran diverifikasi, dilakukan serah terima barang.
7. Setelah masa sewa selesai, penyewa mengajukan pengembalian.
8. Pemilik mengonfirmasi pengembalian barang.
9. Transaksi selesai dan pengguna dapat memberikan ulasan.

## 6. Struktur Database

| Tabel | Fungsi |
|---|---|
| users | Menyimpan data pengguna dan administrator |
| categories | Menyimpan kategori barang |
| items | Menyimpan informasi barang |
| item_images | Menyimpan foto barang |
| rentals | Menyimpan transaksi penyewaan |
| payments | Menyimpan informasi pembayaran |
| reviews | Menyimpan ulasan dan rating |
| reports | Menyimpan laporan pengguna |
| notifications | Menyimpan notifikasi |

Aplikasi juga menggunakan tabel pendukung bawaan Laravel.

## 7. Persyaratan Sistem

- PHP 8.4 atau versi yang kompatibel dengan Laravel 13.
- Composer.
- MySQL.
- Node.js dan NPM.
- Git.

## 8. Instalasi dan Menjalankan Aplikasi

### A. Clone Repository

```bash
git clone -b develop https://github.com/GosyenTampubolon/sharethings.git
cd sharethings
```

### B. Install Dependencies

```bash
composer install
npm install
```

### C. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Buat database dengan nama `sharethings` pada MySQL, kemudian sesuaikan konfigurasi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sharethings
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL masing-masing.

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

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## 9. Hak Akses Pengguna

| Peran | Hak Akses |
|---|---|
| User | Mengelola barang, menyewa barang, melakukan pembayaran, memberikan ulasan, dan mengelola profil |
| Admin | Mengakses dashboard admin, memverifikasi pembayaran, dan mengelola laporan |

Satu akun pengguna dapat berperan sebagai pemilik barang sekaligus penyewa.

## 10. Metode Pembayaran

ShareThings menggunakan metode transfer bank secara manual. Penyewa mengunggah bukti pembayaran melalui aplikasi, kemudian administrator melakukan pemeriksaan dan verifikasi.

Aplikasi ini belum menggunakan payment gateway otomatis.

## 11. Repository

GitHub Repository: https://github.com/GosyenTampubolon/sharethings

Branch pengembangan: `develop`

---

**ShareThings – Share More, Earn More.**