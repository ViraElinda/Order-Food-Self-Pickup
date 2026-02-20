# FITUR VOUCHER - DOKUMENTASI LENGKAP

## 📋 Overview
Sistem voucher dengan minimum pembelian yang telah diimplementasikan untuk pembeli di Fleet Logistic.

## ✨ Fitur yang Tersedia

### 1. **Tipe Voucher**
- **Persen (%)** - Diskon berdasarkan persentase dari total belanja
- **Nominal (Rp)** - Potongan harga langsung dengan nominal tetap

### 2. **Validasi Voucher**
- ✅ Minimum pembelian (wajib dipenuhi)
- ✅ Maksimum diskon (untuk voucher persen)
- ✅ Tanggal berlaku (mulai - selesai)
- ✅ Kuota penggunaan per voucher
- ✅ Tracking penggunaan per user

### 3. **Tampilan UI**
- Badge indicator untuk tipe diskon (biru untuk %, hijau untuk nominal)
- Indikator eligibility voucher (hijau jika memenuhi, merah jika tidak)
- Real-time calculation saat memilih voucher
- Informasi lengkap: minimal belanja, maksimal potongan

## 🗂️ Struktur Database

### Tabel: `voucher`
```sql
- id_voucher (PK)
- nama_voucher (VARCHAR 100)
- deskripsi (TEXT)
- nilai_diskon (DECIMAL 10,2)
- tipe_diskon (ENUM: 'persen', 'nominal')
- minimal_belanja (DECIMAL 10,2)
- maksimal_diskon (DECIMAL 10,2)
- tanggal_mulai (DATE)
- tanggal_selesai (DATE)
- jumlah_maksimal (INT)
- jumlah_terpakai (INT)
- status (ENUM: 'aktif', 'nonaktif', 'expired')
- created_at, updated_at
```

### Tabel: `voucher_user`
```sql
- id (PK)
- id_voucher (FK)
- id_pembeli (FK)
- id_pesanan (FK)
- tanggal_pakai (DATETIME)
- nilai_diskon_terpakai (DECIMAL 10,2)
```

## 🚀 Cara Instalasi

### Opsi 1: Via MySQL Command Line
```bash
mysql -u root -p
USE order_makanan;
source INSTALASI_VOUCHER.sql;
```

### Opsi 2: Via phpMyAdmin
1. Buka phpMyAdmin
2. Pilih database `order_makanan`
3. Klik tab "SQL"
4. Copy-paste isi file `INSTALASI_VOUCHER.sql`
5. Klik "Go"

### Opsi 3: Via Laragon Terminal
```bash
mysql -u root order_makanan < INSTALASI_VOUCHER.sql
```

## 📝 Sample Voucher Data

| Kode | Deskripsi | Tipe | Nilai | Min. Belanja | Max. Potongan |
|------|-----------|------|-------|--------------|---------------|
| WELCOME10 | Diskon pembelian pertama | Persen | 10% | Rp 50.000 | Rp 25.000 |
| HEMAT15 | Hemat untuk belanja besar | Persen | 15% | Rp 100.000 | Rp 50.000 |
| GRATIS20 | Potongan langsung | Nominal | Rp 20.000 | Rp 75.000 | - |
| MEMBER25 | Member setia | Persen | 25% | Rp 150.000 | Rp 100.000 |
| DISKON50K | Potongan besar | Nominal | Rp 50.000 | Rp 200.000 | - |

## 💻 Implementasi Code

### Controller: `Checkout.php`
```php
// Di method index()
try {
    $voucherModel = new VoucherModel();
    $voucherUserModel = new VoucherUserModel();
    
    $voucherAktif = $voucherModel
        ->where('status', 'aktif')
        ->where('minimal_belanja <=', $totalBelanja)
        ->where('tanggal_mulai <=', date('Y-m-d'))
        ->where('tanggal_selesai >=', date('Y-m-d'))
        ->findAll();
    
    // Filter voucher yang sudah dipakai user
    foreach ($voucherAktif as $v) {
        $sudahPakai = $voucherUserModel
            ->where('id_voucher', $v['id_voucher'])
            ->where('id_pembeli', $id_pembeli)
            ->first();
        
        if (!$sudahPakai) {
            $voucherTersedia[] = $v;
        }
    }
} catch (\Exception $e) {
    // Fallback jika tabel belum ada
    $voucherTersedia = [];
}
```

### View: `checkout/index.php`
- Display voucher list dengan radio button
- Real-time calculation dengan JavaScript
- Visual feedback untuk eligibility
- Badge untuk tipe diskon

### JavaScript Logic
```javascript
// Hitung diskon berdasarkan tipe
if (type === 'persen') {
    discount = Math.floor(originalTotal * value / 100);
    if (max > 0 && discount > max) {
        discount = max;
    }
} else if (type === 'nominal') {
    discount = value;
}

// Validasi minimum belanja
if (originalTotal < min) {
    alert('Belanja minimal tidak terpenuhi');
    return;
}
```

## 🧪 Testing

### Test Case 1: Voucher Persen
- Total belanja: Rp 100.000
- Voucher: WELCOME10 (10%, max Rp 25.000)
- Expected discount: Rp 10.000
- Final total: Rp 90.000

### Test Case 2: Voucher Nominal
- Total belanja: Rp 80.000
- Voucher: GRATIS20 (Rp 20.000)
- Expected discount: Rp 20.000
- Final total: Rp 60.000

### Test Case 3: Max Discount Limit
- Total belanja: Rp 500.000
- Voucher: WELCOME10 (10%, max Rp 25.000)
- Expected discount: Rp 25.000 (bukan Rp 50.000)
- Final total: Rp 475.000

### Test Case 4: Minimum Belanja Tidak Terpenuhi
- Total belanja: Rp 40.000
- Voucher: WELCOME10 (min Rp 50.000)
- Expected: Voucher disabled/error message

## 🔒 Security & Validation

1. **Server-side validation** di controller
2. **Client-side validation** di JavaScript
3. **Database constraints** untuk integritas data
4. **Tracking penggunaan** untuk mencegah double use
5. **Status validation** (aktif/nonaktif/expired)

## 📱 User Flow

1. Pembeli menambahkan item ke keranjang
2. Masuk ke halaman checkout
3. Melihat daftar voucher yang tersedia
4. Sistem otomatis menampilkan hanya voucher yang memenuhi minimum belanja
5. Pilih voucher yang diinginkan
6. Sistem menghitung potongan secara real-time
7. Total pembayaran diupdate otomatis
8. Proses checkout dengan voucher terpilih

## 🎯 Future Enhancements

- [ ] Voucher khusus untuk user tertentu
- [ ] Voucher first-time purchase
- [ ] Voucher dengan kode referral
- [ ] Limit penggunaan per user
- [ ] Notifikasi voucher akan expired
- [ ] History penggunaan voucher
- [ ] Admin panel untuk manage voucher

## 📞 Support

Jika ada masalah:
1. Pastikan tabel sudah dibuat dengan benar
2. Cek error log di `writable/logs`
3. Verifikasi data voucher di database
4. Test dengan console.log di browser

---
**Status**: ✅ Ready to Use
**Last Updated**: February 3, 2026