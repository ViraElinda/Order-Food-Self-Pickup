<?php

namespace App\Controllers;

use App\Models\KeranjangModel;
use App\Models\MenuModel;

class Keranjang extends BaseController
{
    protected $keranjangModel;
    protected $menuModel;

    public function __construct()
    {
        $this->keranjangModel = new KeranjangModel();
        $this->menuModel      = new MenuModel();
    }

    /**
     * ============================
     * TAMPILKAN ISI KERANJANG
     * ============================
     */
    public function index()
    {
        $id_pembeli = session()->get('id_pengguna');

        $data['keranjang'] = $this->keranjangModel
            ->select('
                keranjang.id_keranjang,
                keranjang.id_menu,
                keranjang.jumlah,
                menu.nama_menu,
                menu.harga,
                menu.foto as gambar,
                pengguna.nama AS nama_penjual
            ')
            ->join('menu', 'menu.id_menu = keranjang.id_menu')
            ->join('pengguna', 'pengguna.id_pengguna = menu.id_penjual', 'left')
            ->where('keranjang.id_pembeli', $id_pembeli)
            ->orderBy('keranjang.id_keranjang', 'DESC')
            ->findAll();

        return view('pembeli/keranjang/index', $data);
    }

    /**
     * ============================
     * TAMBAH KE KERANJANG
     * ============================
     */
    public function tambah()
    {
        $id_pembeli = session()->get('id_pengguna');
        $id_menu    = $this->request->getPost('id_menu');
        $jumlah     = (int) $this->request->getPost('jumlah');

        if ($jumlah < 1) {
            return redirect()->back();
        }

        $cek = $this->keranjangModel
            ->where('id_pembeli', $id_pembeli)
            ->where('id_menu', $id_menu)
            ->first();

        if ($cek) {
            $this->keranjangModel->update($cek['id_keranjang'], [
                'jumlah' => $cek['jumlah'] + $jumlah
            ]);
        } else {
            $this->keranjangModel->insert([
                'id_pembeli' => $id_pembeli,
                'id_menu'    => $id_menu,
                'jumlah'     => $jumlah
            ]);
        }

        return redirect()->to('/pembeli/checkout');
    }

    /**
     * ============================
     * TAMBAH KE KERANJANG VIA AJAX
     * ============================
     */
    public function tambahAjax()
    {
        try {
            if (!$this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
            }

            $id_pembeli = session()->get('id_pengguna');
            if (!$id_pembeli) {
                return $this->response->setJSON(['success' => false, 'message' => 'Session expired. Please login again.']);
            }

            $id_menu = $this->request->getPost('id_menu');
            $jumlah = (int) $this->request->getPost('jumlah');

            if ($jumlah < 1) {
                return $this->response->setJSON(['success' => false, 'message' => 'Jumlah harus lebih dari 0']);
            }

            // Ambil info menu untuk response
            $menu = $this->menuModel->find($id_menu);
            if (!$menu) {
                return $this->response->setJSON(['success' => false, 'message' => 'Menu tidak ditemukan']);
            }

            $cek = $this->keranjangModel
                ->where('id_pembeli', $id_pembeli)
                ->where('id_menu', $id_menu)
                ->first();

            $isUpdate = false;
            if ($cek) {
                $this->keranjangModel->update($cek['id_keranjang'], [
                    'jumlah' => $cek['jumlah'] + $jumlah
                ]);
                $isUpdate = true;
            } else {
                $this->keranjangModel->insert([
                    'id_pembeli' => $id_pembeli,
                    'id_menu'    => $id_menu,
                    'jumlah'     => $jumlah
                ]);
            }

            // Hitung total item di keranjang
            $totalItems = $this->keranjangModel
                ->selectSum('jumlah', 'total')
                ->where('id_pembeli', $id_pembeli)
                ->first()['total'] ?? 0;

            return $this->response->setJSON([
                'success' => true,
                'message' => $isUpdate ? 
                    $menu['nama_menu'] . ' berhasil ditambahkan (jumlah diperbarui)' : 
                    $menu['nama_menu'] . ' berhasil ditambahkan ke keranjang',
                'menu_name' => $menu['nama_menu'],
                'quantity' => $jumlah,
                'cart_total' => $totalItems,
                'is_update' => $isUpdate
            ]);
            
        } catch (\Exception $e) {
            log_message('error', 'AJAX Cart Error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.'
            ]);
        }
    }

    /**
     * ============================
     * GET CART COUNT FOR HEADER
     * ============================
     */
    public function getCartCount()
    {
        try {
            if (!$this->request->isAJAX()) {
                return $this->response->setJSON(['count' => 0]);
            }

            $id_pembeli = session()->get('id_pengguna');
            if (!$id_pembeli) {
                return $this->response->setJSON(['count' => 0]);
            }

            $totalItems = $this->keranjangModel
                ->selectSum('jumlah', 'total')
                ->where('id_pembeli', $id_pembeli)
                ->first()['total'] ?? 0;

            return $this->response->setJSON(['count' => (int) $totalItems]);
            
        } catch (\Exception $e) {
            log_message('error', 'Cart Count Error: ' . $e->getMessage());
            return $this->response->setJSON(['count' => 0]);
        }
    }

    /**
     * ============================
     * GET CART ITEMS FOR FLOATING WIDGET
     * ============================
     */
    public function getCartItemsAjax()
    {
        try {
            if (!$this->request->isAJAX()) {
                return $this->response->setJSON(['items' => [], 'total' => 0]);
            }

            $id_pembeli = session()->get('id_pengguna');
            if (!$id_pembeli) {
                return $this->response->setJSON(['items' => [], 'total' => 0]);
            }

            $items = $this->keranjangModel
                ->select('keranjang.*, menu.nama_menu, menu.foto, menu.harga, (keranjang.jumlah * menu.harga) as subtotal')
                ->join('menu', 'menu.id_menu = keranjang.id_menu')
                ->where('keranjang.id_pembeli', $id_pembeli)
                ->findAll();

            $total = 0;
            foreach ($items as $item) {
                $total += $item['subtotal'];
            }

            return $this->response->setJSON([
                'items' => $items,
                'total' => $total,
                'count' => count($items)
            ]);
            
        } catch (\Exception $e) {
            log_message('error', 'Cart Items Error: ' . $e->getMessage());
            return $this->response->setJSON(['items' => [], 'total' => 0]);
        }
    }

    /**
     * ============================
     * UPDATE JUMLAH
     * ============================
     */
    public function update($id = null)
    {
        // Prioritaskan ID dari URL parameter, fallback ke POST
        $id_keranjang = $id ?? $this->request->getPost('id_keranjang');
        $jumlah       = (int) $this->request->getPost('jumlah');

        if ($jumlah < 1) {
            $jumlah = 1;
        }

        $this->keranjangModel->update($id_keranjang, [
            'jumlah' => $jumlah
        ]);

        // Jika AJAX request, return JSON
        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Jumlah berhasil diupdate',
                'new_quantity' => $jumlah
            ]);
        }

        return redirect()->to('/pembeli/checkout');
    }

    /**
     * ============================
     * UPDATE JUMLAH VIA AJAX
     * ============================
     */
    public function updateAjax()
    {
        try {
            if (!$this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
            }

            $id_pembeli = session()->get('id_pengguna');
            if (!$id_pembeli) {
                return $this->response->setJSON(['success' => false, 'message' => 'Session expired']);
            }

            $id_keranjang = $this->request->getPost('id_keranjang');
            $jumlah = (int) $this->request->getPost('jumlah');

            if ($jumlah < 1) {
                return $this->response->setJSON(['success' => false, 'message' => 'Jumlah minimal 1']);
            }

            // Verify ownership
            $item = $this->keranjangModel->find($id_keranjang);
            if (!$item || $item['id_pembeli'] != $id_pembeli) {
                return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
            }

            $this->keranjangModel->update($id_keranjang, ['jumlah' => $jumlah]);

            // Get updated cart data
            $updatedItem = $this->keranjangModel
                ->select('keranjang.*, menu.harga')
                ->join('menu', 'menu.id_menu = keranjang.id_menu')
                ->find($id_keranjang);

            $subtotal = $updatedItem['harga'] * $jumlah;

            // Calculate total
            $cartItems = $this->keranjangModel
                ->select('keranjang.*, menu.harga')
                ->join('menu', 'menu.id_menu = keranjang.id_menu')
                ->where('keranjang.id_pembeli', $id_pembeli)
                ->findAll();

            $total = 0;
            foreach ($cartItems as $item) {
                $total += $item['harga'] * $item['jumlah'];
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Jumlah berhasil diupdate',
                'new_quantity' => $jumlah,
                'subtotal' => $subtotal,
                'total' => $total
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Update Quantity Error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Terjadi kesalahan']);
        }
    }

    /**
     * ============================
     * HAPUS ITEM
     * ============================
     */
    public function hapus($id)
    {
        $this->keranjangModel->delete($id);
        return redirect()->to('/pembeli/checkout');
    }
}
