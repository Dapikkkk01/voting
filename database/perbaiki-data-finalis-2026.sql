-- PERBAIKAN DATA FINALIS KAKANG SENDUK PONOROGO 2026
-- Jalankan pada database db_voting_kakang_senduk melalui phpMyAdmin > SQL.
-- Nama dan foto mengikuti 20 poster finalis yang dipublikasikan pada halaman Votepoly.
USE db_voting_kakang_senduk;

-- Hapus data tambahan yang bukan finalis 2026 hanya jika belum memiliki riwayat suara/transaksi.
-- Data yang memiliki histori tidak dihapus agar transaksi lama tetap aman.
DELETE FROM kontestan
WHERE nomor_peserta NOT IN ('01','02','03','04','05','06','07','08','09','10','11','12','13','14','15','16','17','18','19','20')
  AND NOT EXISTS (SELECT 1 FROM voting v WHERE v.kontestan_id = kontestan.id)
  AND NOT EXISTS (SELECT 1 FROM payment_orders p WHERE p.kontestan_id = kontestan.id);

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


-- Pemeriksaan hasil: seharusnya 10 Kakang, 10 Senduk, total 20.
SELECT kategori, COUNT(*) AS jumlah
FROM kontestan
WHERE nomor_peserta IN ('01','02','03','04','05','06','07','08','09','10','11','12','13','14','15','16','17','18','19','20')
GROUP BY kategori
ORDER BY FIELD(kategori,'Kakang','Senduk');

SELECT nomor_peserta, nama, kategori,
       CASE WHEN foto_url IS NOT NULL AND foto_url <> '' THEN 'Foto sumber tersedia' ELSE 'Foto belum tersedia' END AS status_foto,
       COALESCE(foto_file,'Belum diunduh ke lokal') AS foto_lokal
FROM kontestan
WHERE nomor_peserta IN ('01','02','03','04','05','06','07','08','09','10','11','12','13','14','15','16','17','18','19','20')
ORDER BY CAST(nomor_peserta AS UNSIGNED);
