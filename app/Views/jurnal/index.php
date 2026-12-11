<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$jurnalData = $jurnal ?? [];
$filters = $filters ?? ['tanggal_awal' => '', 'tanggal_akhir' => '', 'search' => ''];
$seimbang = $seimbang ?? true;
$totalDebet = $total_debet ?? 0;
$totalKredit = $total_kredit ?? 0;
$jumlahTransaksi = count($jurnalData);
?>

<!-- PDF Tip -->
<div id="pdfTip" class="d-none">
    <i class="fa-solid fa-circle-info me-2"></i>Di dialog cetak, pilih <strong>"Save as PDF"</strong> sebagai printer.
</div>

<div id="printArea">

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4 no-print">
    <div>
        <h3 class="fw-bold mb-1">Jurnal Umum</h3>
        <p class="text-muted mb-0">Catatan transaksi keuangan secara kronologis</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?php
        $exportQuery = http_build_query(array_filter([
            'tanggal_awal'  => $filters['tanggal_awal'] ?? '',
            'tanggal_akhir' => $filters['tanggal_akhir'] ?? '',
            'search'        => $filters['search'] ?? '',
        ]));
        ?>
        <a href="<?= base_url('export/jurnal/pdf') . ($exportQuery ? '?' . $exportQuery : '') ?>" class="btn btn-outline-danger rounded-pill px-4">
            <i class="fa-regular fa-file-pdf me-2"></i>PDF
        </a>
        <a href="<?= base_url('export/jurnal/excel') . ($exportQuery ? '?' . $exportQuery : '') ?>" class="btn btn-outline-success rounded-pill px-4">
            <i class="fa-regular fa-file-excel me-2"></i>Excel
        </a>
        <button onclick="window.print()" class="btn btn-outline-info rounded-pill px-4">
            <i class="fa-solid fa-print me-2"></i>Print
        </button>
    </div>
</div>

<!-- Judul hanya tampil saat print/PDF -->
<div class="print-header d-none">
    <h4 class="fw-bold mb-1">Jurnal Umum — Dimsum Yummyy</h4>
    <p class="text-muted mb-3">Catatan transaksi keuangan secara kronologis</p>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4 no-print">
    <div class="card-body p-4 p-lg-4">
        <form method="get" class="row g-3 align-items-end">
            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold">Dari Tanggal</label>
                <input type="date" class="form-control rounded-3" name="tanggal_awal" value="<?= esc($filters['tanggal_awal'] ?? '') ?>">
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold">Sampai Tanggal</label>
                <input type="date" class="form-control rounded-3" name="tanggal_akhir" value="<?= esc($filters['tanggal_akhir'] ?? '') ?>">
            </div>
            <div class="col-lg-4 col-md-8">
                <label class="form-label fw-semibold">Cari Deskripsi</label>
                <input type="text" class="form-control rounded-3" name="search" placeholder="Cari dalam deskripsi..." value="<?= esc($filters['search'] ?? '') ?>">
            </div>
            <div class="col-lg-2 col-md-4 d-grid gap-2">
                <button class="btn btn-outline-primary rounded-3"><i class="fa-solid fa-magnifying-glass me-2"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body text-center py-4">
                <div class="text-primary fw-semibold">Total Transaksi</div>
                <div class="display-6 fw-bold mt-2"><?= $jumlahTransaksi ?></div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body text-center py-4">
                <div class="text-success fw-semibold">Total Debet</div>
                <div class="h3 fw-bold mt-3 text-success">Rp <?= number_format($totalDebet, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body text-center py-4">
                <div class="text-danger fw-semibold">Total Kredit</div>
                <div class="h3 fw-bold mt-3 text-danger">Rp <?= number_format($totalKredit, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body text-center py-4">
                <div class="text-muted fw-semibold">Status</div>
                <div class="mt-3">
                    <span class="badge rounded-pill px-3 py-2 <?= $seimbang ? 'bg-success' : 'bg-danger' ?>">
                        <i class="fa-solid fa-circle-check me-1"></i><?= $seimbang ? 'Seimbang' : 'Tidak Seimbang' ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="border-0 px-4 py-3">Tanggal</th>
                        <th class="border-0 py-3">No. Ref</th>
                        <th class="border-0 py-3">Deskripsi</th>
                        <th class="border-0 py-3">Akun</th>
                        <th class="border-0 py-3 text-end">Debet (Rp)</th>
                        <th class="border-0 py-3 text-end px-4">Kredit (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($jurnalData)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Belum ada transaksi yang masuk ke jurnal.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($jurnalData as $j) : ?>
                        <tr>
                            <td class="px-4 fw-bold text-muted" rowspan="2"><?= date('d/m/Y', strtotime($j['tanggal_transaksi'])) ?></td>
                            <td class="fw-semibold" rowspan="2"><span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2">AUTO-<?= esc($j['id_transaksi']) ?></span></td>
                            <td class="fw-bold" rowspan="2">
                                <?= esc($j['deskripsi_transaksi']) ?>
                            </td>
                            <td><i class="fas fa-arrow-up text-success small me-2"></i> <?= esc($j['kode_akun_debet']) ?> - <?= esc($j['nama_akun_debet']) ?></td>
                            <td class="text-end text-success fw-bold"><?= number_format($j['jumlah_nominal'], 0, ',', '.') ?></td>
                            <td class="text-end px-4">-</td>
                        </tr>
                        <tr class="border-bottom">
                            <td class="ps-4"><i class="fas fa-arrow-down text-danger small me-2"></i> <?= esc($j['kode_akun_kredit']) ?> - <?= esc($j['nama_akun_kredit']) ?></td>
                            <td class="text-end">-</td>
                            <td class="text-end text-danger fw-bold px-4"><?= number_format($j['jumlah_nominal'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot class="bg-light fw-bold">
                    <tr>
                        <td colspan="4" class="text-end py-3">TOTAL KESELURUHAN:</td>
                        <td class="text-end text-success py-3">Rp <?= number_format($totalDebet, 0, ',', '.') ?></td>
                        <td class="text-end text-danger py-3 px-4">Rp <?= number_format($totalKredit, 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

</div><!-- /#printArea -->
<?= $this->endSection() ?>