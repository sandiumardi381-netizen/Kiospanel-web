# KiosPanel Sewa Bot — Starter MVP

Panel web PHP + MySQL untuk menjual paket sewa bot/hosting bot dengan:
- Login pelanggan dan admin
- Katalog paket, pemesanan, dan status langganan
- Pembayaran manual via transfer/QRIS (admin memverifikasi)
- Upload bukti pembayaran
- Admin mengelola paket, pesanan, dan pelanggan
- Dashboard ringkasan

## Persyaratan
- PHP 8.1+
- MySQL 5.7+ / MariaDB 10.4+
- Ekstensi PDO MySQL, fileinfo
- HTTPS sangat disarankan

## Instalasi
1. Buat database dan user MySQL.
2. Import `database.sql`.
3. Salin folder project ke hosting/server yang mendukung PHP.
4. Edit `config.php`: database, `APP_URL`, dan `PAYMENT_INSTRUCTIONS`.
5. Pastikan folder `uploads/` bisa ditulis oleh PHP (izin 755/775 sesuai hosting).
6. Buka `https://domain-kamu/install.php` satu kali untuk membuat admin awal.
7. Setelah berhasil, HAPUS `install.php`.
8. Login melalui `/login.php`.

Akun admin awal:
- Email: `admin@example.com`
- Password: `GantiPassword123!`
Segera ubah password setelah login.

## Alur transaksi
1. Pelanggan daftar/login.
2. Pilih paket dan tekan Pesan.
3. Sistem membuat order berstatus `pending`.
4. Pelanggan transfer sesuai instruksi dan unggah bukti.
5. Admin memeriksa bukti, lalu mengubah status menjadi `active` dan mengisi tanggal mulai/berakhir.
6. Pelanggan melihat status layanan pada dashboard.

## Integrasi provisioning KiosPanel
Versi ini adalah MVP manajemen penjualan dan langganan. Pembuatan instance bot di server KiosPanel belum otomatis karena endpoint/API, format autentikasi, dan izin akun KiosPanel harus disediakan terlebih dahulu.
Titik integrasi disiapkan di `admin/order-action.php` (fungsi `provision_order`). Jangan memasukkan API key ke kode publik; gunakan environment variable dan validasi API resmi penyedia.

## Keamanan sebelum produksi
- Aktifkan HTTPS.
- Ubah password admin.
- Atur backup database rutin.
- Jangan izinkan file executable di folder uploads.
- Tambahkan rate limit login, email verification, dan CSRF monitoring sesuai kebutuhan.
- Integrasikan payment gateway resmi jika ingin verifikasi otomatis.
