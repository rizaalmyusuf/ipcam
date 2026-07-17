# IPCam TCU

IPCam TCU adalah aplikasi web berbasis PHP yang dipakai untuk mendata dan mengelola daftar IP camera. Aplikasi ini menyimpan data kamera ke database SQLite dan menyediakan fitur login, lihat daftar, filter berdasarkan tipe lokasi, tambah data, ubah data, dan hapus data.

## Ringkasan Alur Aplikasi

Alur utama aplikasi berjalan seperti ini:

1. Pengguna membuka `index.php`.
2. Jika belum login, sistem menampilkan halaman sambutan atau halaman login.
3. Setelah login berhasil, pengguna diarahkan ke halaman daftar data IP camera.
4. Dari halaman daftar, pengguna bisa menambah data baru, mengubah data, menghapus data, atau memfilter daftar berdasarkan tipe lokasi.
5. Pengguna dapat logout kapan saja untuk mengakhiri sesi.

## System Requirement

Sebelum menjalankan aplikasi, pastikan lingkungan berikut tersedia:

1. PHP 7.x atau lebih baru dengan ekstensi `SQLite3` aktif.
2. Web server seperti Apache, Nginx, XAMPP, WAMP, atau Laragon.
3. Browser modern seperti Chrome, Edge, atau Firefox.
4. Hak tulis pada folder proyek, terutama pada database SQLite di `assets/db/ipcam.db`.

Catatan: kode aplikasi ini memakai SQLite3 secara langsung melalui file database `assets/db/ipcam.db`, bukan MySQL.

## Struktur Penting Proyek

- `index.php`: router utama yang menentukan halaman mana yang ditampilkan.
- `assets/page/`: kumpulan tampilan halaman seperti login, home, input, edit, about, dan welcome.
- `assets/function/`: logika proses seperti koneksi database, login, logout, tambah, edit, dan hapus.
- `assets/db/ipcam.db`: database SQLite yang dipakai saat aplikasi berjalan.
- `assets/db/ipcam.sql`: dump skema dan data contoh sebagai referensi.

## Instalasi

### 1. Salin proyek ke web root

Letakkan folder proyek ini ke direktori web server, misalnya:

- XAMPP: `htdocs/ipcam`
- Laragon: `www/ipcam`
- Apache manual: folder document root yang digunakan server Anda

### 2. Pastikan SQLite3 aktif

Aktifkan ekstensi SQLite3 pada konfigurasi PHP jika belum aktif. Pada XAMPP atau PHP bawaan, biasanya ini bisa dicek dari `php.ini`.

### 3. Pastikan database tersedia

Pastikan file `assets/db/ipcam.db` ada dan dapat diakses oleh PHP. Jika Anda ingin memakai database kosong atau membangun ulang data, siapkan struktur tabel yang sesuai dengan tabel `akun`, `tipcam`, dan `ttypelocation`.

### 4. Jalankan aplikasi

Buka alamat proyek di browser, misalnya:

`http://localhost/ipcam/`

Jika semua konfigurasi benar, halaman awal aplikasi akan tampil.

## Login Awal

Akun default yang tersedia pada data contoh adalah:

- Username: `admin`
- Password: `admin`

Setelah login berhasil, sesi pengguna akan tersimpan dan Anda akan diarahkan ke halaman utama.

## Cara Menggunakan Aplikasi

### Halaman Awal

Saat pengguna belum login, aplikasi menampilkan halaman sambutan atau halaman login. Dari sini pengguna dapat melihat informasi umum aplikasi atau langsung login.

### Melihat Daftar IP Camera

Setelah login, halaman utama menampilkan daftar IP camera yang tersimpan di database. Kolom yang ditampilkan meliputi:

- IP address
- User dan password camera
- Tipe lokasi
- Lokasi
- Merk
- Type / model
- Serial number
- Keterangan
- Status

### Memfilter Data

Daftar dapat difilter berdasarkan tipe lokasi:

- `Office`
- `Outdoor`
- `Kelas`
- `All`

Filter ini memudahkan pencarian data sesuai kategori lokasi kamera.

### Menambah Data Baru

1. Login ke aplikasi.
2. Buka menu `Add` atau tombol tambah di halaman utama.
3. Isi field yang diperlukan, minimal:
   - Type Location
   - IP Address
   - User
   - Password
   - Location
4. Lengkapi field lain jika perlu.
5. Kirim form untuk menyimpan data.

Jika IP address sudah terdaftar, aplikasi akan menolak data duplikat.

### Mengubah Data

1. Dari halaman daftar, klik tombol edit pada baris data yang ingin diubah.
2. Sistem akan membuka form edit dengan data yang sudah terisi.
3. Ubah field yang diperlukan.
4. Simpan perubahan.

### Menghapus Data

1. Dari halaman daftar, klik tombol hapus pada baris data yang ingin dihapus.
2. Sistem akan menampilkan konfirmasi.
3. Jika dikonfirmasi, data akan dihapus dari database.

### Logout

Gunakan tombol `Logout` untuk mengakhiri sesi login. Setelah logout, pengguna harus login kembali untuk mengakses halaman utama.

## Alur Teknis Singkat

1. `index.php` memeriksa status sesi dan parameter halaman.
2. Jika belum login, pengguna diarahkan ke halaman welcome atau login.
3. Setelah login berhasil, session menyimpan `username`, `password`, dan `full_name`.
4. Halaman `home` membaca data dari tabel `tipcam`.
5. Proses tambah, edit, dan hapus dijalankan melalui file pada `assets/function/`.

## Catatan Tambahan

- Aplikasi ini menggunakan session PHP untuk mengamankan akses halaman utama.
- Password akun login di database disimpan dalam bentuk hash MD5 sesuai implementasi lama proyek ini.
- Form input dan edit memiliki validasi dasar untuk field wajib, tetapi belum memakai validasi keamanan modern seperti prepared statement.

## Dukungan Pengembangan

Jika Anda ingin mengembangkan proyek ini lebih lanjut, langkah yang paling aman adalah menambahkan validasi input yang lebih kuat dan mengganti query raw SQL dengan prepared statement SQLite3.
