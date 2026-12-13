# AGROHUB

AGROHUB adalah aplikasi web informasi dan pemasaran hasil pertanian yang dirancang untuk membantu petani, anggota koperasi, dan pengurus dalam mengelola kegiatan pertanian dalam satu platform.

Website ini dibangun sebagai prototipe/demo menggunakan CodeIgniter 4, PHP, HTML, CSS, dan JavaScript. Data aplikasi disimpan di browser melalui `localStorage`; belum terhubung ke database server.

## Fungsi Website

### Halaman utama
- Menampilkan profil singkat AGROHUB dan tujuan layanan.
- Menampilkan informasi fitur utama untuk petani dan koperasi.
- Mengarahkan pengguna ke halaman masuk atau pendaftaran petani.

### Autentikasi
- Pendaftaran akun petani dengan nama, wilayah, NIK, nomor KK, telepon, email, dan kata sandi.
- Masuk sebagai petani atau admin.
- Menyimpan akun yang dibuat pada browser saat ini.
- Menampilkan menu dan aksi sesuai peran pengguna.

### Ringkasan koperasi
- Menampilkan statistik anggota, hasil panen, penjualan, dan pesanan distribusi.
- Menampilkan grafik penjualan dan aktivitas koperasi terbaru.

### Data anggota
- Menampilkan daftar anggota, ID anggota, wilayah, komoditas utama, dan status.
- Menambahkan data anggota baru melalui formulir modal.

### Informasi harga
- Menampilkan harga komoditas cabai merah, tomat, jagung manis, dan pakcoy.
- Menampilkan perubahan harga terhadap hari sebelumnya.
- Memungkinkan admin mengubah harga komoditas.

### Pencatatan hasil panen
- Menampilkan tanggal, anggota, komoditas, jumlah, kualitas, dan status panen.
- Memungkinkan admin mencatat panen baru dan mengubah data panen contoh.
- Mendukung pencarian data pada tabel.

### Penjualan koperasi
- Menampilkan nomor transaksi, pembeli, produk, total penjualan, dan status.
- Memungkinkan admin mencatat transaksi penjualan baru.

### Laporan koperasi
- Menampilkan ringkasan penjualan, pembayaran anggota, biaya operasional, dan sisa hasil usaha.
- Menampilkan volume panen serta jumlah transaksi.
- Menyediakan unduhan laporan dalam format CSV.

### Distribusi saprotan
- Menampilkan stok pupuk kompos organik, pupuk hayati cair, dan pestisida nabati.
- Menampilkan riwayat distribusi kepada anggota.
- Memungkinkan admin mencatat distribusi saprotan baru.

### Program pupuk gratis
- Petani dapat mengajukan bantuan pupuk organik atau hayati.
- Formulir mencatat data lahan, komoditas, status keanggotaan, kebutuhan, dan jumlah pupuk.
- Petani dapat melihat status pengajuan mereka.
- Admin dapat meninjau rincian pengajuan, menyetujui, atau menolak permohonan.
- Pengajuan mencakup pratinjau foto KTP, tetapi foto hanya disimpan dalam memori sesi browser dan tidak dikirim ke server.

### Database demo
- Mengumpulkan data anggota, harga, panen, penjualan, distribusi, stok, dan pengajuan menjadi satu tampilan.
- Menyediakan filter kategori, pencarian, grafik ringkasan, dan unduhan seluruh data dalam CSV.

## Akun Demo Admin

- Email: `admin@agrohub.id`
- Kata sandi: `admin123`

Akun petani dapat dibuat melalui formulir pendaftaran pada website.

## Teknologi

- CodeIgniter 4
- PHP 8.2 atau lebih baru
- HTML5
- CSS
- JavaScript
- PHPUnit

## Persyaratan

- PHP 8.2 atau lebih baru
- Ekstensi PHP: `intl` dan `mbstring`
- Composer

## Menjalankan Website

1. Masuk ke direktori proyek.

   ```bash
   cd "C:\TUGAS BESAR\TUGAS BESAR 1\SIMAKMUR-EUY"
   ```

2. Instal dependensi PHP bila folder `vendor` belum tersedia.

   ```bash
   composer install
   ```

3. Jalankan server pengembangan CodeIgniter.

   ```bash
   php spark serve
   ```

4. Buka `http://localhost:8080`.

## Pengujian

```bash
composer test
```

## Struktur Utama

- `app/Controllers/` - controller aplikasi.
- `app/Views/welcome_message.php` - tampilan utama, autentikasi, dan dashboard.
- `app/Config/Routes.php` - pengaturan route website.
- `public/css/style.css` - stylesheet publik.
- `public/Js/app.js` - interaksi dashboard, autentikasi, tabel, dan penyimpanan data.
- `tests/` - pengujian PHPUnit.

## Batasan Prototipe

- Belum menggunakan autentikasi server atau API backend.
- Akun, harga, data pengajuan, dan record yang ditambahkan tersimpan pada `localStorage` browser.
- Data dapat hilang jika penyimpanan browser dihapus.
- Foto KTP tidak disimpan setelah sesi browser ditutup.
- Jangan memasukkan data identitas asli atau informasi sensitif pada mode demo ini.
