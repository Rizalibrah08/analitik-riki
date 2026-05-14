-- Active: 1765771146686@@127.0.0.1@3306@411231147_rikisyahenro
-- ============================================
-- DATA CLEANING QUERIES
-- Database: 411231147_rikisyahenro
-- ============================================

-- 1. Hapus record yang tanggal NULL (data tidak valid)
DELETE FROM penjualans
WHERE tanggal IS NULL AND is_cleaned = 0;

-- 2. Imputasi produk NULL → 'Tidak Diketahui'
UPDATE penjualans
SET produk = 'Tidak Diketahui'
WHERE (produk IS NULL OR produk = '')
  AND is_cleaned = 0;

-- 3. Imputasi kategori NULL → 'Tidak Diketahui'
UPDATE penjualans
SET kategori = 'Tidak Diketahui'
WHERE (kategori IS NULL OR kategori = '')
  AND is_cleaned = 0;

-- 4. Standardisasi teks produk - Title Case
UPDATE penjualans
SET produk = CONCAT(UPPER(SUBSTRING(LOWER(TRIM(produk)),1,1)), SUBSTRING(LOWER(TRIM(produk)),2))
WHERE is_cleaned = 0;

-- 5. Standardisasi teks kategori - Title Case
UPDATE penjualans
SET kategori = CONCAT(UPPER(SUBSTRING(LOWER(TRIM(kategori)),1,1)), SUBSTRING(LOWER(TRIM(kategori)),2))
WHERE is_cleaned = 0;

-- 6. Recalculate total = jumlah * harga (validasi kalkulasi)
UPDATE penjualans
SET total = jumlah * harga
WHERE (total != jumlah * harga OR total IS NULL)
  AND jumlah IS NOT NULL
  AND harga IS NOT NULL
  AND is_cleaned = 0;

-- 7. Tandai semua record sebagai sudah dibersihkan
UPDATE penjualans
SET is_cleaned = 1
WHERE is_cleaned = 0;
