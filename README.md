# Aplikasi Simpan Pinjam

Aplikasi Laravel untuk mengelola akun koperasi, data anggota, transaksi simpanan dan pinjaman, serta laporan PDF.

## Fitur

- Registrasi, login, dan logout.
- CRUD anggota: nomor anggota, nama, alamat, dan telepon. Setiap anggota terkait dengan akun pengguna yang membuatnya.
- CRUD transaksi simpanan dan pinjaman, termasuk status pelunasan pinjaman.
- Dashboard ringkasan dan daftar transaksi.
- Unduh laporan PDF anggota, simpanan, dan pinjaman.
- Data anggota dan transaksi dibatasi pada akun yang sedang login.

## Menjalankan aplikasi

1. Pasang dependensi PHP dengan `composer install`.
2. Salin `.env.example` menjadi `.env`, lalu atur koneksi database.
3. Jalankan `php artisan key:generate`.
4. Jalankan migrasi dengan `php artisan migrate`.
5. Jalankan server dengan `php artisan serve`, lalu buka alamat yang ditampilkan.
6. Buat akun melalui halaman `/register`.

Jalankan pengujian dengan `php artisan test`.
