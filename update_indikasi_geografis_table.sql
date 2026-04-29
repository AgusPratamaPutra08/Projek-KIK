-- =====================================================
-- UPDATE TABEL INDIKASI GEOGRAFIS
-- Menambahkan kolom judul dan daerah_asal
-- =====================================================

-- 1. Menambahkan kolom judul
ALTER TABLE indikasi_geografis 
ADD COLUMN judul VARCHAR(255) NOT NULL DEFAULT 'Indikasi Geografis' 
AFTER no_indikasi_geografis;

-- 2. Menambahkan kolom daerah_asal
ALTER TABLE indikasi_geografis 
ADD COLUMN daerah_asal VARCHAR(255) NOT NULL DEFAULT 'Sulawesi Selatan' 
AFTER nama_pemilik;

-- 3. Menambahkan komentar untuk dokumentasi
ALTER TABLE indikasi_geografis 
MODIFY COLUMN judul VARCHAR(255) NOT NULL COMMENT 'Judul atau nama produk indikasi geografis';

ALTER TABLE indikasi_geografis 
MODIFY COLUMN daerah_asal VARCHAR(255) NOT NULL COMMENT 'Daerah asal produk indikasi geografis';

-- 4. Update data yang sudah ada (opsional)
-- UPDATE indikasi_geografis SET judul = CONCAT('Indikasi Geografis ', no_indikasi_geografis) WHERE judul = 'Indikasi Geografis';
-- UPDATE indikasi_geografis SET daerah_asal = 'Sulawesi Selatan' WHERE daerah_asal IS NULL OR daerah_asal = '';

-- 5. Verifikasi struktur tabel
DESCRIBE indikasi_geografis;

-- 6. Tampilkan beberapa data untuk memastikan
SELECT id, no_indikasi_geografis, judul, nama_pemilik, daerah_asal, status 
FROM indikasi_geografis 
LIMIT 5; 