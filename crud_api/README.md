# CRUD Produk dengan REST API dan AJAX

Aplikasi praktikum Laravel 12 untuk mengelola produk tanpa memuat ulang halaman. Halaman menggunakan Bootstrap, jQuery AJAX, dan SweetAlert2; API menyimpan data melalui Eloquent ke MySQL.

## Konsep AJAX

AJAX (*Asynchronous JavaScript and XML*) memungkinkan browser bertukar data dengan server secara asynchronous. Pada aplikasi ini jQuery AJAX mengirim HTTP request ke endpoint RESTful Laravel, Laravel memvalidasi dan memproses data ke database, lalu mengirim JSON. JavaScript memperbarui tabel atau menampilkan notifikasi tanpa reload halaman.

## Menjalankan aplikasi

Jalankan perintah dari folder `crud_api`:

1. Salin `.env.example` menjadi `.env`, lalu isi konfigurasi database MySQL:

   ```dotenv
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=crud_produk
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Buat database `crud_produk` di MySQL sebelum menjalankan migrasi.
2. Jalankan:

   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```
3. Buka `http://127.0.0.1:8000`. Tabel dimuat melalui `GET /api/produk`; tambah, edit, dan hapus dilakukan ke API tanpa reload.

## Endpoint API

| Method | Endpoint | Fungsi |
| --- | --- | --- |
| GET | `/api/produk` | Mengambil seluruh produk |
| GET | `/api/produk/{id}` | Mengambil detail produk |
| POST | `/api/produk` | Membuat produk |
| PUT | `/api/produk/{id}` | Mengubah produk |
| DELETE | `/api/produk/{id}` | Menghapus produk |

Data `POST` dan `PUT` menggunakan JSON/form fields `nama_produk` (string, wajib), `harga` (integer >= 0, wajib), `stok` (integer >= 0, wajib), dan `kategori` (string, wajib). Validasi gagal menghasilkan HTTP 422 beserta detail error JSON.

## Pengujian

Tes otomatis meliputi alur create/read/update/delete, validasi input, dan halaman CRUD:

```bash
php artisan test --filter=ProdukApiTest
```

Uji manual melalui browser dengan menambahkan, mengedit, dan menghapus data pada halaman utama; pastikan tabel dan SweetAlert2 berubah tanpa reload. Endpoint juga dapat diuji dengan Postman menggunakan URL `http://127.0.0.1:8000/api/produk`, header `Accept: application/json`, dan body JSON seperti:

```json
{
  "nama_produk": "Buku Tulis",
  "harga": 12000,
  "stok": 10,
  "kategori": "Alat Tulis"
}
```

Untuk laporan praktikum, ambil screenshot halaman saat data ditampilkan, formulir tambah/edit, notifikasi, serta request dan response tiap method di Postman. Screenshot tersebut dapat disertakan bersama penjelasan dan tautan repository pada laporan PDF.
