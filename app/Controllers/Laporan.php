<?php

namespace App\Controllers;

use App\Models\TransaksiModel;

class Laporan extends BaseController
{
    public function index()
    {
        $transaksiModel = new TransaksiModel();
        $filters = [
            'tanggal_awal' => $this->request->getGet('tanggal_awal'),
            'tanggal_akhir' => $this->request->getGet('tanggal_akhir'),
        ];
        $jenisLaporan = $this->request->getGet('jenis_laporan') ?? 'semua';

        $data = [
            'title' => 'Laporan Keuangan - Dimsum Yummyy',
            'laporan' => $transaksiModel->getLaporanKeuangan($filters),
            'filters' => $filters,
            'jenis_laporan' => $jenisLaporan,
        ];
        
        return view('laporan/index', $data);
    }
}