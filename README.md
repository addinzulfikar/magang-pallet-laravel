# Pencatatan Palet

Aplikasi web sederhana untuk mencatat palet yang keluar ke customer dan yang kembali, sehingga selalu terlihat customer mana yang sedang memegang berapa palet.

![Dashboard](docs/dashboard.png)

![Daftar customer](docs/customers.png)

## Fitur

- Dashboard: jumlah customer, total palet keluar, total kembali, dan yang masih di customer
- Kelola customer: tambah, lihat, ubah, hapus
- Catat transaksi palet keluar dan kembali
- Saldo palet per customer beserta riwayat transaksinya

## Teknologi

- PHP 8.4 dan Laravel 13
- PostgreSQL
- Blade dan Pico CSS

## Cara menjalankan

Butuh PHP 8.4, Composer, dan PostgreSQL.

1. Ambil kode dan pasang dependensi:

   ```sh
   git clone https://github.com/addinzulfikar/magang-pallet-laravel.git
   cd magang-pallet-laravel
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

2. Buat database PostgreSQL kosong bernama `magang_pallet`, lalu sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env`.

3. Buat tabel beserta data contoh, lalu jalankan:

   ```sh
   php artisan migrate --seed
   php artisan serve
   ```

4. Buka http://127.0.0.1:8000.

Menjalankan test (memakai SQLite di memori, jadi tidak menyentuh database PostgreSQL):

```sh
php artisan test
```

## Desain database

```
customers                    pallet_transactions
---------                    -------------------
id  <----------------------  customer_id
name                         id
phone                        type              'out' (keluar) / 'in' (kembali)
address                      quantity
                             transaction_date
                             notes
```

Satu customer punya banyak transaksi.

**Saldo dihitung, tidak disimpan.** Saldo adalah total keluar dikurangi total kembali. Kalau saldo disimpan sebagai kolom, satu update yang gagal membuat angkanya salah tanpa bisa ditelusuri. Dengan menyimpan setiap kejadian, saldo selalu bisa dibuktikan dari riwayatnya, seperti mutasi di buku tabungan.

**`transaction_date` berbeda dari `created_at`.** Yang pertama adalah tanggal palet berpindah, yang kedua adalah waktu data diketik.

## Aturan bisnis

| | Aturan | Dijaga di |
|---|---|---|
| A | Customer harus terdaftar | Validasi dan foreign key |
| B | Jenis transaksi hanya keluar atau kembali | Validasi dan check constraint |
| C | Jumlah berupa bilangan bulat, minimal 1 | Validasi |
| D | Tanggal tidak boleh di masa depan | Validasi |
| E | Palet kembali tidak boleh melebihi yang sedang dipegang | Controller |
| F | Transaksi keluar tidak bisa dihapus kalau saldo menjadi minus | Controller |

Customer yang sudah punya transaksi juga tidak bisa dihapus, supaya riwayat paletnya tidak hilang.

## Keterbatasan

- Belum ada login, jadi aplikasi ini belum siap dibuka untuk umum.
- Dua admin yang mencatat pengembalian untuk customer yang sama pada saat bersamaan bisa sama-sama lolos aturan E. Solusinya adalah mengunci baris customer (`lockForUpdate`) di dalam database transaction.
