<?php

namespace App\Controllers;
use App\Models\TrackingModel;

class Tracking extends BaseController
{
    // API untuk kirim lokasi
    public function send()
    {
        $tracking = new TrackingModel();

        $tracking->insert([
            'delivery_id' => $this->request->getPost('delivery_id'),
            'latitude'    => $this->request->getPost('latitude'),
            'longitude'   => $this->request->getPost('longitude'),
            'recorded_at' => date('Y-m-d H:i:s')
        ]);

        return $this->response->setJSON([
            'status' => 'success'
        ]);
    }

    // Ambil data tracking
    public function get($deliveryId)
    {
        $tracking = new TrackingModel();

        return $this->response->setJSON(
            $tracking->where('delivery_id', $deliveryId)->findAll()
        );
    }
}
