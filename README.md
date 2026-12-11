# Sistem Informasi Persediaan Barang (PHP + MySQL)

Aplikasi web untuk mengelola stok barang: mencatat barang masuk dan keluar,
memantau stok menipis, dan menyajikan laporan persediaan.

**Tugas UAS 07TPLE004 — Riyan Hidayat (NIM 231011400539)**

**Live demo:** https://persediaanbarang.site.je/

## Fitur

- **Dashboard:** jumlah jenis barang, total unit stok, nilai persediaan, daftar barang
  yang perlu perhatian (stok menipis/habis), grafik mutasi stok 6 bulan terakhir,
  dan transaksi terbaru.
- **CRUD 5 fitur:** Barang (kode otomatis `BRG-001`, `BRG-002`, ...), Kategori,
  Supplier, Transaksi Stok, Pengguna.
- **Transaksi stok:** stok berubah otomatis; transaksi keluar yang melebihi stok
  ditolak. Perubahan stok dari Data Barang juga tercatat otomatis sebagai transaksi.
- **Peringatan stok menipis:** setelah transaksi keluar, bila stok menyentuh batas
  minimum, muncul peringatan pada pesan berhasil.
- **Backup database:** Admin dapat mengunduh seluruh isi database sebagai berkas
  `.sql` dari menu Administrasi.
- **Profil:** nama lengkap dapat diubah; ganti password bersifat opsional.
- **Laporan stok:** daftar stok beserta nilai persediaan, filter, ekspor CSV,
  dan cetak.
- **3 role + RBAC:** Admin, Staf Gudang, Manajer — matriks hak akses
  (lihat/tambah/ubah/hapus) per modul, dicek di server.
- **Log aktivitas:** jejak seluruh aktivitas pengguna (WIB).
- **Keamanan:** password bcrypt (`password_hash`), prepared statement PDO,
  token CSRF, session login.

## Teknologi

- PHP 8.4 (native, tanpa framework), MySQL/MariaDB (PDO)
- HTML, CSS, JavaScript
- Hosting: InfinityFree (gratis), subdomain + SSL gratis

## Struktur

- `*.php` — halaman per modul
- `inc/core.php` — koneksi database, helper, layout, mesin CRUD
- `assets/css/style.css`, `assets/js/app.js` — tampilan dan interaksi
- `database/db_persediaan_barang.sql` — skema + data awal (impor via phpMyAdmin)
- `database/seed-data.sql` — data demo tambahan
- `index.html` — versi HTML mandiri (localStorage, tanpa server)

## Cara menjalankan (XAMPP)

1. Salin folder ini ke `C:\xampp\htdocs\`.
2. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buat database `db_persediaan_barang`, lalu impor
   `database/db_persediaan_barang.sql` via phpMyAdmin.
4. (Opsional) Impor `database/seed-data.sql` untuk data demo tambahan.
5. Buka `http://localhost/sistem-informasi-persediaan-barang/`.
6. Jika MySQL memakai password, ubah di `inc/core.php` (baris `DB_USER`
   dan `DB_PASS`).

## Catatan deployment

- Paket MySQL gratis InfinityFree tidak memberikan hak `TRIGGER`, sehingga
  pembaruan stok dilakukan langsung di kode PHP (`transaksi.php` dan
  `barang.php`), bukan lewat trigger database — hasilnya sama.
- Zona waktu log memakai WIB (`Asia/Jakarta`).

## Akun demo

| Role        | Username | Password   |
|-------------|----------|------------|
| Admin       | admin    | admin123   |
| Staf Gudang | gudang   | gudang123  |
| Manajer     | manajer  | manajer123 |

## Dokumentasi

Dokumentasi Word (deskripsi aplikasi, fitur, screenshot, struktur database,
info hosting, akun demo) tersedia sebagai berkas `.docx` terpisah.
