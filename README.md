# Room Reservation

Aplikasi reservasi ruang rapat berbasis Laravel.

## Ringkasan fitur dan status

-   Daftar ruang rapat beserta jadwalnya: **berhasil**. Pengguna dapat melihat ruang yang tersedia beserta jadwal yang tercatat.
-   Membuat reservasi ruang rapat untuk waktu tertentu (dengan pengecekan konflik): **belum berhasil**. Validasi konflik jadwal belum diterapkan sehingga reservasi masih bisa dibuat pada slot yang bertabrakan.
-   Melihat riwayat reservasi pribadi: **berhasil**. Pengguna dapat melihat daftar reservasinya sendiri.
-   Membatalkan reservasi pribadi (butuh autentikasi): **belum berhasil**.

## Catatan sesuai permintaan

-   Daftar ruang rapat yang tersedia beserta jadwalnya: sudah bisa daftar tetapi waktu belum ditentukan.
-   Membuat reservasi ruang rapat untuk waktu tertentu: belum berhasil.
-   Membatalkan reservasi yang telah dibuat secara pribadi: belum berhasil.

## Akses login

-   Admin: `http://127.0.0.1:8000/admin/login`
-   User: `http://127.0.0.1:8000/user/login`

## Catatan penggunaan AI

-   Gunakan prompt/AI untuk membantu membuat atau memvalidasi ERD/desain database.
-   AI juga dapat dimanfaatkan untuk ide desain frontend, terutama halaman user.

## ERD

![ERD](./erd.jpg)

## Cara menjalankan singkat

-   Salin `.env.example` menjadi `.env`, lalu sesuaikan kredensial database.
-   `composer install` dan `npm install`.
-   `php artisan key:generate`.
-   `php artisan migrate --seed` untuk menyiapkan skema dan data awal.
-   Jalankan pengembangan: `php artisan serve` dan `npm run dev`.
