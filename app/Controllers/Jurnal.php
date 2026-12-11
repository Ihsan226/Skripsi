<?php

namespace App\Controllers;
use App\Models\TransaksiModel;

class Jurnal extends BaseController
{
    protected $transaksiModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
    }

    public function index()
    {
        $filters = [
            'tanggal_awal' => $this->request->getGet('tanggal_awal'),
            'tanggal_akhir' => $this->request->getGet('tanggal_akhir'),
            'search' => $this->request->getGet('search'),
        ];

        $jurnal = $this->transaksiModel->getJurnal($filters);
        $totalDebet = 0;
        $totalKredit = 0;

        foreach ($jurnal as $item) {
            $totalDebet += (float) $item['jumlah_nominal'];
            $totalKredit += (float) $item['jumlah_nominal'];
        }

        $data = [
            'title' => 'Jurnal Umum - Dimsum Yummyy',
            'jurnal' => $jurnal,
            'total_debet' => $totalDebet,
            'total_kredit' => $totalKredit,
            'seimbang' => abs($totalDebet - $totalKredit) < 0.01,
            'filters' => $filters,
        ];
        return view('jurnal/index', $data);
    }
}