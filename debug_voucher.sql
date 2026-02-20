-- CEK DATA VOUCHER DI DATABASE
-- Copy dan jalankan query ini di phpMyAdmin

-- 1. Lihat semua voucher aktif dengan minimal belanja
SELECT 
    id,
    name,
    code,
    discount_type,
    discount_value,
    min_purchase,
    max_discount,
    status,
    DATE_FORMAT(start_date, '%d-%m-%Y') as mulai,
    DATE_FORMAT(end_date, '%d-%m-%Y') as selesai
FROM vouchers 
WHERE status = 'active'
ORDER BY min_purchase ASC;

-- 2. Hitung total voucher aktif
SELECT 
    COUNT(*) as total_voucher_aktif,
    MIN(min_purchase) as minimal_terendah,
    MAX(min_purchase) as minimal_tertinggi
FROM vouchers 
WHERE status = 'active';
