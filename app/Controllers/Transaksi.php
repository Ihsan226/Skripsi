<?php

namespace App\Controllers;
use App\Models\TransaksiModel;
use App\Models\AkunModel;

class Transaksi extends BaseController
{
    protected $transaksiModel;
    protected $akunModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->akunModel = new AkunModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Input Transaksi - Dimsum Yummyy',
            'transaksi' => $this->transaksiModel->getJurnal()
        ];
        return view('transaksi/index', $data);
    }

    public function tambah()
    {
        // Mengambil seluruh data COA (Chart of Accounts) untuk pilihan dropdown di form
        $data = [
            'title' => 'Tambah Transaksi Baru - Dimsum Yummyy',
            'akun' => $this->akunModel->findAll()
        ];
        return view('transaksi/tambah', $data);
    }

    public function simpan()
    {
        $deskripsi = trim($this->request->getPost('deskripsi_transaksi') ?? '');
        $debet     = $this->request->getPost('kode_akun_debet');
        $kredit    = $this->request->getPost('kode_akun_kredit');
        $nominal   = (float) str_replace(['Rp', '.', ' '], '', $this->request->getPost('jumlah_nominal'));
        $tanggal   = $this->request->getPost('tanggal_transaksi');

        // Validasi field wajib
        $rules = [
            'tanggal_transaksi'   => 'required|valid_date[Y-m-d]',
            'deskripsi_transaksi' => 'required|min_length[3]',
            'kode_akun_debet'     => 'required',
            'kode_akun_kredit'    => 'required',
            'jumlah_nominal'      => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Akun debet dan kredit tidak boleh sama
        if ($debet === $kredit) {
            return redirect()->back()->withInput()
                ->with('errors', ['kode_akun' => 'Akun debet dan kredit tidak boleh sama.']);
        }

        // Cek duplikat: semua field identik termasuk tanggal
        // Jika tanggal berbeda → boleh masuk (transaksi di hari berbeda dianggap transaksi baru)
        $db = \Config\Database::connect();
        $duplikat = $db->table('transaksi')
            ->where('tanggal_transaksi',   $tanggal)
            ->where('deskripsi_transaksi', $deskripsi)
            ->where('kode_akun_debet',     $debet)
            ->where('kode_akun_kredit',    $kredit)
            ->where('CAST(jumlah_nominal AS DECIMAL(20,2)) = CAST(' . $db->escape($nominal) . ' AS DECIMAL(20,2))', null, false)
            ->get()
            ->getRowArray();

        if ($duplikat) {
            $tglAda = date('d/m/Y', strtotime($duplikat['tanggal_transaksi']));
            return redirect()->back()->withInput()
                ->with('errors', [
                    'duplikat' => "Transaksi yang sama persis sudah ada pada tanggal {$tglAda}. "
                                . "Gunakan tanggal berbeda atau ubah detail transaksi.",
                ]);
        }

        $this->transaksiModel->save([
            'tanggal_transaksi'   => $tanggal,
            'deskripsi_transaksi' => $deskripsi,
            'kode_akun_debet'     => $debet,
            'kode_akun_kredit'    => $kredit,
            'jumlah_nominal'      => $nominal,
        ]);

        session()->setFlashdata('pesan', 'Transaksi berhasil dicatat dan masuk ke Jurnal.');
        return redirect()->to('/transaksi');
    }

    public function lihat(int $id)
    {
        $transaksi = $this->transaksiModel->find($id);
        if (!$transaksi) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Transaksi dengan ID $id tidak ditemukan.");
        }

        // Ambil nama akun debet dan kredit
        $akunDebet  = $this->akunModel->where('kode_akun', $transaksi['kode_akun_debet'])->first();
        $akunKredit = $this->akunModel->where('kode_akun', $transaksi['kode_akun_kredit'])->first();

        $data = [
            'title'       => 'Detail Transaksi - Dimsum Yummyy',
            'transaksi'   => $transaksi,
            'akunDebet'   => $akunDebet,
            'akunKredit'  => $akunKredit,
        ];
        return view('transaksi/lihat', $data);
    }

    public function edit(int $id)
    {
        $transaksi = $this->transaksiModel->find($id);
        if (!$transaksi) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Transaksi dengan ID $id tidak ditemukan.");
        }

        $data = [
            'title'     => 'Edit Transaksi - Dimsum Yummyy',
            'transaksi' => $transaksi,
            'akun'      => $this->akunModel->findAll(),
        ];
        return view('transaksi/edit', $data);
    }

    public function update(int $id)
    {
        $transaksi = $this->transaksiModel->find($id);
        if (!$transaksi) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Transaksi dengan ID $id tidak ditemukan.");
        }

        $this->transaksiModel->update($id, [
            'tanggal_transaksi'   => $this->request->getPost('tanggal_transaksi'),
            'deskripsi_transaksi' => $this->request->getPost('deskripsi_transaksi'),
            'kode_akun_debet'     => $this->request->getPost('kode_akun_debet'),
            'kode_akun_kredit'    => $this->request->getPost('kode_akun_kredit'),
            'jumlah_nominal'      => str_replace(['Rp', '.', ' '], '', $this->request->getPost('jumlah_nominal')),
        ]);

        session()->setFlashdata('pesan', 'Transaksi berhasil diperbarui.');
        return redirect()->to('/transaksi');
    }

    public function hapus(int $id)
    {
        $transaksi = $this->transaksiModel->find($id);
        if (!$transaksi) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Transaksi dengan ID $id tidak ditemukan.");
        }

        $this->transaksiModel->delete($id);
        session()->setFlashdata('pesan', 'Transaksi berhasil dihapus.');
        return redirect()->to('/transaksi');
    }
}