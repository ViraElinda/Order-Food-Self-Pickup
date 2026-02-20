<?php

namespace App\Controllers;

use App\Models\VoucherModel;

class Voucher extends BaseController
{
    protected $voucherModel;

    public function __construct()
    {
        $this->voucherModel = new VoucherModel();
    }   

    // List semua voucher (Admin)
    public function index()
    {
        // Explicit select untuk memastikan semua kolom terambil
        $vouchers = $this->voucherModel
            ->select('id, name, code, description, discount_type, discount_value, max_discount, min_purchase, start_date, end_date, status, usage_limit, used_count, created_at, updated_at')
            ->orderBy('created_at', 'DESC')
            ->findAll();
        
        $data = [
            'title' => 'Manajemen Voucher',
            'vouchers' => $vouchers
        ];

        return view('admin/voucher/index', $data);
    }

    // Form tambah voucher
    public function create()
    {
        $data = [
            'title' => 'Tambah Voucher',
            'validation' => \Config\Services::validation()
        ];

        return view('admin/voucher/create', $data);
    }

    // Proses simpan voucher baru
    public function store()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'code' => 'required|alpha_numeric|min_length[4]|max_length[20]|is_unique[vouchers.code]',
            'description' => 'permit_empty|max_length[500]',
            'discount_type' => 'required|in_list[percent,fixed]',
            'discount_value' => 'required|numeric|greater_than[0]',
            'max_discount' => 'permit_empty|numeric',
            'min_purchase' => 'required|numeric|greater_than_equal_to[0]',
            'start_date' => 'required|valid_date',
            'end_date' => 'required|valid_date',
            'status' => 'required|in_list[active,inactive]',
            'usage_limit' => 'permit_empty|numeric|greater_than[0]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Validasi end_date harus lebih besar dari start_date
        $startDate = strtotime($this->request->getPost('start_date'));
        $endDate = strtotime($this->request->getPost('end_date'));
        
        if ($endDate <= $startDate) {
            return redirect()->back()->withInput()->with('error', 'Tanggal berakhir harus lebih besar dari tanggal mulai');
        }

        // Validasi discount value untuk percentage
        if ($this->request->getPost('discount_type') === 'percent') {
            $discountValue = $this->request->getPost('discount_value');
            if ($discountValue > 100) {
                return redirect()->back()->withInput()->with('error', 'Persentase diskon tidak boleh lebih dari 100%');
            }
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'code' => strtoupper($this->request->getPost('code')),
            'description' => $this->request->getPost('description'),
            'discount_type' => $this->request->getPost('discount_type'),
            'discount_value' => $this->request->getPost('discount_value'),
            'max_discount' => $this->request->getPost('max_discount') ?: null,
            'min_purchase' => $this->request->getPost('min_purchase'),
            'start_date' => $this->request->getPost('start_date'),
            'end_date' => $this->request->getPost('end_date'),
            'status' => $this->request->getPost('status'),
            'usage_limit' => $this->request->getPost('usage_limit') ?: null
        ];

        $this->voucherModel->insert($data);

        return redirect()->to('/admin/voucher')->with('success', 'Voucher berhasil ditambahkan');
    }

    // Form edit voucher
    public function edit($id)
    {
        $voucher = $this->voucherModel->find($id);

        if (!$voucher) {
            return redirect()->to('/admin/voucher')->with('error', 'Voucher tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Voucher',
            'voucher' => $voucher,
            'validation' => \Config\Services::validation()
        ];

        return view('admin/voucher/edit', $data);
    }

    // Proses update voucher
    public function update($id)
    {
        $voucher = $this->voucherModel->find($id);

        if (!$voucher) {
            return redirect()->to('/admin/voucher')->with('error', 'Voucher tidak ditemukan');
        }

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'code' => "required|alpha_numeric|min_length[4]|max_length[20]|is_unique[vouchers.code,id,{$id}]",
            'description' => 'permit_empty|max_length[500]',
            'discount_type' => 'required|in_list[percent,fixed]',
            'discount_value' => 'required|numeric|greater_than[0]',
            'max_discount' => 'permit_empty|numeric',
            'min_purchase' => 'required|numeric|greater_than_equal_to[0]',
            'start_date' => 'required|valid_date',
            'end_date' => 'required|valid_date',
            'status' => 'required|in_list[active,inactive]',
            'usage_limit' => 'permit_empty|numeric|greater_than[0]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Validasi end_date harus lebih besar dari start_date
        $startDate = strtotime($this->request->getPost('start_date'));
        $endDate = strtotime($this->request->getPost('end_date'));
        
        if ($endDate <= $startDate) {
            return redirect()->back()->withInput()->with('error', 'Tanggal berakhir harus lebih besar dari tanggal mulai');
        }

        // Validasi discount value untuk percentage
        if ($this->request->getPost('discount_type') === 'percent') {
            $discountValue = $this->request->getPost('discount_value');
            if ($discountValue > 100) {
                return redirect()->back()->withInput()->with('error', 'Persentase diskon tidak boleh lebih dari 100%');
            }
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'code' => strtoupper($this->request->getPost('code')),
            'description' => $this->request->getPost('description'),
            'discount_type' => $this->request->getPost('discount_type'),
            'discount_value' => $this->request->getPost('discount_value'),
            'max_discount' => $this->request->getPost('max_discount') ?: null,
            'min_purchase' => $this->request->getPost('min_purchase'),
            'start_date' => $this->request->getPost('start_date'),
            'end_date' => $this->request->getPost('end_date'),
            'status' => $this->request->getPost('status'),
            'usage_limit' => $this->request->getPost('usage_limit') ?: null
        ];

        $this->voucherModel->update($id, $data);

        return redirect()->to('/admin/voucher')->with('success', 'Voucher berhasil diupdate');
    }

    // Hapus voucher
    public function delete($id)
    {
        $voucher = $this->voucherModel->find($id);

        if (!$voucher) {
            return redirect()->to('/admin/voucher')->with('error', 'Voucher tidak ditemukan');
        }

        $this->voucherModel->delete($id);

        return redirect()->to('/admin/voucher')->with('success', 'Voucher berhasil dihapus');
    }

    // Toggle status voucher (active/inactive)
    public function toggleStatus($id)
    {
        $voucher = $this->voucherModel->find($id);

        if (!$voucher) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Voucher tidak ditemukan'
            ]);
        }

        $newStatus = $voucher['status'] === 'active' ? 'inactive' : 'active';
        $this->voucherModel->update($id, ['status' => $newStatus]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Status voucher berhasil diubah',
            'newStatus' => $newStatus
        ]);
    }
}
