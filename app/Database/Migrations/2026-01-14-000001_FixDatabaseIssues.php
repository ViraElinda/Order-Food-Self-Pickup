<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixDatabaseIssues extends Migration
{
    public function up()
    {
        // 1. Standardisasi status_pembayaran di tabel pesanan
        // Ubah string kosong '' menjadi 'menunggu'
        $this->db->query("UPDATE pesanan SET status_pembayaran = 'menunggu' WHERE status_pembayaran = '' OR status_pembayaran IS NULL");
        
        // 2. Alter column status_pembayaran untuk memastikan hanya enum yang valid
        $this->db->query("ALTER TABLE pesanan MODIFY status_pembayaran ENUM('menunggu','terbayar') NOT NULL DEFAULT 'menunggu'");
        
        // 3. Hapus duplikasi review
        // Hapus review duplikat (id_review = 3 adalah duplikasi dari id_review = 2)
        $this->db->query("DELETE FROM review WHERE id_review = 3");
        
        // 4. Cleanup field jumlah di menu_bahan yang tidak terpakai
        $this->db->query("ALTER TABLE menu_bahan DROP COLUMN jumlah");
        
        // 5. Tambahkan indexes untuk performa
        // Index pada tanggal_pesan untuk sorting pesanan
        $this->db->query("ALTER TABLE pesanan ADD INDEX idx_tanggal_pesan (tanggal_pesan)");
        
        // Index pada status_pesanan untuk filtering
        $this->db->query("ALTER TABLE pesanan ADD INDEX idx_status_pesanan (status_pesanan)");
        
        // Index pada id_pembeli untuk query by user
        $this->db->query("ALTER TABLE pesanan ADD INDEX idx_id_pembeli (id_pembeli)");
        
        // Index pada id_penjual untuk query by seller
        $this->db->query("ALTER TABLE pesanan ADD INDEX idx_id_penjual (id_penjual)");
        
        // Index pada status di notifications
        $this->db->query("ALTER TABLE notifications ADD INDEX idx_status (status)");
        
        // Index pada id_pengguna di notifications
        $this->db->query("ALTER TABLE notifications ADD INDEX idx_id_pengguna (id_pengguna)");
        
        // 6. Tambah unique constraint untuk mencegah duplikasi review
        $this->db->query("ALTER TABLE review ADD UNIQUE KEY unique_review (id_pesanan, id_pembeli, id_menu)");
        
        // 7. Update password admin ke bcrypt (password: admin123)
        // Untuk production, user harus change password sendiri
        $bcryptPassword = password_hash('admin123', PASSWORD_BCRYPT);
        $this->db->query("UPDATE pengguna SET password = '{$bcryptPassword}' WHERE email = 'admin@example.com'");
        
        $bcryptPassword2 = password_hash('123456', PASSWORD_BCRYPT);
        $this->db->query("UPDATE pengguna SET password = '{$bcryptPassword2}' WHERE email = 'pembeli@example.com'");
        
        $bcryptPassword3 = password_hash('123456', PASSWORD_BCRYPT);
        $this->db->query("UPDATE pengguna SET password = '{$bcryptPassword3}' WHERE email = 'penjual@example.com'");
        
        $bcryptPassword4 = password_hash('admin123456', PASSWORD_BCRYPT);
        $this->db->query("UPDATE pengguna SET password = '{$bcryptPassword4}' WHERE email = 'admin@fleetlogistic.com'");
    }

    public function down()
    {
        // Rollback changes
        
        // Remove indexes
        $this->db->query("ALTER TABLE pesanan DROP INDEX IF EXISTS idx_tanggal_pesan");
        $this->db->query("ALTER TABLE pesanan DROP INDEX IF EXISTS idx_status_pesanan");
        $this->db->query("ALTER TABLE pesanan DROP INDEX IF EXISTS idx_id_pembeli");
        $this->db->query("ALTER TABLE pesanan DROP INDEX IF EXISTS idx_id_penjual");
        $this->db->query("ALTER TABLE notifications DROP INDEX IF EXISTS idx_status");
        $this->db->query("ALTER TABLE notifications DROP INDEX IF EXISTS idx_id_pengguna");
        
        // Remove unique constraint
        $this->db->query("ALTER TABLE review DROP INDEX IF EXISTS unique_review");
        
        // Add back jumlah column
        $this->db->query("ALTER TABLE menu_bahan ADD COLUMN jumlah INT NOT NULL DEFAULT 0");
        
        // Revert status_pembayaran to allow empty string
        $this->db->query("ALTER TABLE pesanan MODIFY status_pembayaran ENUM('menunggu','terbayar','') DEFAULT 'menunggu'");
        
        // Note: Cannot restore deleted review or revert password hashes
    }
}
