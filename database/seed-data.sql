-- Data awal (seed) untuk database live db_persediaan_barang
-- Jalankan di phpMyAdmin LIVE, tab Import. Aman dijalankan ulang: baris yang sudah ada dilewati.
-- FOREIGN_KEY_CHECKS dimatikan sementara supaya urutan insert tidak jadi masalah.
SET FOREIGN_KEY_CHECKS=0;

INSERT IGNORE INTO roles (nama_role, keterangan) VALUES
 ('Admin',       'Akses penuh termasuk pengguna dan hak akses'),
 ('Staf Gudang', 'Mengelola barang dan mencatat transaksi stok'),
 ('Manajer',     'Memantau data dan laporan (hanya lihat)');

INSERT IGNORE INTO permissions (modul, aksi) VALUES
 ('barang','lihat'),('barang','tambah'),('barang','ubah'),('barang','hapus'),
 ('kategori','lihat'),('kategori','tambah'),('kategori','ubah'),('kategori','hapus'),
 ('supplier','lihat'),('supplier','tambah'),('supplier','ubah'),('supplier','hapus'),
 ('transaksi','lihat'),('transaksi','tambah'),('transaksi','hapus'),
 ('pengguna','lihat'),('pengguna','tambah'),('pengguna','ubah'),('pengguna','hapus'),
 ('rbac','lihat'),('rbac','ubah'),
 ('laporan','lihat'),('log','lihat');

-- Admin: semua permission
INSERT IGNORE INTO role_permissions SELECT 1, id FROM permissions;

-- Staf Gudang
INSERT IGNORE INTO role_permissions
SELECT 2, id FROM permissions WHERE
  (modul = 'barang'    AND aksi IN ('lihat','tambah','ubah')) OR
  (modul = 'kategori'  AND aksi = 'lihat') OR
  (modul = 'supplier'  AND aksi = 'lihat') OR
  (modul = 'transaksi' AND aksi IN ('lihat','tambah')) OR
  (modul = 'laporan'   AND aksi = 'lihat');

-- Manajer
INSERT IGNORE INTO role_permissions
SELECT 3, id FROM permissions WHERE
  modul IN ('barang','kategori','supplier','transaksi','laporan') AND aksi = 'lihat';

-- Password (sudah di-hash bcrypt):
-- admin/admin123, gudang/gudang123, manajer/manajer123
INSERT IGNORE INTO users (nama, username, password, role_id) VALUES
 ('Riyan Hidayat',  'admin',   '$2b$10$7OwCLHQWF0x/XRyXIeKQ5OCA4N1SvKa4Ll0FPRQJc03vmpyOoEg9q',   1),
 ('Budi Gudang',    'gudang',  '$2b$10$piWlPNN0ZZhP/dwnZ948jOmOm31j.wb4p7aegYaJRRVUg2w5HuPPe',  2),
 ('Sari Manajer',   'manajer', '$2b$10$5Mxj31ljNb.mM/Jg5VlC5e./7ViYXzTAElCfj8R11tO5nREYXjRe.', 3);

INSERT IGNORE INTO kategori (nama, keterangan) VALUES
 ('Alat Tulis',  'Pulpen, buku, kertas'),
 ('Elektronik',  'Perangkat dan aksesori'),
 ('Kebersihan',  'Perlengkapan kebersihan');

INSERT IGNORE INTO supplier (nama, telepon, alamat) VALUES
 ('PT Sinar Jaya',  '021-5551234', 'Jakarta Barat'),
 ('CV Maju Bersama','022-7775678', 'Bandung');

INSERT IGNORE INTO barang (kode, nama, kategori_id, supplier_id, stok, stok_min, harga) VALUES
 ('BRG-001','Pulpen Hitam',   1, 1, 120, 20,  3500),
 ('BRG-002','Kertas A4 80gr', 1, 1,   8, 10, 52000),
 ('BRG-003','Mouse Wireless', 2, 2,  15,  5, 85000),
 ('BRG-004','Sabun Cuci Tangan',3,2,  4,  6, 18000),
 ('BRG-005','Keyboard USB',    2, 2,  22,  5, 120000),
 ('BRG-006','Pembersih Lantai',3, 2,   0,  5, 24000),
 ('BRG-007','Map Folio',       1, 1,  60, 15,  2500);

-- Riwayat transaksi contoh (stok barang ikut berubah lewat trigger)
INSERT IGNORE INTO transaksi_stok (tanggal, barang_id, tipe, jumlah, keterangan, user_id) VALUES
 (DATE_SUB(CURDATE(), INTERVAL 5 MONTH), 1, 'masuk', 50, 'Pembelian rutin', 2),
 (DATE_SUB(CURDATE(), INTERVAL 4 MONTH), 7, 'keluar', 20, 'Kebutuhan kantor', 2),
 (DATE_SUB(CURDATE(), INTERVAL 4 MONTH), 3, 'masuk', 10, 'Restok', 2),
 (DATE_SUB(CURDATE(), INTERVAL 3 MONTH), 1, 'keluar', 30, 'Dipakai unit kerja', 2),
 (DATE_SUB(CURDATE(), INTERVAL 3 MONTH), 5, 'masuk', 12, 'Restok', 1),
 (DATE_SUB(CURDATE(), INTERVAL 2 MONTH), 7, 'masuk', 30, 'Pembelian rutin', 2),
 (DATE_SUB(CURDATE(), INTERVAL 2 MONTH), 3, 'keluar', 5, 'Dipakai unit kerja', 2),
 (DATE_SUB(CURDATE(), INTERVAL 1 MONTH), 5, 'keluar', 4, 'Pengganti perangkat rusak', 1),
 (DATE_SUB(CURDATE(), INTERVAL 1 MONTH), 1, 'masuk', 40, 'Restok', 2),
 (DATE_SUB(CURDATE(), INTERVAL 10 DAY), 7, 'keluar', 15, 'Kebutuhan kantor', 2),
 (DATE_SUB(CURDATE(), INTERVAL 3 DAY), 3, 'masuk', 8, 'Restok', 2);

-- ====================== QUERY PENGECEKAN RBAC ======================
-- Apakah user 'gudang' boleh menambah barang?
-- SELECT COUNT(*) FROM users u
--  JOIN role_permissions rp ON rp.role_id = u.role_id
--  JOIN permissions p ON p.id = rp.permission_id
--  WHERE u.username = 'gudang' AND p.modul = 'barang' AND p.aksi = 'tambah';

SET FOREIGN_KEY_CHECKS=1;
