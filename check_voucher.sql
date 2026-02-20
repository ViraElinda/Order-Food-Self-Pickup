-- Cek apakah tabel vouchers sudah ada dan berisi data
SELECT COUNT(*) as jumlah_voucher FROM vouchers WHERE status = 'active';

-- Lihat semua voucher aktif
SELECT id, name, code, discount_type, discount_value, min_purchase, start_date, end_date, status 
FROM vouchers 
WHERE status = 'active'
ORDER BY min_purchase ASC;
