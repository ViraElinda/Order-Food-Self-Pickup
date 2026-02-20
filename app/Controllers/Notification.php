<?php
// app/Controllers/Notification.php

namespace App\Controllers;

use App\Models\NotificationModel;

class Notification extends BaseController
{
    // Halaman notifikasi
   public function index()
{
    $idPengguna = session()->get('id_pengguna');
    if (!$idPengguna) {
        return redirect()->to('/login');
    }

    $notifModel = new NotificationModel();
    
    $notifications = $notifModel
        ->where('id_pengguna', $idPengguna)
        ->orderBy('created_at', 'DESC')
        ->findAll();

    $unreadCount = $notifModel
        ->where('id_pengguna', $idPengguna)
        ->where('status', 'unread')
        ->countAllResults();

    // Proses notifikasi di controller
    $processedNotifications = [];
    foreach ($notifications as $notif) {
        $processedNotifications[] = [
            'id' => $notif['id'],
            'pesan' => $notif['pesan'],
            'status' => $notif['status'],
            'link' => $notif['link'],
            'created_at' => $notif['created_at'],
            'time_ago' => $this->formatTimeAgo($notif['created_at']),
            'icon_color' => $this->getIconColor($notif['pesan']),
            'icon_svg' => $this->getIconSvg($notif['pesan']),
            'is_unread' => $notif['status'] === 'unread'
        ];
    }

    $data = [
        'notifications' => $processedNotifications, // Kirim yang sudah diproses
        'unreadCount' => $unreadCount
    ];

    return view('notification/index', $data);
}

// Fungsi helper di controller
private function formatTimeAgo($datetime)
{
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) {
        return 'Baru saja';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' menit yang lalu';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' jam yang lalu';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' hari yang lalu';
    } elseif ($diff < 2592000) {
        $weeks = floor($diff / 604800);
        return $weeks . ' minggu yang lalu';
    } else {
        return date('d M Y', $timestamp);
    }
}

private function getIconColor($pesan)
{
    if(stripos($pesan, 'pesanan') !== false || stripos($pesan, 'order') !== false) {
        return 'emerald';
    } elseif(stripos($pesan, 'pembayaran') !== false || stripos($pesan, 'bayar') !== false) {
        return 'amber';
    } elseif(stripos($pesan, 'review') !== false) {
        return 'purple';
    } elseif(stripos($pesan, 'stok') !== false || stripos($pesan, 'gudang') !== false) {
        return 'orange';
    }
    return 'blue';
}

private function getIconSvg($pesan)
{
    if(stripos($pesan, 'pesanan') !== false || stripos($pesan, 'order') !== false) {
        return '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />';
    } elseif(stripos($pesan, 'pembayaran') !== false || stripos($pesan, 'bayar') !== false) {
        return '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />';
    } elseif(stripos($pesan, 'review') !== false) {
        return '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />';
    } elseif(stripos($pesan, 'stok') !== false || stripos($pesan, 'gudang') !== false) {
        return '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />';
    }
    return '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />';
}

    // Mark single notification as read
    public function markRead($id)
    {
        $idPengguna = session()->get('id_pengguna');
        if (!$idPengguna) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $notifModel = new NotificationModel();
        $notification = $notifModel->find($id);

        if (!$notification || $notification['id_pengguna'] != $idPengguna) {
            return $this->response->setJSON(['success' => false, 'message' => 'Notification not found']);
        }

        $notifModel->update($id, ['status' => 'read']);
        
        return $this->response->setJSON(['success' => true, 'message' => 'Notification marked as read']);
    }

    // Mark all notifications as read
    public function markAllRead()
    {
        $idPengguna = session()->get('id_pengguna');
        if (!$idPengguna) {
            return redirect()->to('/login');
        }

        $notifModel = new NotificationModel();
        $notifModel->where('id_pengguna', $idPengguna)
                   ->where('status', 'unread')
                   ->set(['status' => 'read'])
                   ->update();

        return redirect()->to('/notification')->with('success', 'Semua notifikasi telah ditandai sebagai dibaca');
    }

    // Delete single notification
    public function delete($id)
    {
        $idPengguna = session()->get('id_pengguna');
        if (!$idPengguna) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $notifModel = new NotificationModel();
        $notification = $notifModel->find($id);

        if (!$notification || $notification['id_pengguna'] != $idPengguna) {
            return $this->response->setJSON(['success' => false, 'message' => 'Notification not found']);
        }

        $notifModel->delete($id);
        
        return $this->response->setJSON(['success' => true, 'message' => 'Notification deleted']);
    }

    // Delete all read notifications
    public function deleteAllRead()
    {
        $idPengguna = session()->get('id_pengguna');
        if (!$idPengguna) {
            return redirect()->to('/login');
        }

        $notifModel = new NotificationModel();
        $notifModel->where('id_pengguna', $idPengguna)
                   ->where('status', 'read')
                   ->delete();

        return redirect()->to('/notification')->with('success', 'Semua notifikasi yang telah dibaca telah dihapus');
    }

    // Get unread notification count (for AJAX)
    public function getUnreadCount()
    {
        $idPengguna = session()->get('id_pengguna');
        if (!$idPengguna) {
            return $this->response->setJSON(['count' => 0]);
        }

        $notifModel = new NotificationModel();
        $count = $notifModel
            ->where('id_pengguna', $idPengguna)
            ->where('status', 'unread')
            ->countAllResults();

        return $this->response->setJSON(['count' => $count]);
    }
}