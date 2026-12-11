<?php

namespace App\Controllers;
use App\Models\TransaksiModel;
use App\Models\AkunModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            session()->setFlashdata('msg', 'Silakan login terlebih dahulu.');
            return redirect()->to('/auth/login');
        }

        $transaksiModel = new TransaksiModel();
        $akunModel      = new AkunModel();

        // Baca parameter bulan dari query string, fallback ke bulan saat ini
        $bulanParam = $this->request->getGet('bulan'); // format: YYYY-MM
        if ($bulanParam && preg_match('/^\d{4}-\d{2}$/', $bulanParam)) {
            $selectedYear  = (int) substr($bulanParam, 0, 4);
            $selectedMonth = (int) substr($bulanParam, 5, 2);
        } else {
            $selectedYear  = 2026;
            $selectedMonth = 1;
        }

        // Simpan ke session supaya topbar bisa membaca tanggal yang dipilih
        $selectedDateStr = sprintf('%04d-%02d-01', $selectedYear, $selectedMonth);
        session()->set('dashboard_selected_date', $selectedDateStr);

        $daysInMonth  = (int) date('t', strtotime($selectedDateStr));
        $selectedMonthPad = sprintf('%02d', $selectedMonth);

        $namaBulanList = [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
            5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
            9=>'September',10=>'Oktober',11=>'November',12=>'Desember',
        ];
        $periodLabel = $namaBulanList[$selectedMonth] . ' ' . $selectedYear;

        // Ambil HANYA transaksi bulan yang dipilih untuk semua kalkulasi
        $tanggalAwal = sprintf('%04d-%02d-01', $selectedYear, $selectedMonth);
        $tanggalAkhir = sprintf('%04d-%02d-%02d', $selectedYear, $selectedMonth, $daysInMonth);

        $transaksiFilter = [
            'tanggal_awal'  => $tanggalAwal,
            'tanggal_akhir' => $tanggalAkhir,
        ];

        $transaksiPerBulan = $transaksiModel->getJurnal($transaksiFilter);

        $totalDebet       = 0;
        $totalKredit      = 0;
        $totalOmzet       = 0;
        $totalPengeluaran = 0;

        // Grafik harian untuk bulan yang dipilih (index 1..daysInMonth)
        $dailyPemasukan   = array_fill(1, $daysInMonth, 0);
        $dailyPengeluaran = array_fill(1, $daysInMonth, 0);

        foreach ($transaksiPerBulan as $t) {
            $nominal      = (float) $t['jumlah_nominal'];
            $prefixKredit = substr((string) $t['kode_akun_kredit'], 0, 1);
            $prefixDebet  = substr((string) $t['kode_akun_debet'], 0, 1);

            $totalDebet  += $nominal;
            $totalKredit += $nominal;

            if ($prefixKredit === '6') {
                $totalOmzet += $nominal;
            }

            // Pengeluaran: hanya transaksi yang mendebet akun Beban (prefix 7 atau 8)
            if (in_array($prefixDebet, ['7', '8'], true)) {
                $totalPengeluaran += $nominal;
            }

            $tDay = (int) date('j', strtotime($t['tanggal_transaksi']));
            if ($tDay < 1 || $tDay > $daysInMonth) continue;

            // Pemasukan: kredit ke akun pendapatan (prefix 6)
            if ($prefixKredit === '6') {
                $dailyPemasukan[$tDay] += $nominal;
            }

            // Pengeluaran: debet ke akun beban (prefix 7 atau 8)
            if (in_array($prefixDebet, ['7', '8'], true)) {
                $dailyPengeluaran[$tDay] += $nominal;
            }

            // Fallback: transaksi lain (antar aset, modal, dll)
            if ($prefixKredit !== '6' && !in_array($prefixDebet, ['7', '8'], true)) {
                $dailyPemasukan[$tDay]   += $nominal;
                $dailyPengeluaran[$tDay] += $nominal;
            }
        }

        // Bangun array chart berindeks 0 untuk Chart.js
        $chartLabels      = [];
        $chartPemasukan   = [];
        $chartPengeluaran = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $chartLabels[]      = $d;
            $chartPemasukan[]   = (int) $dailyPemasukan[$d];
            $chartPengeluaran[] = (int) $dailyPengeluaran[$d];
        }

        $data = [
            'title'             => 'Dashboard - Dimsum Yummyy',
            'period_label'      => $periodLabel,
            'selected_year'     => $selectedYear,
            'selected_month'    => $selectedMonth,
            'selected_date_str' => $selectedDateStr,
            'total_transaksi'   => count($transaksiPerBulan),
            'total_debet'       => $totalDebet,
            'total_kredit'      => $totalKredit,
            'total_akun'        => $akunModel->countAllResults(),
            'total_omzet'       => $totalOmzet,
            'total_pengeluaran' => $totalPengeluaran,
            'chart_labels'      => json_encode($chartLabels),
            'chart_pemasukan'   => json_encode($chartPemasukan),
            'chart_pengeluaran' => json_encode($chartPengeluaran),
            'transaksi_terbaru' => array_slice(array_reverse($transaksiPerBulan), 0, 5),
        ];

        return view('dashboard/index', $data);
    }
}