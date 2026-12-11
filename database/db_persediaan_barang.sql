-- =====================================================================
-- UAS_07TPLE004_231011400539_RIYAN_HIDAYAT
-- Database : db_persediaan_barang (MySQL / MariaDB)
-- =====================================================================

-- ---------------------- RBAC ----------------------
CREATE TABLE roles (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nama_role   VARCHAR(50) NOT NULL UNIQUE,
  keterangan  VARCHAR(150)
);

CREATE TABLE permissions (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  modul   VARCHAR(30) NOT NULL,          -- barang, kategori, supplier, transaksi, pengguna, rbac
  aksi    VARCHAR(10) NOT NULL,          -- lihat, tambah, ubah, hapus
  UNIQUE KEY uq_modul_aksi (modul, aksi)
);

CREATE TABLE role_permissions (
  role_id        INT NOT NULL,
  permission_id  INT NOT NULL,
  PRIMARY KEY (role_id, permission_id),
  FOREIGN KEY (role_id)       REFERENCES roles(id)       ON DELETE CASCADE,
  FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
);

CREATE TABLE users (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  nama      VARCHAR(100) NOT NULL,
  username  VARCHAR(50)  NOT NULL UNIQUE,
  password  VARCHAR(255) NOT NULL,       -- simpan hash (bcrypt / password_hash)
  role_id   INT NOT NULL,
  FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE log_aktivitas (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  aksi    VARCHAR(80) NOT NULL,
  detail  VARCHAR(200),
  waktu   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ---------------------- DATA MASTER ----------------------
CREATE TABLE kategori (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  nama       VARCHAR(100) NOT NULL,
  keterangan VARCHAR(200)
);

CREATE TABLE supplier (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  nama    VARCHAR(100) NOT NULL,
  telepon VARCHAR(20),
  alamat  VARCHAR(200)
);

CREATE TABLE barang (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  kode        VARCHAR(20)  NOT NULL UNIQUE,
  nama        VARCHAR(150) NOT NULL,
  kategori_id INT NOT NULL,
  supplier_id INT NOT NULL,
  stok        INT NOT NULL DEFAULT 0,
  stok_min    INT NOT NULL DEFAULT 5,
  harga       DECIMAL(15,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id),
  FOREIGN KEY (supplier_id) REFERENCES supplier(id)
);

-- ---------------------- TRANSAKSI ----------------------
CREATE TABLE transaksi_stok (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  tanggal    DATE NOT NULL,
  barang_id  INT NOT NULL,
  tipe       ENUM('masuk','keluar') NOT NULL,
  jumlah     INT NOT NULL CHECK (jumlah > 0),
  keterangan VARCHAR(200),
  user_id    INT NOT NULL,
  FOREIGN KEY (barang_id) REFERENCES barang(id),
  FOREIGN KEY (user_id)   REFERENCES users(id)
);

-- Trigger: stok barang otomatis berubah saat transaksi dicatat
DELIMITER $$
CREATE TRIGGER trg_stok_after_insert AFTER INSERT ON transaksi_stok
FOR EACH ROW
BEGIN
  IF NEW.tipe = 'masuk' THEN
    UPDATE barang SET stok = stok + NEW.jumlah WHERE id = NEW.barang_id;
  ELSE
    UPDATE barang SET stok = stok - NEW.jumlah WHERE id = NEW.barang_id;
  END IF;
END$$

CREATE TRIGGER trg_stok_after_delete AFTER DELETE ON transaksi_stok
FOR EACH ROW
BEGIN
  IF OLD.tipe = 'masuk' THEN
    UPDATE barang SET stok = stok - OLD.jumlah WHERE id = OLD.barang_id;
  ELSE
    UPDATE barang SET stok = stok + OLD.jumlah WHERE id = OLD.barang_id;
  END IF;
END$$
DELIMITER ;

-- ====================== DATA AWAL ======================
INSERT INTO roles (nama_role, keterangan) VALUES
 ('Admin',       'Akses penuh termasuk pengguna dan hak akses'),
 ('Staf Gudang', 'Mengelola barang dan mencatat transaksi stok'),
 ('Manajer',     'Memantau data dan laporan (hanya lihat)');

INSERT INTO permissions (modul, aksi) VALUES
 ('barang','lihat'),('barang','tambah'),('barang','ubah'),('barang','hapus'),
 ('kategori','lihat'),('kategori','tambah'),('kategori','ubah'),('kategori','hapus'),
 ('supplier','lihat'),('supplier','tambah'),('supplier','ubah'),('supplier','hapus'),
 ('transaksi','lihat'),('transaksi','tambah'),('transaksi','hapus'),
 ('pengguna','lihat'),('pengguna','tambah'),('pengguna','ubah'),('pengguna','hapus'),
 ('rbac','lihat'),('rbac','ubah'),
 ('laporan','lihat'),('log','lihat');

-- Admin: semua permission
INSERT INTO role_permissions SELECT 1, id FROM permissions;

-- Staf Gudang
INSERT INTO role_permissions
SELECT 2, id FROM permissions WHERE
  (modul = 'barang'    AND aksi IN ('lihat','tambah','ubah')) OR
  (modul = 'kategori'  AND aksi = 'lihat') OR
  (modul = 'supplier'  AND aksi = 'lihat') OR
  (modul = 'transaksi' AND aksi IN ('lihat','tambah')) OR
  (modul = 'laporan'   AND aksi = 'lihat');

-- Manajer
INSERT INTO role_permissions
SELECT 3, id FROM permissions WHERE
  modul IN ('barang','kategori','supplier','transaksi','laporan') AND aksi = 'lihat';

-- Password (sudah di-hash bcrypt):
-- admin/admin123, gudang/gudang123, manajer/manajer123
INSERT INTO users (nama, username, password, role_id) VALUES
 ('Riyan Hidayat',  'admin',   '$2b$10$7OwCLHQWF0x/XRyXIeKQ5OCA4N1SvKa4Ll0FPRQJc03vmpyOoEg9q',   1),
 ('Budi Gudang',    'gudang',  '$2b$10$piWlPNN0ZZhP/dwnZ948jOmOm31j.wb4p7aegYaJRRVUg2w5HuPPe',  2),
 ('Sari Manajer',   'manajer', '$2b$10$5Mxj31ljNb.mM/Jg5VlC5e./7ViYXzTAElCfj8R11tO5nREYXjRe.', 3);

INSERT INTO kategori (nama, keterangan) VALUES
 ('Alat Tulis',  'Pulpen, buku, kertas'),
 ('Elektronik',  'Perangkat dan aksesori'),
 ('Kebersihan',  'Perlengkapan kebersihan');

INSERT INTO supplier (nama, telepon, alamat) VALUES
 ('PT Sinar Jaya',  '021-5551234', 'Jakarta Barat'),
 ('CV Maju Bersama','022-7775678', 'Bandung');

INSERT INTO barang (kode, nama, kategori_id, supplier_id, stok, stok_min, harga) VALUES
 ('BRG-001','Pulpen Hitam',   1, 1, 120, 20,  3500),
 ('BRG-002','Kertas A4 80gr', 1, 1,   8, 10, 52000),
 ('BRG-003','Mouse Wireless', 2, 2,  15,  5, 85000),
 ('BRG-004','Sabun Cuci Tangan',3,2,  4,  6, 18000),
 ('BRG-005','Keyboard USB',    2, 2,  22,  5, 120000),
 ('BRG-006','Pembersih Lantai',3, 2,   0,  5, 24000),
 ('BRG-007','Map Folio',       1, 1,  60, 15,  2500);

-- Riwayat transaksi contoh (stok barang ikut berubah lewat trigger)
INSERT INTO transaksi_stok (tanggal, barang_id, tipe, jumlah, keterangan, user_id) VALUES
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
