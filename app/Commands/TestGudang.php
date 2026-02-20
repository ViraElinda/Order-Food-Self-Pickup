<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\StokMasukModel;
use App\Models\BahanModel;

class TestGudang extends BaseCommand
{
    protected $group = 'app';
    protected $name = 'test:gudang';
    protected $description = 'Insert sample stok_masuk and accept it to test gudang flow.';

    public function run(array $params = [])
    {
        $bahanId = CLI::getOption('bahan') ?? null;
        $jumlah = (int)(CLI::getOption('jumlah') ?? 5);

        $bahanModel = new BahanModel();
        $stokModel = new StokMasukModel();

        if (!$bahanId) {
            $first = $bahanModel->findAll(1);
            if (empty($first)) {
                CLI::error('No bahan found. Please create a bahan first.');
                return;
            }
            $bahanId = $first[0]['id_bahan'];
        }

        $bahan = $bahanModel->find($bahanId);
        if (!$bahan) {
            CLI::error('Bahan with id ' . $bahanId . ' not found.');
            return;
        }

        CLI::write('Bahan: ' . $bahan['nama_bahan'] . ' (stok sekarang: ' . $bahan['stok'] . ' ' . $bahan['satuan'] . ')');

        $stokModel->insert([
            'id_bahan' => $bahanId,
            'jumlah'   => $jumlah,
            'satuan'   => $bahan['satuan'] ?? null,
            'status'   => 'pending',
            'note'     => 'Test insert via spark command'
        ]);

        $id = $stokModel->getInsertID();
        CLI::write('Inserted stok_masuk id: ' . $id);

        // Accept
        $row = $stokModel->find($id);
        $newStok = (int)$bahan['stok'] + (int)$row['jumlah'];
        $bahanModel->update($bahanId, ['stok' => $newStok]);
        $stokModel->update($id, [
            'status' => 'accepted',
            'accepted_by' => null,
            'accepted_at' => date('Y-m-d H:i:s')
        ]);

        CLI::write('Accepted stok_masuk id: ' . $id);
        $bahanAfter = $bahanModel->find($bahanId);
        CLI::write('Bahan stok setelah terima: ' . $bahanAfter['stok'] . ' ' . $bahanAfter['satuan']);
    }
}
