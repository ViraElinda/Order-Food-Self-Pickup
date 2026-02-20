<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table      = 'notifications';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_pengguna', 'pesan', 'link', 'status', 'created_at'];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $dateFormat    = 'datetime';
    
    /**
     * Get unread notifications count for a user
     */
    public function getUnreadCount($idPengguna)
    {
        return $this->where('id_pengguna', $idPengguna)
                    ->where('status', 'unread')
                    ->countAllResults();
    }
    
    /**
     * Get recent notifications for a user
     */
    public function getRecentNotifications($idPengguna, $limit = 10)
    {
        return $this->where('id_pengguna', $idPengguna)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
    
    /**
     * Create a notification for a user
     */
    public function createNotification($idPengguna, $pesan, $link = '#', $status = 'unread')
    {
        $data = [
            'id_pengguna' => $idPengguna,
            'pesan' => $pesan,
            'link' => $link,
            'status' => $status,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->insert($data);
    }
    
    /**
     * Mark notification(s) as read
     */
    public function markAsRead($notificationId)
    {
        return $this->update($notificationId, ['status' => 'read']);
    }
    
    /**
     * Mark all notifications as read for a user
     */
    public function markAllAsRead($idPengguna)
    {
        return $this->where('id_pengguna', $idPengguna)
                    ->where('status', 'unread')
                    ->set(['status' => 'read'])
                    ->update();
    }
    
    /**
     * Delete read notifications for a user
     */
    public function deleteReadNotifications($idPengguna)
    {
        return $this->where('id_pengguna', $idPengguna)
                    ->where('status', 'read')
                    ->delete();
    }
}