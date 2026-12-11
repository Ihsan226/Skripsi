<?php

namespace App\Models;
use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'transaksi';
    protected $primaryKey       = 'id_transaksi';
    protected $allowedFields    = ['tanggal_transaksi', 'deskripsi_transaksi', 'kode_akun_debet', 'kode_akun_kredit', 'jumlah_nominal'];

    // Fungsi khusus untuk menggabungkan data Transaksi dengan tabel Akun
    public function getJurnal(array $filters = [])
    {
        $builder = $this->db->table('transaksi')
            ->select('transaksi.*, debet.nama_akun as nama_akun_debet, kredit.nama_akun as nama_akun_kredit')
            ->join('akun as debet', 'transaksi.kode_akun_debet = debet.kode_akun')
            ->join('akun as kredit', 'transaksi.kode_akun_kredit = kredit.kode_akun');

        if (! empty($filters['tanggal_awal'])) {
            $builder->where('tanggal_transaksi >=', $filters['tanggal_awal']);
        }

        if (! empty($filters['tanggal_akhir'])) {
            $builder->where('tanggal_transaksi <=', $filters['tanggal_akhir']);
        }

        if (! empty($filters['search'])) {
            $builder->like('deskripsi_transaksi', $filters['search']);
        }

        if (! empty($filters['akun'])) {
            $builder->groupStart()
                ->where('transaksi.kode_akun_debet', $filters['akun'])
                ->orWhere('transaksi.kode_akun_kredit', $filters['akun'])
                ->groupEnd();
        }

        return $builder->orderBy('tanggal_transaksi', 'ASC')->get()->getResultArray();
    }

    public function getRekapAkun(array $filters = []): array
    {
        $akun = $this->db->table('akun')
            ->orderBy('kode_akun', 'ASC')
            ->get()
            ->getResultArray();

        $transaksi = $this->getJurnal($filters);
        $rekap = [];

        foreach ($akun as $item) {
            $kategori = $this->kategoriAkun($item);

            if (! empty($filters['jenis_akun']) && $filters['jenis_akun'] !== 'semua' && $filters['jenis_akun'] !== $kategori) {
                continue;
            }

            $rekap[$item['kode_akun']] = [
                'kode_akun' => $item['kode_akun'],
                'nama_akun' => $item['nama_akun'],
                'tipe_akun' => $item['tipe_akun'],
                'kategori' => $kategori,
                'sisi_normal' => $this->sisiNormal($kategori),
                'total_debet' => 0,
                'total_kredit' => 0,
                'saldo_debet' => 0,
                'saldo_kredit' => 0,
                'saldo_nominal' => 0,
                'saldo_sisi' => '-',
            ];
        }

        foreach ($transaksi as $trx) {
            if (isset($rekap[$trx['kode_akun_debet']])) {
                $rekap[$trx['kode_akun_debet']]['total_debet'] += (float) $trx['jumlah_nominal'];
            }

            if (isset($rekap[$trx['kode_akun_kredit']])) {
                $rekap[$trx['kode_akun_kredit']]['total_kredit'] += (float) $trx['jumlah_nominal'];
            }
        }

        foreach ($rekap as &$row) {
            if ($row['total_debet'] >= $row['total_kredit']) {
                $row['saldo_nominal'] = $row['total_debet'] - $row['total_kredit'];
                $row['saldo_debet'] = $row['saldo_nominal'];
                $row['saldo_sisi'] = 'debet';
            } else {
                $row['saldo_nominal'] = $row['total_kredit'] - $row['total_debet'];
                $row['saldo_kredit'] = $row['saldo_nominal'];
                $row['saldo_sisi'] = 'kredit';
            }
        }
        unset($row);

        return array_values($rekap);
    }

    public function getNeracaSaldo(array $filters = []): array
    {
        $akun = $this->getRekapAkun($filters);
        $totalDebet = 0;
        $totalKredit = 0;

        foreach ($akun as $row) {
            $totalDebet += $row['saldo_debet'];
            $totalKredit += $row['saldo_kredit'];
        }

        $selisih = $totalDebet - $totalKredit;

        return [
            'akun' => $akun,
            'total_debet' => $totalDebet,
            'total_kredit' => $totalKredit,
            'selisih' => $selisih,
            'seimbang' => abs($selisih) < 0.01,
        ];
    }

    public function getBukuBesar(?string $kodeAkun = null, array $filters = []): array
    {
        $daftarAkun = $this->db->table('akun')
            ->orderBy('kode_akun', 'ASC')
            ->get()
            ->getResultArray();

        if (empty($daftarAkun)) {
            return [
                'akun_list' => [],
                'akun_terpilih' => null,
                'jurnal' => [],
                'saldo_akhir' => 0,
                'total_debet' => 0,
                'total_kredit' => 0,
                'seimbang' => true,
            ];
        }

        $akunTerpilih = null;
        if ($kodeAkun !== null) {
            foreach ($daftarAkun as $item) {
                if ((string) $item['kode_akun'] === (string) $kodeAkun) {
                    $akunTerpilih = $item;
                    break;
                }
            }
        }

        if ($akunTerpilih === null) {
            $transaksiKeseluruhan = $this->getJurnal($filters);
            $semuaBukuBesar = [];
            $grandTotalDebet = 0;
            $grandTotalKredit = 0;

            foreach ($daftarAkun as $akun) {
                $kodeAkunLoop = (string) $akun['kode_akun'];
                $jurnal = [];
                $saldoBerjalan = 0;
                $totalDebet = 0;
                $totalKredit = 0;
                $kategori = $this->kategoriAkun($akun);
                $sisiNormal = $this->sisiNormal($kategori);

                foreach ($transaksiKeseluruhan as $trx) {
                    if ((string) $trx['kode_akun_debet'] !== $kodeAkunLoop && (string) $trx['kode_akun_kredit'] !== $kodeAkunLoop) {
                        continue;
                    }

                    $debet = (string) $trx['kode_akun_debet'] === $kodeAkunLoop ? (float) $trx['jumlah_nominal'] : 0;
                    $kredit = (string) $trx['kode_akun_kredit'] === $kodeAkunLoop ? (float) $trx['jumlah_nominal'] : 0;

                    if ($sisiNormal === 'debet') {
                        $saldoBerjalan += $debet - $kredit;
                    } else {
                        $saldoBerjalan += $kredit - $debet;
                    }

                    $jurnal[] = [
                        'tanggal_transaksi' => $trx['tanggal_transaksi'],
                        'deskripsi_transaksi' => $trx['deskripsi_transaksi'],
                        'debet' => $debet,
                        'kredit' => $kredit,
                        'saldo' => abs($saldoBerjalan),
                        'saldo_sisi' => $saldoBerjalan >= 0 ? $sisiNormal : ($sisiNormal === 'debet' ? 'kredit' : 'debet'),
                    ];

                    $totalDebet += $debet;
                    $totalKredit += $kredit;
                }

                if (!empty($jurnal)) {
                    $semuaBukuBesar[] = [
                        'akun' => $akun,
                        'kategori' => $kategori,
                        'sisi_normal' => $sisiNormal,
                        'jurnal' => $jurnal,
                        'saldo_akhir' => abs($saldoBerjalan),
                        'saldo_akhir_sisi' => $saldoBerjalan >= 0 ? $sisiNormal : ($sisiNormal === 'debet' ? 'kredit' : 'debet'),
                        'total_debet' => $totalDebet,
                        'total_kredit' => $totalKredit,
                    ];
                    $grandTotalDebet += $totalDebet;
                    $grandTotalKredit += $totalKredit;
                }
            }

            return [
                'akun_list' => $daftarAkun,
                'akun_terpilih' => null,
                'is_grouped' => true,
                'grouped_data' => $semuaBukuBesar,
                'total_debet' => $grandTotalDebet,
                'total_kredit' => $grandTotalKredit,
                'seimbang' => true,
            ];
        }

        $kodeAkun = (string) $akunTerpilih['kode_akun'];
        $kategori = $this->kategoriAkun($akunTerpilih);
        $sisiNormal = $this->sisiNormal($kategori);
        $filters['akun'] = $kodeAkun;
        $transaksi = $this->getJurnal($filters);

        $jurnal = [];
        $saldoBerjalan = 0;
        $totalDebet = 0;
        $totalKredit = 0;

        foreach ($transaksi as $trx) {
            if ((string) $trx['kode_akun_debet'] !== $kodeAkun && (string) $trx['kode_akun_kredit'] !== $kodeAkun) {
                continue;
            }

            $debet = (string) $trx['kode_akun_debet'] === $kodeAkun ? (float) $trx['jumlah_nominal'] : 0;
            $kredit = (string) $trx['kode_akun_kredit'] === $kodeAkun ? (float) $trx['jumlah_nominal'] : 0;

            $saldoBerjalan += $debet - $kredit;
            $saldoSisi = $saldoBerjalan >= 0 ? 'debet' : 'kredit';

            $jurnal[] = [
                'tanggal_transaksi' => $trx['tanggal_transaksi'],
                'deskripsi_transaksi' => $trx['deskripsi_transaksi'],
                'debet' => $debet,
                'kredit' => $kredit,
                'saldo' => abs($saldoBerjalan),
                'saldo_sisi' => $saldoSisi,
            ];

            $totalDebet += $debet;
            $totalKredit += $kredit;
        }

            return [
                'akun_list' => $daftarAkun,
                'akun_terpilih' => $akunTerpilih,
                'is_grouped' => false,
                'kategori' => $kategori,
                'sisi_normal' => $sisiNormal,
                'jurnal' => $jurnal,
                'saldo_akhir' => abs($saldoBerjalan),
                'saldo_akhir_sisi' => $saldoBerjalan >= 0 ? 'debet' : 'kredit',
                'total_debet' => $totalDebet,
                'total_kredit' => $totalKredit,
                'seimbang' => abs($totalDebet - $totalKredit) < 0.01,
            ];
    }

    public function getLaporanKeuangan(array $filters = []): array
    {
        $akun = $this->getRekapAkun($filters);

        $kelompok = [
            'aset' => [],
            'kewajiban' => [],
            'ekuitas' => [],
            'pendapatan' => [],
            'beban' => [],
        ];

        foreach ($akun as $row) {
            $kategori = $row['kategori'];

            if (! isset($kelompok[$kategori])) {
                continue;
            }

            $kelompok[$kategori][] = $row;
        }

        $totalAset = $this->jumlahKategori($kelompok['aset']);
        $totalKewajiban = $this->jumlahKategori($kelompok['kewajiban']);
        $totalEkuitas = $this->jumlahKategori($kelompok['ekuitas']);
        $totalPendapatan = $this->jumlahKategori($kelompok['pendapatan']);
        $totalBeban = $this->jumlahKategori($kelompok['beban']);

        $labaBersih = $totalPendapatan - $totalBeban;
        $sisiKanan = $totalKewajiban + $totalEkuitas + $labaBersih;
        $selisih = $totalAset - $sisiKanan;

        $transaksi = $this->getJurnal($filters);
        $kasMasuk = 0;
        $kasKeluar = 0;

        foreach ($transaksi as $trx) {
            $akunDebet = $this->db->table('akun')->where('kode_akun', $trx['kode_akun_debet'])->get()->getRowArray();
            $akunKredit = $this->db->table('akun')->where('kode_akun', $trx['kode_akun_kredit'])->get()->getRowArray();

            $debetKas = $akunDebet && $this->kategoriAkun($akunDebet) === 'aset' && $this->isKasAkun($akunDebet);
            $kreditKas = $akunKredit && $this->kategoriAkun($akunKredit) === 'aset' && $this->isKasAkun($akunKredit);

            if ($debetKas && ! $kreditKas) {
                $kasMasuk += (float) $trx['jumlah_nominal'];
            }

            if ($kreditKas && ! $debetKas) {
                $kasKeluar += (float) $trx['jumlah_nominal'];
            }
        }

        $kasBersih = $kasMasuk - $kasKeluar;

        return [
            'kelompok' => $kelompok,
            'total_aset' => $totalAset,
            'total_kewajiban' => $totalKewajiban,
            'total_ekuitas' => $totalEkuitas,
            'total_pendapatan' => $totalPendapatan,
            'total_beban' => $totalBeban,
            'laba_bersih' => $labaBersih,
            'sisi_kiri' => $totalAset,
            'sisi_kanan' => $sisiKanan,
            'selisih' => $selisih,
            'seimbang' => abs($selisih) < 0.01,
            'rumus' => 'Aset = Kewajiban + Ekuitas + (Pendapatan - Beban)',
            'arus_kas' => [
                'kas_masuk' => $kasMasuk,
                'kas_keluar' => $kasKeluar,
                'kas_bersih' => $kasBersih,
            ],
        ];
    }

    private function kategoriAkun(array $akun): string
    {
        $tipe = strtolower((string) ($akun['tipe_akun'] ?? ''));
        $kode = (string) ($akun['kode_akun'] ?? '');
        $prefix = substr($kode, 0, 1);

        if (str_contains($tipe, 'aktiva') || str_contains($tipe, 'aset') || in_array($prefix, ['1', '2'], true)) {
            return 'aset';
        }

        if (str_contains($tipe, 'kewajiban') || str_contains($tipe, 'utang') || in_array($prefix, ['3', '4'], true)) {
            return 'kewajiban';
        }

        if (str_contains($tipe, 'modal') || str_contains($tipe, 'ekuitas') || $prefix === '5') {
            return 'ekuitas';
        }

        if (str_contains($tipe, 'pendapatan') || $prefix === '6') {
            return 'pendapatan';
        }

        if (str_contains($tipe, 'beban') || in_array($prefix, ['7', '8'], true)) {
            return 'beban';
        }

        return 'lainnya';
    }

    private function sisiNormal(string $kategori): string
    {
        return in_array($kategori, ['aset', 'beban'], true) ? 'debet' : 'kredit';
    }

    private function jumlahKategori(array $akun): float
    {
        $total = 0;

        foreach ($akun as $item) {
            $total += (float) ($item['saldo_nominal'] ?? 0);
        }

        return $total;
    }

    private function isKasAkun(array $akun): bool
    {
        $nama = strtolower((string) ($akun['nama_akun'] ?? ''));

        return str_contains($nama, 'kas') || str_contains($nama, 'bank');
    }
}