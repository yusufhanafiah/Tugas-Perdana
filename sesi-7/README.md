# Evo Market — Tugas Sesi 7
**Nama: Yusuf Hanafiah**

## Instalasi di laptop Windows dengan XAMPP
1. Ekstrak ZIP. Pindahkan folder **sesi-7** ke `C:\xampp\htdocs\`. Pastikan tidak terbentuk folder ganda seperti `sesi-7\sesi-7\index.php`.
2. Buka XAMPP Control Panel dan Start Apache serta MySQL sampai hijau.
3. Buka http://localhost/phpmyadmin/ melalui Chrome.
4. Pada halaman utama phpMyAdmin pilih Import, Choose File, lalu pilih `C:\xampp\htdocs\sesi-7\evo_market_sesi7.sql`. Klik Import/Go.
5. Buka http://localhost/sesi-7/ di Chrome.
6. Database baru bernama `evo_market_sesi7_final` agar data tugas Sesi 6 atau versi awal tidak tertimpa.
7. Jika MySQL memakai password/port berbeda, ubah pengaturan di koneksi.php. Jika Apache memakai port 8080, gunakan http://localhost:8080/sesi-7/.

## Demonstrasi kepada dosen
1. Klik Simpan produk saat keenam kolom kosong. Semua kolom harus berwarna merah dan muncul pesan masing-masing.
2. Uji harga -100 dan stok 1,5 (atau nilai negatif): harus ditolak.
3. Isi contoh produk Es Krim Mix Vanilla; harga 10000; deskripsi es krim vanilla dan matcha; kategori Es Krim; gambar JPG/PNG/WebP maksimal 2 MB; stok 20 (contoh).
4. Klik Simpan produk. Jika data benar, notifikasi hijau muncul, produk tercatat di tabel, dan total produk bertambah dari 3 menjadi 4.
5. Refresh halaman untuk memastikan tidak ada duplikasi. Buka database evo_market_sesi7_final, tabel produk di phpMyAdmin, lalu Browse untuk memastikan data tersimpan.

Apabila form ditolak PHP, teks yang sudah diisi dipertahankan. Karena browser tidak boleh mengisi kembali file input secara otomatis, pilih ulang gambar sebelum mengirim.

## Ketentuan dosen
- Dasar PHP: variabel, operator, if-else, fungsi, dan pemrosesan POST.
- Form Input: nama, harga, deskripsi, kategori, gambar, stok.
- Validasi: pesan merah per kolom, validasi harga dan stok nonnegatif, tipe/ukuran gambar diperiksa di server sebelum INSERT ke database.
- Data valid disimpan dengan mysqli prepared statement. Gambar disimpan sebagai MEDIUMBLOB di MySQL dan ditampilkan melalui gambar.php.
- CSS lokal responsif, logo Evo Market, notifikasi sukses, daftar produk, dan total produk.
- Validasi dilakukan oleh PHP; tidak bergantung pada JavaScript atau koneksi internet.

## Struktur file
- index.php: tampilan form, pesan per kolom, dan daftar produk.
- proses_tambah.php: memproses POST, validasi dan INSERT.
- validasi.php: fungsi pemeriksaan data dan berkas gambar.
- koneksi.php: koneksi ke MySQL.
- gambar.php: menampilkan gambar dari database dengan tipe konten yang tepat.
- evo_market_sesi7.sql: database final dan contoh data.
- assets/: CSS dan logo asli Evo Market.

Persyaratan: PHP 7.4+ (ekstensi mysqli, mbstring, fileinfo), MySQL/MariaDB, Apache. Konfigurasi php.ini standar XAMPP umumnya mendukung file 2 MB; pastikan upload_max_filesize setidaknya 2M, post_max_size lebih dari 2M, dan max_allowed_packet MySQL lebih dari 2 MB.

## GitHub
Setelah demonstrasi berhasil, simpan source code folder sesi-7 di repository GitHub. GitHub Pages tidak dapat menjalankan PHP dan MySQL; untuk demo lokal gunakan localhost, atau gunakan hosting PHP/MySQL untuk tautan aktif publik.
