# Nada Academy

Nada Academy adalah sistem informasi kursus musik tatap muka. Pengunjung
dapat melihat katalog, membuka detail kursus, dan mengirim pendaftaran.
Admin dapat menambah, mengedit, dan menghapus kursus yang belum memiliki
pendaftaran, serta mengubah status pendaftaran peserta.

Proyek ini menggunakan Laravel 13.44.1, PHP 8.3.37, Blade, dan MariaDB dari XAMPP.
Pengembangan dilakukan di Windows dengan XAMPP.

## Prasyarat

- PHP CLI 8.3 dan Composer. Periksa dengan `php -v` dan `composer --version`.
- MariaDB XAMPP dan ekstensi PHP `pdo_mysql` untuk menjalankan aplikasi.
- Ekstensi PHP `pdo_sqlite` untuk tes otomatis.
- Blade memuat pengaturan tampilan dari `public/css/gaya.css`, sehingga halaman proyek dapat dijalankan langsung dengan Artisan.

## Menjalankan proyek

Untuk pemasangan baru, jalankan MariaDB dari XAMPP Control Panel dan buat
database kosong bernama `nada_academy`. Di PowerShell, buka folder proyek
dan jalankan:

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
```

Langkah menyalin `.env` dan membuat app key hanya diperlukan untuk
pemasangan baru. Jika `.env` sudah ada, gunakan konfigurasi yang tersedia.

Sesuaikan koneksi database di `.env` dengan konfigurasi MariaDB lokal:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nada_academy
DB_USERNAME=root
DB_PASSWORD=
```

Pada database baru, jalankan:

```powershell
php artisan migrate
php artisan db:seed
php artisan admin:create
php artisan serve
```

Buka `http://127.0.0.1:8000` untuk halaman publik dan
`http://127.0.0.1:8000/admin/login` untuk login admin. Gunakan alamat yang
ditampilkan terminal jika server memakai port lain.

Saat `admin:create` meminta kata sandi, ketik minimal 12 karakter lalu tekan
Enter. Karakter disembunyikan saat diketik. Akun berhasil dibuat ketika
terminal menampilkan konfirmasi. Simpan konfigurasi `.env` dan kredensial
admin di lingkungan lokal.

Untuk proyek yang sudah disiapkan, jalankan MariaDB dan `php artisan serve`.
Jika Laravel masih membaca konfigurasi database lama setelah `.env` diubah,
jalankan `php artisan config:clear`. Gunakan `php artisan migrate:status`
untuk memeriksa status migrasi.

## Halaman utama

| Alamat | Fungsi |
|---|---|
| `/` | Beranda dan pilihan kursus. |
| `/courses` | Katalog kursus. |
| `/courses/{course}` | Detail kursus dan form pendaftaran. |
| `/admin/login` | Login admin. |
| `/admin/dashboard` | Daftar peserta dan perubahan status pendaftaran. |
| `/admin/courses` | Daftar kursus serta akses tambah, edit, dan hapus. |

## Struktur proyek

| Lokasi | Tanggung jawab |
|---|---|
| `routes/web.php` | Menghubungkan alamat halaman dengan pengendali dan memeriksa izin akses admin. Nama file ini dipertahankan karena dikenali Laravel. |
| `app/Http/Controllers` | Menangani alur halaman publik dan pendaftaran. File pengendali proyek menggunakan nama Indonesia. |
| `app/Http/Controllers/Pengelola` | Menangani login, pengelolaan kursus, dan status pendaftaran admin. |
| `app/Models` | Mengakses data kursus, peserta, foto kegiatan, dan pendaftaran melalui Eloquent. |
| `resources/views` | Menyusun halaman dengan Blade. Berkas tampilan proyek memakai nama Indonesia. |
| `public/css/gaya.css` | Mengatur tampilan halaman. |
| `public/js/pemutar-musik.js` | Mengatur tombol musik dan perpindahan halaman. |
| `public/images/kursus` | Menyimpan gambar bawaan tiap alat musik. |
| `public/images/unggahan-kursus` | Menyimpan gambar kursus dan foto kegiatan yang diunggah admin. |
| `public/videos/video-latar-beranda.mp4` | Video latar untuk halaman beranda. |
| `routes/console.php` | Menyediakan perintah `admin:create`. |
| `lang/id/validation.php` | Menyediakan pesan validasi bahasa Indonesia untuk formulir Nada Academy. |
| `database/migrations` | Mendefinisikan struktur tabel dan relasi. |
| `tests/Feature/AlurPendaftaranTest.php` | Menguji alur pendaftaran, otorisasi admin, dan penghapusan kursus. |
| `PETA-PROYEK.md` | Peta file, fungsi program, alur aplikasi, dan alamat demo presentasi. |

Tabel `registrations` menghubungkan `participants` dan `courses` melalui
`participant_id` dan `course_id`. Satu kursus dan satu peserta
masing-masing dapat terhubung ke beberapa pendaftaran. Pendaftaran baru
berstatus `pending` (Menunggu). Admin dapat mengubahnya menjadi `accepted`
(Diterima) atau `rejected` (Ditolak).

Akun disimpan di tabel `users`. Kolom `is_admin` menentukan izin masuk ke
halaman pengelolaan. Penghapusan kursus yang memiliki pendaftaran ditolak
untuk menjaga riwayat peserta.

## Pengujian

```powershell
php artisan test --filter=AlurPendaftaranTest
```

Catatan hasil pada 29 November 2026: **7 tes lulus, 45 assertion** dengan SQLite
di memori. Catatan ini dibuat sebelum penamaan ulang file dan penambahan
skenario unggah foto; jalankan ulang perintah di atas dan gunakan hasil terbaru
sebagai bukti asesmen.

| Skenario | Hasil aktual |
|---|---|
| Pendaftaran valid | Pendaftaran tersimpan untuk kursus yang dipilih dengan status `pending`. |
| Nama peserta kosong | Server menolak input. Data peserta dan pendaftaran tidak tersimpan. |
| Pengunjung membuka dashboard | Pengunjung diarahkan ke halaman login. |
| Admin mengubah status | Status `accepted` tersimpan. |
| Akun biasa mengubah status | Permintaan ditolak dengan HTTP 403. Status tetap `pending`. |
| Admin menghapus kursus yang memiliki pendaftaran | Permintaan ditolak. Kursus dan pendaftarannya tetap ada. |
| Admin menghapus kursus tanpa pendaftaran | Kursus terhapus. |

## Alur demonstrasi ujikom

1. Buka katalog, pilih satu kursus, dan kirim pendaftaran memakai data uji.
   Tunjukkan pesan sukses pada halaman detail.
2. Masuk sebagai admin, temukan pendaftaran tersebut, lalu ubah statusnya
   dari **Menunggu** menjadi **Diterima**. Muat ulang untuk memeriksa hasilnya.
3. Buka `routes/web.php`, `app/Http/Controllers/PengendaliPendaftaran.php`,
   dan `resources/views/kursus/detail-kursus.blade.php`. Jelaskan bagaimana form
   mengirim data, server memvalidasi input, dan transaksi menyimpan peserta
   serta pendaftarannya.
4. Tunjukkan hasil tes nama kosong dan tes penolakan hapus kursus yang
   memiliki pendaftaran. Jelaskan perubahan data yang diperiksa tiap tes.
5. Uji form pada layar sempit dan dengan tombol Tab. Periksa keterbacaan,
   urutan fokus, dan pesan form. Catat hasil aktual pengujian manual.

## Bukti kompetensi

| Kode unit | Bukti di Nada Academy |
|---|---|
| J.620100.005.02 | Form di `resources/views/kursus/detail-kursus.blade.php`, katalog kursus, pesan validasi, dan pesan sukses. |
| J.620100.010.01 | Perintah Artisan, hasil PHPUnit, dan demonstrasi alur dari form hingga data tersimpan. |
| J.620100.015.01 | Struktur route, pengendali, model, Blade, dan petunjuk menjalankan proyek di README. |
| J.620100.016.01 | Validasi server dan transaksi penyimpanan pada `app/Http/Controllers/PengendaliPendaftaran.php`. |
| J.620100.017.02 | Perulangan `@forelse` pada katalog dan percabangan sebelum menghapus kursus di controller admin. |
| J.620100.019.02 | Penggunaan Blade, Validator, Eloquent, sesi, dan pengalihan halaman. Versi paket tercatat di `composer.lock`. |

## Nama berkas

Berkas khusus Nada Academy menggunakan nama yang mudah dipahami, misalnya
`PengendaliKursus.php`, `Kursus.php`, `detail-kursus.blade.php`, dan `gaya.css`.
Folder tampilan juga memakai nama `kursus`, `pengelola`, dan `kerangka`.

Beberapa nama bawaan Laravel sengaja dipertahankan agar aplikasi dan alat bantu
mengenalinya. Contohnya `routes/web.php`, `bootstrap/app.php`, `config/*.php`,
`artisan`, `composer.json`, `package.json`, dan `README.md`. Nama migration yang
sudah dijalankan juga dipertahankan karena Laravel mencatat nama migration di
database. Alamat URL dan nama tabel tetap mengikuti struktur aplikasi yang ada.

Untuk panduan demo dan pemetaan bukti ke kode unit, buka
[`PANDUAN-DEMO-ASSESMEN.md`](PANDUAN-DEMO-ASSESMEN.md). Untuk peta folder dan
fungsi setiap file, buka [`PETA-PROYEK.md`](PETA-PROYEK.md).
