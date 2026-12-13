DAUNKU
Atur Uangmu, Kelola Masa Depanmu.

1. Deskripsi Aplikasi
DAUNKU merupakan aplikasi web pencatatan keuangan pribadi yang dikembangkan untuk membantu mahasiswa mengelola pemasukan dan pengeluaran secara lebih teratur.
Aplikasi ini memungkinkan pengguna mencatat transaksi berdasarkan tanggal, kategori, keterangan, dan nominal. Pengguna juga dapat melihat ringkasan keuangan serta memantau riwayat transaksi.

2. Tujuan Aplikasi
- Membantu mahasiswa mencatat pemasukan dan pengeluaran.
- Memudahkan pengguna memantau kondisi keuangan.
- Membantu mengelola transaksi berdasarkan kategori.
- Menerapkan pemrograman web menggunakan CodeIgniter 3 dan database MySQL.

3. Teknologi yang Digunakan
- PHP
- CodeIgniter 3
- MySQL
- Bootstrap 5
- HTML dan CSS
- XAMPP sebagai server lokal

4. Fitur Aplikasi
   1. Registrasi: Membuat akun pengguna baru.
   2. Login dan Logout: Masuk dan keluar dari aplikasi.
   3. Dashboard: Menampilkan ringkasan pemasukan, pengeluaran, saldo, dan jumlah transaksi.
   4. Pencatatan Pemasukan: Menambahkan transaksi pemasukan.
   5. Pencatatan Pengeluaran: Menambahkan transaksi pengeluaran.
   6. Kelola Kategori: Melihat, mencari, mengubah, dan menghapus kategori.
   7. Riwayat Transaksi: Menampilkan data transaksi yang tersimpan.
   8. Edit Transaksi: Mengubah data transaksi.
   9. Hapus Transaksi: Menghapus transaksi dengan konfirmasi.
   10. Pencarian dan Filter: Mencari transaksi serta menyaring data berdasarkan periode waktu.

5. Struktur Folder
Aplikasi menggunakan struktur folder CodeIgniter 3 dengan susunan utama:
- "application/" : Berisi konfigurasi, controller, model, dan view aplikasi.
- "assets/" : Berisi file pendukung tampilan seperti CSS, JavaScript, dan aset lainnya.
- "system/" : Berisi sistem inti CodeIgniter 3.
- "database/" : Berisi file ekspor database DAUNKU.
- "index.php" : File utama untuk menjalankan aplikasi.

6. Penerapan MVC
DAUNKU menerapkan pola arsitektur Model–View–Controller (MVC):
- Model: Mengelola proses pengambilan, penambahan, perubahan, dan penghapusan data pada database.
- View: Menampilkan halaman aplikasi, formulir, dashboard, dan riwayat transaksi kepada pengguna.
- Controller: Mengatur alur aplikasi, menerima permintaan pengguna, memanggil Model, dan menentukan View yang ditampilkan.

7. Persiapan Instalasi
Pastikan perangkat sudah memiliki:
- XAMPP
- Browser
- Source code DAUNKU

8. Langkah Instalasi
1. Salin folder proyek DAUNKU ke dalam folder "htdocs" pada direktori XAMPP.
2. Buka XAMPP Control Panel.
3. Jalankan Apache dan MySQL.
4. Buka phpMyAdmin melalui "http://localhost/phpmyadmin".
5. Buat database baru dengan nama "daunku".
6. Pilih database "daunku", kemudian import file "database/daunku.sql".
7. Buka folder "application/config/".
8. Salin file "database.php.example" dan ubah nama salinannya menjadi "database.php".

9. Konfigurasi Database
Buka file "application/config/database.php", kemudian sesuaikan pengaturannya:

- Hostname: "localhost"
- Username: "root"
- Password: kosong (default XAMPP)
- Database: "daunku"
- Driver: "mysqli"

Jika username atau password MySQL berbeda, sesuaikan dengan konfigurasi pada perangkat masing-masing.

10. Cara Menjalankan Aplikasi
1. Pastikan Apache dan MySQL dalam keadaan aktif.
2. Buka browser.
3. Masukkan alamat berikut:
   
   "http://localhost/daunku"
4. Lakukan registrasi akun baru.
5. Login menggunakan akun yang telah dibuat.
6. Aplikasi DAUNKU siap digunakan.

11. Database
Database aplikasi bernama "daunku" dan menggunakan MySQL. File ekspor database tersedia pada folder "database/" dengan nama "daunku.sql".

12. Identitas Proyek
- Nama Aplikasi: DAUNKU
- Tema: Aplikasi Pencatatan Pengeluaran Mahasiswa