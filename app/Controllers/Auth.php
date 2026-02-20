<?php

namespace App\Controllers;

use App\Models\PenggunaModel;

class Auth extends BaseController
{
    public function login()
    {
        // tampilkan halaman login
        return view('auth/login');
    }

    public function loginProses()
    {
        $model = new PenggunaModel();

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // cari user berdasarkan email
        $pengguna = $model->where('email', $email)->first();

        if (!$pengguna) {
            return redirect()->back()->with('error', 'Email tidak ditemukan');
        }

        // cek password - support both MD5 (legacy) and bcrypt
        $isPasswordValid = false;
        
        // Check if password is bcrypt (starts with $2y$)
        if (substr($pengguna['password'], 0, 4) === '$2y$') {
            // Use bcrypt verification
            $isPasswordValid = password_verify($password, $pengguna['password']);
        } else {
            // Legacy MD5 check
            $isPasswordValid = (md5($password) === $pengguna['password']);
            
            // Auto-upgrade to bcrypt after successful login
            if ($isPasswordValid) {
                $model->update($pengguna['id_pengguna'], [
                    'password' => password_hash($password, PASSWORD_BCRYPT)
                ]);
            }
        }
        
        if (!$isPasswordValid) {
            return redirect()->back()->with('error', 'Password salah');
        }

        // cek apakah akun aktif
        if ($pengguna['status_aktif'] == 0) {
            return redirect()->back()->with('error', 'Akun tidak aktif');
        }

        // normalisasi role dan simpan session
        $role = strtolower(trim((string) $pengguna['role']));
        session()->set([
            'login'       => true,
            'id_pengguna' => $pengguna['id_pengguna'],
            'nama'        => $pengguna['nama'],
            'role'        => $role
        ]);

        // redirect sesuai role (gunakan role yang sudah dinormalisasi)
        switch ($role) {
            case 'admin':
                return redirect()->to('/admin');
            case 'penjual':
                return redirect()->to('/penjual');
            case 'pembeli':
                return redirect()->to('/pembeli');
            default:
                session()->destroy();
                return redirect()->to('/login')
                    ->with('error', 'Role tidak dikenal');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    /**
     * Tampilkan form register
     */
    public function register()
    {
        return view('auth/register');
    }

    /**
     * Proses register user baru
     */
    public function registerProses()
    {
        $model = new PenggunaModel();

        // Validasi input
        if (!$this->validate([
            'nama' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[pengguna.email]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
            'telepon' => 'required|numeric|min_length[10]',
            'alamat' => 'required|min_length[10]'
        ])) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }

        // Ambil data dari form
        $data = [
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'telepon' => $this->request->getPost('telepon'),
            'alamat' => $this->request->getPost('alamat'),
            'role' => 'pembeli' // Default role pembeli untuk registrasi public
        ];

        // Simpan ke database
        if ($model->insert($data)) {
            return redirect()->to('/login')
                ->with('success', 'Registrasi berhasil! Silakan login dengan akun Anda');
        } else {
            return redirect()->back()
                ->with('error', 'Registrasi gagal. Silakan coba lagi')
                ->withInput();
        }
    }
}
