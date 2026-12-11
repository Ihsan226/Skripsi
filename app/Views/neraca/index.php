<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$neraca = $neraca ?? ['akun' => [], 'total_debet' => 0, 'total_kredit' => 0, 'selisih' => 0, 'seimbang' => true];
$filters = $filters ?? ['tanggal_awal' => '', 'tanggal_akhir' => '', 'jenis_akun' => 'semua'];
$jenisAkun = $filters['jenis_akun'] ?? 'semua';

$ringkasan = [
    'aset' => 0,
    'kewajiban' => 0,
    'ekuitas' => 0,
    'pendapatan' => 0,
    'beban' => 0,
];

foreach ($neraca['akun'] as $akun) {
    $kategori = strtolower($akun['kategori'] ?? '');
    if (isset($ringkasan[$kategori])) {
        $ringkasan[$kategori] += (float) ($akun['saldo_nominal'] ?? 0);
    }
}
?>

<!-- PDF Tip -->
<div id="pdfTip" class="d-none">
    <i class="fa-solid fa-circle-info me-2"></i>Di dialog cetak, pilih <strong>"Save as PDF"</strong> sebagai printer.
</div>

<div id="printArea">

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4 no-print">
    <div>
        <h3 class="fw-bold mb-1">Neraca Saldo</h3>
        <p class="text-muted mb-0">Ringkasan saldo semua akun per periode</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?php
        $exportQuery = http_build_query(array_filter([
            'tanggal_awal'  => $filters['tanggal_awal'] ?? '',
            'tanggal_akhir' => $filters['tanggal_akhir'] ?? '',
            'jenis_akun'    => ($filters['jenis_akun'] ?? 'semua') !== 'semua' ? $filters['jenis_akun'] : '',
        ]));
        ?>
        <a href="<?= base_url('export/neraca/pdf') . ($exportQuery ? '?' . $exportQuery : '') ?>" class="btn btn-outline-danger rounded-pill px-4">
            <i class="fa-regular fa-file-pdf me-2"></i>Export PDF
        </a>
        <a href="<?= base_url('export/neraca/excel') . ($exportQuery ? '?' . $exportQuery : '') ?>" class="btn btn-outline-success rounded-pill px-4">
            <i class="fa-regular fa-file-excel me-2"></i>Export Excel
        </a>
        <button onclick="printLaporan('<?= base_url('export/neraca/print') . ($exportQuery ? '?' . $exportQuery : '') ?>')" class="btn btn-outline-info rounded-pill px-4">
            <i class="fa-solid fa-print me-2"></i>Print
        </button>
    </div>
</div>

<div class="print-header d-none">
    <h4 class="fw-bold mb-1">Neraca Saldo — Dimsum Yummyy</h4>
    <p class="text-muted mb-3">Ringkasan saldo semua akun per periode</p>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <form method="get" class="row g-3 align-items-end">
            <div class="col-lg-4 col-md-6">
                <label class="form-label fw-semibold">Dari Tanggal</label>
                <input type="date" class="form-control rounded-3" name="tanggal_awal" value="<?= esc($filters['tanggal_awal'] ?? '') ?>">
            </div>
            <div class="col-lg-4 col-md-6">
                <label class="form-label fw-semibold">Sampai Tanggal</label>
                <input type="date" class="form-control rounded-3" name="tanggal_akhir" value="<?= esc($filters['tanggal_akhir'] ?? '') ?>">
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold">Jenis Akun</label>
                <select class="form-select rounded-3" name="jenis_akun">
                    <option value="semua" <?= $jenisAkun === 'semua' ? 'selected' : '' ?>>Semua Jenis</option>
                    <option value="aset" <?= $jenisAkun === 'aset' ? 'selected' : '' ?>>Aset</option>
                    <option value="kewajiban" <?= $jenisAkun === 'kewajiban' ? 'selected' : '' ?>>Kewajiban</option>
                    <option value="ekuitas" <?= $jenisAkun === 'ekuitas' ? 'selected' : '' ?>>Ekuitas</option>
                    <option value="pendapatan" <?= $jenisAkun === 'pendapatan' ? 'selected' : '' ?>>Pendapatan</option>
                    <option value="beban" <?= $jenisAkun === 'beban' ? 'selected' : '' ?>>Beban</option>
                </select>
            </div>
            <div class="col-lg-1 col-md-6 d-grid">
                <button class="btn btn-outline-primary rounded-3"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="border-0 px-4 py-3">No.</th>
                        <th class="border-0 py-3">Kode Akun</th>
                        <th class="border-0 py-3">Akun</th>
                        <th class="border-0 py-3 text-end">Debet (Rp)</th>
                        <th class="border-0 py-3 text-end px-4">Kredit (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($neraca['akun'])): ?>
                        <tr>
                            <td colspan="5" class="px-4 text-muted small py-4 text-center">Belum ada data akun atau transaksi untuk dihitung.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($neraca['akun'] as $index => $akun): ?>
                        <tr>
                            <td class="px-4 fw-semibold text-muted"><?= $index + 1 ?></td>
                            <td><span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2"><?= esc($akun['kode_akun']) ?></span></td>
                            <td class="fw-semibold">
                                <?= esc($akun['nama_akun']) ?>
                                <div class="small text-muted"><?= esc($akun['tipe_akun']) ?></div>
                            </td>
                            <td class="text-end text-success fw-bold"><?= $akun['saldo_debet'] > 0 ? number_format($akun['saldo_debet'], 0, ',', '.') : '-' ?></td>
                            <td class="text-end text-danger fw-bold px-4"><?= $akun['saldo_kredit'] > 0 ? number_format($akun['saldo_kredit'], 0, ',', '.') : '-' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot class="bg-light fw-bold">
                    <tr>
                        <td colspan="3" class="text-end py-3">TOTAL KESELURUHAN:</td>
                        <td class="text-end text-success py-3">Rp <?= number_format($neraca['total_debet'], 0, ',', '.') ?></td>
                        <td class="text-end text-danger py-3 px-4">Rp <?= number_format($neraca['total_kredit'], 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end py-2 text-muted">STATUS NERACA:</td>
                        <td colspan="2" class="text-end py-2 px-4">
                            <span class="badge rounded-pill px-3 py-2 <?= $neraca['seimbang'] ? 'bg-success' : 'bg-danger' ?>">
                                <i class="fa-solid fa-circle-check me-1"></i><?= $neraca['seimbang'] ? 'Seimbang' : 'Tidak Seimbang' ?>
                            </span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Ringkasan per Jenis Akun</h6>
                <div class="row g-3 text-center">
                    <div class="col-md-6">
                        <div class="p-3 rounded-4 bg-light border h-100">
                            <div class="text-success fw-semibold">Aset</div>
                            <div class="h4 fw-bold mt-2">Rp <?= number_format($ringkasan['aset'], 0, ',', '.') ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-4 bg-light border h-100">
                            <div class="text-danger fw-semibold">Kewajiban</div>
                            <div class="h4 fw-bold mt-2">Rp <?= number_format($ringkasan['kewajiban'], 0, ',', '.') ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-light border h-100">
                            <div class="text-primary fw-semibold">Modal</div>
                            <div class="h5 fw-bold mt-2">Rp <?= number_format($ringkasan['ekuitas'], 0, ',', '.') ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-light border h-100">
                            <div class="text-info fw-semibold">Pendapatan</div>
                            <div class="h5 fw-bold mt-2">Rp <?= number_format($ringkasan['pendapatan'], 0, ',', '.') ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-light border h-100">
                            <div class="text-warning fw-semibold">Beban</div>
                            <div class="h5 fw-bold mt-2">Rp <?= number_format($ringkasan['beban'], 0, ',', '.') ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Verifikasi Akuntansi</h6>
                <div class="mb-3 p-3 rounded-4 bg-light border">
                    Persamaan Dasar: <strong>Aset = Kewajiban + Modal + (Pendapatan - Beban)</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Aset</span>
                    <span class="fw-bold text-success">Rp <?= number_format($ringkasan['aset'], 0, ',', '.') ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Kewajiban + Modal + (Pendapatan - Beban)</span>
                    <span class="fw-bold text-danger">Rp <?= number_format(($ringkasan['kewajiban'] + $ringkasan['ekuitas'] + ($ringkasan['pendapatan'] - $ringkasan['beban'])), 0, ',', '.') ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Laba (Rugi) Periode</span>
                    <span class="fw-bold text-primary">Rp <?= number_format(($ringkasan['pendapatan'] - $ringkasan['beban']), 0, ',', '.') ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <strong>Status:</strong>
                    <span class="badge rounded-pill px-3 py-2 <?= $neraca['seimbang'] ? 'bg-success' : 'bg-danger' ?>">
                        <i class="fa-solid fa-circle-check me-1"></i><?= $neraca['seimbang'] ? 'Valid' : 'Perlu Dicek' ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

</div><!-- /#printArea -->
<?= $this->endSection() ?>