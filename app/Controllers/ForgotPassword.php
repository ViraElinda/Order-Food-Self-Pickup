<?php

namespace App\Controllers;

use App\Models\PenggunaModel;

class ForgotPassword extends BaseController
{
    protected $penggunaModel;

    public function __construct()
    {
        $this->penggunaModel = new PenggunaModel();
    }

    /**
     * Tampilkan form forgot password
     */
    public function index()
    {
        return view('auth/forgot_password');
    }

    /**
     * Kirim email reset password
     */
    public function send()
    {
        $email = $this->request->getPost('email');

        // Validasi input
        if (!$this->validate([
            'email' => 'required|valid_email'
        ])) {
            return redirect()->back()
                ->with('error', 'Email tidak valid')
                ->withInput();
        }

        // Cek apakah email ada di database
        $pengguna = $this->penggunaModel->where('email', $email)->first();

        if (!$pengguna) {
            return redirect()->back()
                ->with('error', 'Email tidak terdaftar')
                ->withInput();
        }

        // Generate token
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Simpan token ke database
        $db = \Config\Database::connect();
        
        // Hapus token lama untuk email ini
        $db->table('password_resets')
            ->where('email', $email)
            ->delete();

        // Insert token baru
        $db->table('password_resets')->insert([
            'email' => $email,
            'token' => $token,
            'expires_at' => $expiresAt,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // Buat reset link
        $resetLink = base_url('reset-password?token=' . $token);

        // Kirim email (untuk sementara tanpa email library, hanya simpan token)
        // Dalam produksi, gunakan Email library untuk mengirim email
        
        // Simulasi: tampilkan link di session untuk development
        session()->setFlashdata('success', 'Link reset password telah dibuat. Gunakan link berikut: ' . $resetLink);
        session()->setFlashdata('reset_link', $resetLink);

        return redirect()->back();
    }

    /**
     * Tampilkan form reset password
     */
    public function reset()
    {
        $token = $this->request->getGet('token');

        if (!$token) {
            return redirect()->to('/login')
                ->with('error', 'Token tidak valid');
        }

        // Validasi token
        $db = \Config\Database::connect();
        $resetData = $db->table('password_resets')
            ->where('token', $token)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->get()
            ->getRowArray();

        if (!$resetData) {
            return redirect()->to('/login')
                ->with('error', 'Token tidak valid atau sudah kadaluarsa');
        }

        return view('auth/reset_password', [
            'token' => $token,
            'email' => $resetData['email']
        ]);
    }

    /**
     * Proses reset password
     */
    public function update()
    {
        $token = $this->request->getPost('token');
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm_password');

        // Validasi input
        if (!$this->validate([
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]'
        ])) {
            return redirect()->back()
                ->with('error', 'Password minimal 6 karakter dan harus sama')
                ->withInput();
        }

        // Validasi token
        $db = \Config\Database::connect();
        $resetData = $db->table('password_resets')
            ->where('token', $token)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->get()
            ->getRowArray();

        if (!$resetData) {
            return redirect()->to('/login')
                ->with('error', 'Token tidak valid atau sudah kadaluarsa');
        }

        // Update password
        $pengguna = $this->penggunaModel->where('email', $resetData['email'])->first();
        
        if (!$pengguna) {
            return redirect()->to('/login')
                ->with('error', 'Pengguna tidak ditemukan');
        }

        // Hash password dan update
        $this->penggunaModel->update($pengguna['id_pengguna'], [
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ]);

        // Hapus token yang sudah dipakai
        $db->table('password_resets')
            ->where('token', $token)
            ->delete();

        return redirect()->to('/login')
            ->with('success', 'Password berhasil direset. Silakan login dengan password baru');
    }
}
