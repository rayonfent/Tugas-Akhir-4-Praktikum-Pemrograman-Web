# Tugas-Akhir-4-Praktikum-Pemrograman-Web

## Sistem Manajemen Kontak
### Login Information
Username : admin

Password : admin

## Deskripsi Singkat
Project ini merupakan implementasi dari Percobaan Modul Praktikum Pemrograman Web (PHP). Sistem ini menggabungkan konsep:
- Form input (GET dan POST)
- Validasi data
- Manipulasi array dan string
- File handling
- Session management (sesuai Percobaan 4.6)
- Login dan proteksi halaman
- CRUD sederhana (Create, Read, Update, Delete)

Seluruh data kontak disimpan dalam file teks (.txt) pada folder uploads sehingga data tetap tersimpan walaupun halaman ditutup.

## Cara Kerja Sistem
1. Login Sistem (index.php)
File ini berfungsi untuk :
- Menampilkan form login
- Memvalidasi username dan password
- Membuat session setelah login berhasil
- Mengarahkan user ke dashboard
- Jika login berhasil, informasi berikut disimpan dalam session:
  - logged_in
  - username = "Paduka Raja Atmin"
  - login_time = format tanggal WIB (hari/bulan/tahun jam:menit:detik (WIB))
- File index.php juga menampilkan informasi login agar mudah digunakan.

#

2. Dashboard (dashboard.php)

Dashboard memiliki empat fungsi utama : tambah kontak, tampilkan kontak, edit kontak, dan hapus kontak.

A. Tambah Kontak
- Form tambah kontak memiliki validasi :
  - Nama hanya boleh huruf A-Z dan spasi
  - Email harus format email yang valid
  - Nomor telepon harus 11–13 digit angka
  - Alamat hanya boleh Bulan, Pahoman, atau Enggal (radio)
- Jika data valid, kontak disimpan dalam file .txt pada folder uploads dengan format :
  - nama|email|telepon|alamat
- Nama file mengikuti format :
  - contact_timestamp_random.txt
      - Contoh : contact_1731732368_8394.txt

#
B. Menampilkan Daftar Kontak
- Semua file dalam folder uploads yang berawalan contact_ akan dibaca menggunakan fungsi glob().
- Setiap file dibaca menggunakan file_get_contents(), dipisahkan dengan explode(), dan ditampilkan dalam tabel HTML dengan border satu garis (border-collapse).

#
C. Edit Kontak
- Saat user memilih edit, file kontak dibaca dan nilainya dimasukkan kembali ke form.
- Data yang telah diperbarui kemudian menimpa file yang sama.

#
D. Hapus Kontak
- Kontak dapat dihapus dengan menghapus file dari folder uploads menggunakan fungsi unlink().

#
3. Session Management (di bawah daftar kontak)

Bagian ini menampilkan informasi session :
- Username yang sedang login
- Waktu login dalam format hari/bulan/tahun jam:menit:detik WIB
- Session ID aktif

#
4. Logout (logout.php)
   
Logout dilakukan dengan :
- session_destroy();
  - Kemudian user diarahkan kembali ke halaman login.

#
#### Jalankan Laragon
#### Pindahkan seluruh file project pada direktori berikut : laragon/www/kontak/
#### Jalankan Apache
#### Akses melalui browser : http://localhost/kontak/
