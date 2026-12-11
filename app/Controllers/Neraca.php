<?php
namespace App\Controllers;

use App\Models\TransaksiModel;

class Neraca extends BaseController
{
    public function index()
    {
        $transaksiModel = new TransaksiModel();
        $filters = [
            'tanggal_awal' => $this->request->getGet('tanggal_awal'),
            'tanggal_akhir' => $this->request->getGet('tanggal_akhir'),
            'jenis_akun' => $this->request->getGet('jenis_akun') ?? 'semua',
        ];

        $data = [
            'title' => 'Neraca Saldo - Dimsum Yummyy',
            'neraca' => $transaksiModel->getNeracaSaldo($filters),
            'filters' => $filters,
        ];
        return view('neraca/index', $data);
    }
}