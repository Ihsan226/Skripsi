<?php
namespace App\Controllers;

use App\Models\TransaksiModel;

class BukuBesar extends BaseController
{
    public function index()
    {
        $transaksiModel = new TransaksiModel();
        $kodeAkun = $this->request->getGet('akun');
        $filters = [
            'tanggal_awal' => $this->request->getGet('tanggal_awal'),
            'tanggal_akhir' => $this->request->getGet('tanggal_akhir'),
        ];

        $data = [
            'title' => 'Buku Besar - Dimsum Yummyy',
            'buku_besar' => $transaksiModel->getBukuBesar($kodeAkun, $filters),
            'filters' => $filters,
        ];
        return view('bukubesar/index', $data);
    }
}