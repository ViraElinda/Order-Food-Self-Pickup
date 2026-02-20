<?php

namespace App\Controllers;

use App\Models\PenggunaModel;
use App\Models\PesananModel;

class DashboardAdmin extends BaseController
{
    public function index()
    {
        $penggunaModel = new PenggunaModel();
        $pesananModel = new PesananModel();

        $data = [
            'total_pengguna' => $penggunaModel->countAll(),
            'total_penjual' => $penggunaModel->where('role', 'penjual')->countAllResults(),
            'total_pesanan' => $pesananModel->countAll(),
            'total_pendapatan' => $pesananModel->selectSum('total_harga')->first()['total_harga'] ?? 0
        ];

        return view('dashboard/admin', $data);
    }

    public function pengguna()
    {
        $penggunaModel = new PenggunaModel();
        $data['pengguna'] = $penggunaModel->findAll();
        return view('admin/pengguna', $data);
    }

    public function tambahPengguna()
    {
        return view('admin/tambah_pengguna');
    }

    public function simpanPengguna()
    {
        $penggunaModel = new PenggunaModel();
        
        $data = [
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'role' => $this->request->getPost('role'),
            'status_aktif' => 1
        ];

        if ($penggunaModel->insert($data)) {
            return redirect()->to('/admin/pengguna')->with('success', 'Pengguna berhasil ditambahkan');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan pengguna');
        }
    }

    public function editPengguna($id)
    {
        $penggunaModel = new PenggunaModel();
        $data['pengguna'] = $penggunaModel->find($id);
        
        if (!$data['pengguna']) {
            return redirect()->to('/admin/pengguna')->with('error', 'Pengguna tidak ditemukan');
        }

        return view('admin/edit_pengguna', $data);
    }

    public function updatePengguna($id)
    {
        $penggunaModel = new PenggunaModel();
        
        $data = [
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
            'status_aktif' => $this->request->getPost('status_aktif')
        ];

        // Update password jika diisi
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        if ($penggunaModel->update($id, $data)) {
            return redirect()->to('/admin/pengguna')->with('success', 'Pengguna berhasil diupdate');
        } else {
            return redirect()->back()->with('error', 'Gagal mengupdate pengguna');
        }
    }

    public function hapusPengguna($id)
    {
        $penggunaModel = new PenggunaModel();
        // Mengubah kebijakan: pengguna tidak boleh dihapus melalui UI/admin.
        // Untuk keamanan dan audit, tolak permintaan hapus dan sarankan menonaktifkan akun.
        return redirect()->to('/admin/pengguna')->with('error', 'Operasi hapus pengguna tidak diperbolehkan. Silakan nonaktifkan pengguna jika diperlukan.');
    }

    public function toggleUserStatus($id)
    {
        $penggunaModel = new PenggunaModel();
        
        // Get current user data
        $user = $penggunaModel->find($id);
        if (!$user) {
            return redirect()->to('/admin/pengguna')->with('error', 'Pengguna tidak ditemukan');
        }
        
        // Toggle status
        $newStatus = $user['status_aktif'] == 1 ? 0 : 1;
        $statusText = $newStatus == 1 ? 'diaktifkan' : 'dinonaktifkan';
        
        $data = [
            'status_aktif' => $newStatus
        ];

        if ($penggunaModel->update($id, $data)) {
            return redirect()->to('/admin/pengguna')->with('success', "Pengguna {$user['nama']} berhasil {$statusText}");
        } else {
            return redirect()->back()->with('error', 'Gagal mengubah status pengguna');
        }
    }

    public function pesanan()
    {
        $pesananModel = new PesananModel();
        $data['pesanan'] = $pesananModel
            ->select('pesanan.*, pengguna.nama as nama_pembeli')
            ->join('pengguna', 'pengguna.id_pengguna = pesanan.id_pembeli')
            ->orderBy('pesanan.tanggal_pesanan', 'DESC')
            ->findAll();
        
        return view('admin/pesanan', $data);
    }

    public function detailPesanan($id)
    {
        $pesananModel = new PesananModel();
        $detailPesananModel = new \App\Models\DetailPesananModel();

        $data['pesanan'] = $pesananModel
            ->select('pesanan.*, pengguna.nama as nama_pembeli')
            ->join('pengguna', 'pengguna.id_pengguna = pesanan.id_pembeli')
            ->find($id);

        if (!$data['pesanan']) {
            return redirect()->to('/admin/pesanan')->with('error', 'Pesanan tidak ditemukan');
        }

        $data['detail_pesanan'] = $detailPesananModel
            ->select('detail_pesanan.*, menu.nama_menu, menu.harga')
            ->join('menu', 'menu.id_menu = detail_pesanan.id_menu')
            ->where('id_pesanan', $id)
            ->findAll();

        return view('admin/detail_pesanan', $data);
    }

    public function laporan()
    {
        $pesananModel = new PesananModel();
        $penggunaModel = new PenggunaModel();

        // Statistik umum
        $data['total_pesanan'] = $pesananModel->countAll();
        $data['total_pendapatan'] = $pesananModel->selectSum('total_harga')->first()['total_harga'] ?? 0;
        $data['total_pengguna'] = $penggunaModel->countAll();
        $data['total_penjual'] = $penggunaModel->where('role', 'penjual')->countAllResults();

        // Pesanan per status
        $data['pesanan_pending'] = $pesananModel->where('status_pesanan', 'pending')->countAllResults();
        $data['pesanan_proses'] = $pesananModel->where('status_pesanan', 'diproses')->countAllResults();
        $data['pesanan_dikirim'] = $pesananModel->where('status_pesanan', 'dikirim')->countAllResults();
        $data['pesanan_selesai'] = $pesananModel->where('status_pesanan', 'selesai')->countAllResults();

        return view('admin/laporan', $data);
    }
}
    