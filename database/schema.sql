CREATE DATABASE IF NOT EXISTS db_voting_kakang_senduk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_voting_kakang_senduk;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  no_hp VARCHAR(20) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','pemilih') NOT NULL DEFAULT 'pemilih',
  status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Migrasi aman untuk instalasi lama: CREATE TABLE IF NOT EXISTS tidak
-- menambahkan kolom baru ke tabel users yang sudah pernah dibuat.
SET @kolom_status_ada = (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'users'
    AND COLUMN_NAME = 'status'
);
SET @sql_status = IF(
  @kolom_status_ada = 0,
  "ALTER TABLE users ADD COLUMN status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif' AFTER role",
  "SELECT 'Kolom status sudah tersedia' AS keterangan"
);
PREPARE perbaiki_status FROM @sql_status;
EXECUTE perbaiki_status;
DEALLOCATE PREPARE perbaiki_status;

CREATE TABLE IF NOT EXISTS kontestan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nomor_peserta VARCHAR(10) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  kategori ENUM('Kakang','Senduk') NOT NULL,
  foto_url VARCHAR(500) NULL,
  foto_file VARCHAR(255) NULL,
  asal_instansi VARCHAR(150) NULL,
  tempat_lahir VARCHAR(100) NULL,
  tanggal_lahir DATE NULL,
  visi TEXT NULL,
  misi TEXT NULL,
  prestasi TEXT NULL,
  deskripsi TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_kategori (kategori)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS periode_voting (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_periode VARCHAR(100) NOT NULL,
  tanggal_mulai DATETIME NOT NULL,
  tanggal_selesai DATETIME NOT NULL,
  status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Nonaktif',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payment_orders (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  merchant_order_id VARCHAR(60) NOT NULL UNIQUE,
  user_id INT UNSIGNED NOT NULL,
  kontestan_id INT UNSIGNED NOT NULL,
  kategori ENUM('Kakang','Senduk') NOT NULL,
  amount INT UNSIGNED NOT NULL,
  payment_method VARCHAR(10) NOT NULL,
  duitku_reference VARCHAR(100) NULL,
  payment_url VARCHAR(500) NULL,
  status ENUM('Menunggu','Berhasil','Gagal','Kedaluwarsa') NOT NULL DEFAULT 'Menunggu',
  catatan VARCHAR(255) NULL,
  response_json MEDIUMTEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  paid_at DATETIME NULL,
  CONSTRAINT fk_order_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
  CONSTRAINT fk_order_kontestan FOREIGN KEY (kontestan_id) REFERENCES kontestan(id) ON DELETE RESTRICT,
  INDEX idx_order_user_category_status (user_id,kategori,status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS voting (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  kontestan_id INT UNSIGNED NOT NULL,
  kategori ENUM('Kakang','Senduk') NOT NULL,
  payment_order_id BIGINT UNSIGNED NOT NULL UNIQUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_voting_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
  CONSTRAINT fk_voting_kontestan FOREIGN KEY (kontestan_id) REFERENCES kontestan(id) ON DELETE RESTRICT,
  CONSTRAINT fk_voting_order FOREIGN KEY (payment_order_id) REFERENCES payment_orders(id) ON DELETE RESTRICT,
  UNIQUE KEY uq_user_kategori (user_id,kategori),
  INDEX idx_voting_kontestan (kontestan_id)
) ENGINE=InnoDB;

-- Akun administrator awal: admin@kakangsenduk.local / AdminKS2026!
-- Segera ganti kata sandi setelah masuk.
INSERT IGNORE INTO users (id,nama,email,no_hp,password,role,status)
VALUES (1,'Administrator','admin@kakangsenduk.local','080000000000','$2y$12$6shqHfG8tSdqsZFacte22.CE8yRvLH0LK.rkI2chxEQ4UngBbFhV6','admin','Aktif');

-- DATA 20 FINALIS 2026: nama mengikuti tulisan pada poster potret resmi di Votepoly.
-- Penyelenggara/pemerintah mengonfirmasi total 20 finalis (10 pasang).
-- ON DUPLICATE KEY UPDATE dipakai agar impor ulang MEMPERBARUI nama/foto, bukan melewatkan data lama.
INSERT INTO kontestan (nomor_peserta,nama,kategori,foto_url,asal_instansi,deskripsi) VALUES
('01','Fahrizal','Kakang','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026kakang/contestants/contestant-1-e7d2c62a1f1e9ce1.jpg',NULL,'Potret resmi Kakang nomor peserta 01 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('03','Alzam','Kakang','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026kakang/contestants/contestant-3-05efdf899e7107c4.jpg',NULL,'Potret resmi Kakang nomor peserta 03 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('05','Rizal','Kakang','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026kakang/contestants/contestant-5-51c26261d8aadb1d.jpg',NULL,'Potret resmi Kakang nomor peserta 05 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('07','Efeel','Kakang','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026kakang/contestants/contestant-7-28137ab0be8d397c.jpg',NULL,'Potret resmi Kakang nomor peserta 07 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('09','Viko','Kakang','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026kakang/contestants/contestant-9-dbf0332c3af626a2.jpg',NULL,'Potret resmi Kakang nomor peserta 09 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('11','Naufal','Kakang','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026kakang/contestants/contestant-11-2241daa2604bee3f.jpg',NULL,'Potret resmi Kakang nomor peserta 11 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('13','Moreno','Kakang','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026kakang/contestants/contestant-13-6487270c11bb15ad.jpg',NULL,'Potret resmi Kakang nomor peserta 13 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('15','Harjuno','Kakang','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026kakang/contestants/contestant-15-5704fb334de164d3.jpg',NULL,'Potret resmi Kakang nomor peserta 15 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('17','Kenang','Kakang','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026kakang/contestants/contestant-17-a1d7dafbe641b584.jpg',NULL,'Potret resmi Kakang nomor peserta 17 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('19','Aysar','Kakang','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026kakang/contestants/contestant-19-5fa40c13baf758b8.jpg',NULL,'Potret resmi Kakang nomor peserta 19 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('02','Callysta','Senduk','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026senduk/contestants/contestant-2-28cb15f73eb89a09.jpg',NULL,'Potret resmi Senduk nomor peserta 02 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('04','Renata','Senduk','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026senduk/contestants/contestant-4-587c86da86c79864.jpg',NULL,'Potret resmi Senduk nomor peserta 04 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('06','Mozza','Senduk','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026senduk/contestants/contestant-6-ad76376ab29e6767.jpg',NULL,'Potret resmi Senduk nomor peserta 06 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('08','Sendy','Senduk','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026senduk/contestants/contestant-8-88f51ebf209df289.jpg',NULL,'Potret resmi Senduk nomor peserta 08 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('10','Nabila','Senduk','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026senduk/contestants/contestant-10-43e5d261ae7220e5.jpg',NULL,'Potret resmi Senduk nomor peserta 10 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('12','Khalila','Senduk','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026senduk/contestants/contestant-12-47683159b9fb5614.jpg',NULL,'Potret resmi Senduk nomor peserta 12 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('14','Olivia','Senduk','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026senduk/contestants/contestant-14-d3c0396344920177.jpg',NULL,'Potret resmi Senduk nomor peserta 14 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('16','Nadia','Senduk','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026senduk/contestants/contestant-16-7e143dc896af15c6.jpg',NULL,'Potret resmi Senduk nomor peserta 16 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('18','Kayla','Senduk','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026senduk/contestants/contestant-18-79daa7c519bafac7.jpg',NULL,'Potret resmi Senduk nomor peserta 18 pada pemilihan Kakang Senduk Ponorogo 2026.'),
('20','Fahriya','Senduk','https://votepoly.com/cdn-cgi/image/width=600,quality=90/https://storage.votepoly.com/tenants/kakangsendukponorogo2026senduk/contestants/contestant-20-878c7832e33d5c7f.jpg',NULL,'Potret resmi Senduk nomor peserta 20 pada pemilihan Kakang Senduk Ponorogo 2026.')
ON DUPLICATE KEY UPDATE
  nama = VALUES(nama),
  kategori = VALUES(kategori),
  foto_url = VALUES(foto_url),
  foto_file = NULL,
  asal_instansi = NULL,
  deskripsi = VALUES(deskripsi);

INSERT INTO periode_voting (nama_periode,tanggal_mulai,tanggal_selesai,status)
SELECT 'Pemilihan Kakang Senduk Ponorogo 2026','2026-10-05 00:00:00','2027-01-31 23:59:59','Aktif'
WHERE NOT EXISTS (SELECT 1 FROM periode_voting);
