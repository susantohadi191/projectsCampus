INSERT INTO USERS (nama, email, password, no_telp, role) VALUES
-- Super Admin (1)
('Admin Utama', 'admin@apt.com', 'hashed_password_admin', '08100000001', 'Super Admin'),
-- Teknisi (3)
('Budi Teknisi', 'budi@apt.com', 'hashed_password_tek', '08100000002', 'Teknisi'),
('Cahyo Teknisi', 'cahyo@apt.com', 'hashed_password_tek', '08100000003', 'Teknisi'),
('Deni Teknisi', 'deni@apt.com', 'hashed_password_tek', '08100000004', 'Teknisi'),
-- Kebersihan (3)
('Eka Kebersihan', 'eka@apt.com', 'hashed_password_bersih', '08100000005', 'Kebersihan'),
('Fani Kebersihan', 'fani@apt.com', 'hashed_password_bersih', '08100000006', 'Kebersihan'),
('Gilang Kebersihan', 'gilang@apt.com', 'hashed_password_bersih', '08100000007', 'Kebersihan'),
-- Pelanggan (5)
('Hana Pelanggan', 'hana@mail.com', 'hashed_password_pelanggan', '08100000008', 'Pelanggan'), -- id_user 8
('Indra Pelanggan', 'indra@mail.com', 'hashed_password_pelanggan', '08100000009', 'Pelanggan'), -- id_user 9
('Joko Pelanggan', 'joko@mail.com', 'hashed_password_pelanggan', '08100000010', 'Pelanggan'), -- id_user 10
('Kiki Pelanggan', 'kiki@mail.com', 'hashed_password_pelanggan', '08100000011', 'Pelanggan'), -- id_user 11
('Lina Pelanggan', 'lina@mail.com', 'hashed_password_pelanggan', '08100000012', 'Pelanggan'); -- id_user 12

-- 3 Blok
INSERT INTO BLOK (nama_blok) VALUES
('Blok A'),
('Blok B'),
('Blok C');

-- 5 Unit (Diperlukan 5 untuk menautkan ke 5 Pelanggan)
INSERT INTO UNIT (id_blok, nomor_unit, luas_unit, status_hunian) VALUES
(1, 'A-101', 50.00, 'Terisi'), -- Unit contoh Anda (id_unit = 1)
(1, 'A-102', 50.00, 'Terisi'),
(1, 'A-103', 45.00, 'Terisi'),
(2, 'B-201', 60.00, 'Terisi'),
(2, 'B-202', 60.00, 'Terisi');

INSERT INTO PELANGGAN (id_users, id_unit) VALUES
(8, 1), -- Hana di Unit A-101 (id_pelanggan = 1)
(9, 2), -- Indra di Unit A-102 (id_pelanggan = 2)
(10, 3), -- Joko di Unit A-103 (id_pelanggan = 3)
(11, 4), -- Kiki di Unit B-201 (id_pelanggan = 4)
(12, 5); -- Lina di Unit B-202 (id_pelanggan = 5)

INSERT INTO JENIS_TUGAS_BERKALA (jenis_tugas, nama_tugas, frekuensi) VALUES
-- 1. KONDISI LISTRIK (Frekuensi Bulanan)
('KONDISI LISTRIK', 'Panel listrik lantai', 'Bulanan'),
('KONDISI LISTRIK', 'Lampu koridor', 'Bulanan'),
('KONDISI LISTRIK', 'Lampu tangga darurat', 'Bulanan'),
('KONDISI LISTRIK', 'KWH meter', 'Bulanan'),
('KONDISI LISTRIK', 'Grounding / Proteksi listrik', 'Bulanan'),

-- 2. SISTEM AIR / PLUMBING (Frekuensi Bulanan)
('SISTEM AIR / PLUMBING', 'Pompa air', 'Bulanan'),
('SISTEM AIR / PLUMBING', 'Pipa air bersih', 'Bulanan'),
('SISTEM AIR / PLUMBING', 'Pipa air kotor', 'Bulanan'),
('SISTEM AIR / PLUMBING', 'Tandon air', 'Bulanan'),
('SISTEM AIR / PLUMBING', 'Valve / Keran', 'Bulanan'),
('SISTEM AIR / PLUMBING', 'Toilet / Wastafel umum', 'Bulanan'),

-- 3. SISTEM KEBAKARAN (Frekuensi Bulanan)
('SISTEM KEBAKARAN', 'APAR', 'Bulanan'),
('SISTEM KEBAKARAN', 'Smoke detector', 'Bulanan'),
('SISTEM KEBAKARAN', 'Sprinkler', 'Bulanan'),
('SISTEM KEBAKARAN', 'Alarm bell', 'Bulanan'),
('SISTEM KEBAKARAN', 'Lampu emergency', 'Bulanan'),
('SISTEM KEBAKARAN', 'Jalur evakuasi', 'Bulanan'),

-- 4. LIFT (Frekuensi Bulanan)
('LIFT', 'Mesin lift', 'Bulanan'),
('LIFT', 'Panel kontrol', 'Bulanan'),
('LIFT', 'Rail & brake', 'Bulanan'),
('LIFT', 'Call button', 'Bulanan'),
('LIFT', 'Kondisi kabin', 'Bulanan'),

-- 5. BANGUNAN / SIPIL (Frekuensi Bulanan)
('BANGUNAN / SIPIL', 'Lantai koridor', 'Bulanan'),
('BANGUNAN / SIPIL', 'Plafon', 'Bulanan'),
('BANGUNAN / SIPIL', 'Dinding', 'Bulanan'),
('BANGUNAN / SIPIL', 'Pintu & jendela', 'Bulanan'),
('BANGUNAN / SIPIL', 'Area bocor / retak', 'Bulanan'),

-- 6. HVAC / VENTILASI (Frekuensi Bulanan)
('HVAC / VENTILASI', 'Exhaust fan', 'Bulanan'),
('HVAC / VENTILASI', 'Fresh air fan', 'Bulanan'),
('HVAC / VENTILASI', 'Saringan udara / filter', 'Bulanan'),
('HVAC / VENTILASI', 'Ducting', 'Bulanan'),

-- 7. KEBERSIHAN (Frekuensi Harian)
('KEBERSIHAN', 'Koridor', 'Harian'),
('KEBERSIHAN', 'Lobby lift', 'Harian'),
('KEBERSIHAN', 'Tangga darurat', 'Harian'),
('KEBERSIHAN', 'Tempat sampah', 'Harian'),

-- 8. KEAMANAN (Frekuensi Harian)
('KEAMANAN', 'CCTV', 'Harian'),
('KEAMANAN', 'Access door', 'Harian'),
('KEAMANAN', 'Radio komunikasi', 'Harian');

INSERT INTO JADWAL_TUGAS (id_jenis_berkala, id_users, tanggal_target, status) VALUES
(1, 5, DATE(NOW()), 'Belum Dikerjakan');

-- 1 Jenis Komplain
INSERT INTO JENIS_KOMPLAIN (nama_komplain) VALUES
('Kerusakan AC');

-- 1 Komplain yang diajukan oleh Hana (id_pelanggan = 1) di Unit A-101 (id_unit = 1)
INSERT INTO KOMPLAIN (id_unit, id_pelanggan, id_jenis, judul, deskripsi, foto_bukti, status) VALUES
(1, 1, 1, 'AC tidak dingin dan berisik', 'AC Unit A-101 mengeluarkan suara berisik seperti kipas yang longgar.', 'uploads/foto_ac_101.jpg', 'Diajukan'); -- id_komplain = 1

-- 1 Penugasan Komplain
-- Komplain di atas ditugaskan kepada Budi Teknisi (id_teknisi = 2)
INSERT INTO PENUGASAN_KOMPLAIN (id_komplain, id_teknisi, tanggal_mulai) VALUES
(1, 2, NOW());