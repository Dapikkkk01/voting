USE db_voting_kakang_senduk;

-- Aman dijalankan ulang: kolom hanya ditambahkan bila belum tersedia.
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
