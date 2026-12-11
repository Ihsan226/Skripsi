<?php
namespace App\Controllers;
use App\Models\AkunModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Akun extends BaseController
{
    protected $akunModel;
    public function __construct() { 
        $this->akunModel = new AkunModel(); 
    }

    public function index() {
        $data = [
            'title' => 'Daftar Akun', 
            'akun'  => $this->akunModel->findAll()
        ];
        return view('akun/index', $data);
    }

    public function tambah()
    {
        $data = [
            'title' => 'Tambah Akun'
        ];

        return view('akun/tambah', $data);
    }

    public function simpan() {
        $rules = [
            'kode_akun' => 'required|is_unique[akun.kode_akun]|min_length[3]|max_length[20]',
            'nama_akun' => 'required|min_length[3]',
            'tipe_akun' => 'required',
        ];

        $messages = [
            'kode_akun' => [
                'is_unique' => 'Kode akun "{value}" sudah ada. Setiap akun harus memiliki kode yang unik.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $namaAkun  = trim($this->request->getPost('nama_akun'));
        $kodeAkun  = trim($this->request->getPost('kode_akun'));
        $tipeAkun  = $this->request->getPost('tipe_akun');

        // Cek duplikat nama akun secara case-insensitive
        $db = \Config\Database::connect();
        $namaSudahAda = $db->table('akun')
            ->where('LOWER(nama_akun) = ' . $db->escape(strtolower($namaAkun)), null, false)
            ->countAllResults();

        if ($namaSudahAda > 0) {
            return redirect()->back()->withInput()
                ->with('errors', [
                    'nama_akun' => "Nama akun \"{$namaAkun}\" sudah terdaftar. Gunakan nama yang berbeda.",
                ]);
        }

        $this->akunModel->save([
            'kode_akun' => $kodeAkun,
            'nama_akun' => $namaAkun,
            'tipe_akun' => $tipeAkun,
        ]);

        session()->setFlashdata('success', 'Akun berhasil disimpan.');
        return redirect()->to('/akun');
    }

    public function lihat($kode_akun)
    {
        $akun = $this->akunModel->find($kode_akun);
        if (! $akun) {
            throw new PageNotFoundException('Akun tidak ditemukan: ' . $kode_akun);
        }

        return view('akun/lihat', ['title' => 'Lihat Akun', 'akun' => $akun]);
    }

    public function edit($kode_akun)
    {
        $akun = $this->akunModel->find($kode_akun);
        if (! $akun) {
            throw new PageNotFoundException('Akun tidak ditemukan: ' . $kode_akun);
        }

        return view('akun/edit', ['title' => 'Edit Akun', 'akun' => $akun]);
    }

    public function update($kode_akun)
    {
        $rules = [
            'nama_akun' => 'required|min_length[3]',
            'tipe_akun' => 'required'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_akun' => $this->request->getPost('nama_akun'),
            'tipe_akun' => $this->request->getPost('tipe_akun')
        ];

        $this->akunModel->update($kode_akun, $data);
        session()->setFlashdata('success', 'Akun berhasil diperbarui.');
        return redirect()->to('/akun');
    }

    // METHOD HAPUS MENGGUNAKAN KODE_AKUN
    public function hapus($kode_akun) {
        // Cek apakah akun masih digunakan di tabel transaksi
        $db = \Config\Database::connect();
        $transaksiCount = $db->table('transaksi')
            ->groupStart()
                ->where('kode_akun_debet', $kode_akun)
                ->orWhere('kode_akun_kredit', $kode_akun)
            ->groupEnd()
            ->countAllResults();

        if ($transaksiCount > 0) {
            session()->setFlashdata('error', 'Akun tidak bisa dihapus karena masih digunakan di ' . $transaksiCount . ' transaksi.');
            return redirect()->to('/akun');
        }

        $this->akunModel->delete($kode_akun);
        session()->setFlashdata('success', 'Akun berhasil dihapus.');
        return redirect()->to('/akun');
    }
}