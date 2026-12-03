 N                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      # Aplikasi Voting Kakang Senduk Ponorogo 2026

Aplikasi PHP Native + MySQL berdasarkan jobsheet **Aplikasi Voting Pemilihan Kakang Senduk Ponorogo**. Tampilan menggunakan Bootstrap 5 dan CSS lokal. Tersedia registrasi/login, profil 20 finalis, pencarian/filter, voting per kategori, klasemen, panel administrator, pengelolaan periode, transaksi, dan integrasi Duitku.

> Catatan penting: Grand Final Kakang Senduk Ponorogo 2026 telah berlangsung pada 7 November 2026. Periode bawaan disimpan sebagai **Nonaktif**. Aplikasi ini adalah proyek pembelajaran, bukan situs resmi penyelenggara. Aktifkan periode hanya untuk pengujian yang sah.

## 1. Persyaratan
- XAMPP (Apache, MySQL, PHP 8.1+)
- Ekstensi PHP `pdo_mysql`, `curl`, `fileinfo`
- Koneksi internet untuk memuat foto finalis dan pustaka Bootstrap dari CDN

## 2. Instalasi di XAMPP
1. Ekstrak folder `voting-kakang-senduk` ke `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, pilih `database/schema.sql`, lalu jalankan.
5. Buka `config/koneksi.php`. Pastikan nama basis data, pengguna, dan kata sandi sesuai XAMPP.
6. Untuk server publik, isi `APP_URL` pada `config/app.php` dengan alamat dasar HTTPS situs Anda. Biarkan kosong saat memakai XAMPP lokal.
7. Buka `http://localhost/voting-kakang-senduk/`.

## 3. Akun administrator awal
- Surel: `admin@kakangsenduk.local`
- Kata sandi: `AdminKS2026!`

Segera ubah kata sandi administrator melalui menu **Ganti Kata Sandi** setelah masuk. Untuk penggunaan nyata, ganti akun bawaan dengan akun administrator khusus yang memakai kata sandi kuat.

## 4. Mengaktifkan Duitku
1. Daftar/masuk ke portal merchant Duitku dan buat proyek **Sandbox**.
2. Salin `config/duitku.local.example.php` menjadi `config/duitku.local.php`.
3. Isi `merchant_code` dan `api_key` dari proyek Sandbox. Jangan pernah memasukkan API Key ke JavaScript atau membagikannya.
4. Periksa kode metode pembayaran pada `payment_methods`. Hapus metode yang belum diaktifkan untuk proyek merchant Anda. Nilai bawaan `SP` adalah QRIS ShopeePay; metode yang tersedia tergantung aktivasi akun merchant.
5. Untuk integrasi lokal, halaman pengalihan Duitku dapat diuji, tetapi **callback server Duitku tidak dapat menjangkau `localhost`**. Gunakan domain publik HTTPS atau layanan terowongan HTTPS untuk menguji callback.
6. Daftarkan URL callback publik: `https://alamat-domain-anda/proses/callback-duitku.php` pada pengaturan proyek Duitku bila diperlukan.
7. Setelah semua uji Sandbox berhasil, ganti `mode` menjadi `production` dan gunakan kredensial Production. Jangan gunakan API Key Sandbox pada Production.

Integrasi memakai endpoint Duitku V2:
- Sandbox: `https://sandbox.duitku.com/webapi/api/merchant/v2/inquiry`
- Production: `https://passport.duitku.com/webapi/api/merchant/v2/inquiry`

Permintaan dibuat dari sisi server. Callback memverifikasi HMAC-SHA256, kode merchant, nomor transaksi, dan nominal. `returnUrl` hanya menampilkan status dari basis data; parameter hasil pada URL pengalihan tidak dipakai untuk menandai pembayaran sebagai berhasil.

Dokumentasi: https://docs.duitku.com/api/id/

## 5. Alur voting
- Pemilih wajib masuk.
- Setiap akun hanya boleh memiliki satu suara kategori **Kakang** dan satu suara kategori **Senduk**.
- Biaya contoh per suara mengikuti gambar contoh jobsheet, yaitu **Rp3.500**. Ubah pada `config/duitku.local.php` apabila skema tugas Anda berbeda.
- Transaksi dibuat berstatus `Menunggu`.
- Suara baru masuk ke tabel `voting` setelah callback Duitku terverifikasi dengan hasil `00`.
- Kunci unik `uq_user_kategori` di tabel `voting` mencegah suara ganda pada tingkat basis data.

## 6. Mengelola data
Masuk sebagai administrator, lalu gunakan menu Data Finalis untuk menambah/mengubah data dan foto. Tekan **Simpan Foto ke Lokal** agar 20 foto awal diunduh ke folder `uploads/` melalui cURL XAMPP (diperlukan koneksi internet dan izin penggunaan foto). Akun Pemilih digunakan untuk mengaktifkan/nonaktifkan pemilih, Periode Voting untuk mengatur jadwal, Hasil Voting untuk klasemen dan unduhan CSV, serta Pembayaran Duitku untuk memantau transaksi.

## 7. Batasan yang perlu diketahui
- Foto finalis dimuat dari URL publik sumber. Jika sumber mengubah alamat atau membatasi hotlink, foto mungkin tidak tampil; unggah salinan foto yang penggunaannya telah mendapat izin melalui panel admin.
- Profil visi, misi, prestasi, tanggal lahir, dan beberapa asal instansi belum tersedia pada sumber yang dirujuk. Kolom dibiarkan kosong agar tidak membuat informasi yang tidak terverifikasi.
- Sistem pembayaran tidak dapat dinyatakan aktif sebelum merchant code/API Key valid, metode pembayaran disetujui, dan callback publik diuji.


**Perbaikan error kolom status:** jalankan `database/perbaikan-kolom-status.sql`, lalu impor ulang `database/schema.sql`. Tidak perlu menghapus database.


## Pembaruan data finalis 2026 (wajib untuk database versi lama)

Jika nama finalis masih salah, jumlah belum 20, atau foto belum tampil, buka phpMyAdmin, pilih `db_voting_kakang_senduk`, klik tab **Import**, lalu jalankan `database/perbaiki-data-finalis-2026.sql`. Berkas ini memperbarui nama/foto berdasarkan nomor peserta sehingga tidak dilewati oleh `INSERT IGNORE`. Data lama yang memiliki riwayat suara/transaksi tidak dihapus.

Daftar resmi yang dimuat: 10 Kakang dan 10 Senduk. Nama yang ditampilkan mengikuti teks pada poster potret resmi (contoh: Alzam, Rizal, Efeel; Callysta, Mozza, Kayla). Jangan menambah nama panjang tanpa sumber resmi. Rujukan ada di `SUMBER_FOTO.txt`.

**Menyimpan foto secara lokal:** login sebagai administrator, buka **Kelola Finalis**, lalu tekan **Simpan 20 Potret Resmi**. Server XAMPP harus memiliki koneksi internet, ekstensi `curl` aktif di `php.ini`, dan folder `uploads` dapat ditulis. Setelah berhasil, semua halaman menggunakan berkas foto lokal. Jika unduhan gagal, foto tetap mencoba ditampilkan dari sumber Votepoly.
