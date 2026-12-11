<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$bukuBesar = $buku_besar ?? ['akun_list' => [], 'akun_terpilih' => null, 'jurnal' => [], 'saldo_akhir' => 0, 'saldo_akhir_sisi' => 'debet', 'total_debet' => 0, 'total_kredit' => 0];
$akunTerpilih = is_array($bukuBesar['akun_terpilih']) ? $bukuBesar['akun_terpilih'] : null;
$filters = $filters ?? ['tanggal_awal' => '', 'tanggal_akhir' => ''];
$jumlahAkun = count($bukuBesar['akun_list']);

// Posisi saldo akhir akun yang sedang dilihat
$saldoAkhir     = (float) ($bukuBesar['saldo_akhir'] ?? 0);
$saldoAkhirSisi = $bukuBesar['saldo_akhir_sisi'] ?? 'debet';
$isDebet        = strtolower($saldoAkhirSisi) === 'debet';
?>

<!-- PDF Tip -->
<div id="pdfTip" class="d-none">
    <i class="fa-solid fa-circle-info me-2"></i>Di dialog cetak, pilih <strong>"Save as PDF"</strong> sebagai printer.
</div>

<div id="printArea">

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4 no-print">
    <div>
        <h3 class="fw-bold mb-1"><?= $akunTerpilih ? 'Buku Besar' : 'Jurnal Umum' ?></h3>
        <p class="text-muted mb-0"><?= $akunTerpilih ? 'Ringkasan mutasi transaksi per akun' : 'Seluruh catatan mutasi transaksi' ?></p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?php
        $exportQuery = http_build_query(array_filter([
            'akun'          => $akunTerpilih ? $akunTerpilih['kode_akun'] : '',
            'tanggal_awal'  => $filters['tanggal_awal'] ?? '',
            'tanggal_akhir' => $filters['tanggal_akhir'] ?? '',
        ]));
        ?>
        <a href="<?= base_url('export/bukubesar/pdf') . ($exportQuery ? '?' . $exportQuery : '') ?>" class="btn btn-outline-danger rounded-pill px-4">
            <i class="fa-regular fa-file-pdf me-2"></i>Export PDF
        </a>
        <a href="<?= base_url('export/bukubesar/excel') . ($exportQuery ? '?' . $exportQuery : '') ?>" class="btn btn-outline-success rounded-pill px-4">
            <i class="fa-regular fa-file-excel me-2"></i>Export Excel
        </a>
        <button onclick="window.print()" class="btn btn-outline-info rounded-pill px-4">
            <i class="fa-solid fa-print me-2"></i>Print
        </button>
    </div>
</div>

<div class="print-header d-none">
    <h4 class="fw-bold mb-1"><?= $akunTerpilih ? 'Buku Besar' : 'Jurnal Umum' ?> — Dimsum Yummyy</h4>
    <p class="text-muted mb-3"><?= $akunTerpilih ? 'Ringkasan mutasi transaksi per akun' : 'Seluruh catatan mutasi transaksi' ?></p>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4 no-print">
    <div class="card-body p-4">
        <form method="get" class="row g-3 align-items-end">
            <div class="col-lg-4 col-md-6">
                <label class="form-label fw-semibold">Pilih Akun</label>
                <select name="akun" class="form-select rounded-3" onchange="this.form.submit()">
                    <option value="">Semua Akun</option>
                    <?php foreach ($bukuBesar['akun_list'] as $akun): ?>
                        <option value="<?= esc($akun['kode_akun']) ?>" <?= $akunTerpilih && (string) $akunTerpilih['kode_akun'] === (string) $akun['kode_akun'] ? 'selected' : '' ?>>
                            <?= esc($akun['kode_akun']) ?> - <?= esc($akun['nama_akun']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold">Dari Tanggal</label>
                <input type="date" name="tanggal_awal" class="form-control rounded-3" value="<?= esc($filters['tanggal_awal'] ?? '') ?>">
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold">Sampai Tanggal</label>
                <input type="date" name="tanggal_akhir" class="form-control rounded-3" value="<?= esc($filters['tanggal_akhir'] ?? '') ?>">
            </div>
            <div class="col-lg-2 col-md-6 d-grid">
                <button class="btn btn-outline-primary rounded-3"><i class="fa-solid fa-magnifying-glass me-2"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body text-center py-4">
                <div class="text-muted fw-semibold">Total Akun</div>
                <div class="display-6 fw-bold mt-2 text-primary"><?= $jumlahAkun ?></div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body text-center py-4">
                <div class="text-success fw-semibold">Total Debet</div>
                <div class="h3 fw-bold mt-3 text-success">Rp <?= number_format($bukuBesar['total_debet'], 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body text-center py-4">
                <div class="text-danger fw-semibold">Total Kredit</div>
                <div class="h3 fw-bold mt-3 text-danger">Rp <?= number_format($bukuBesar['total_kredit'], 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
    <?php if (empty($bukuBesar['is_grouped'])): ?>
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body text-center py-4">
                <div class="text-muted fw-semibold">Posisi Saldo</div>
                <div class="mt-3">
                    <?php if ($saldoAkhir == 0): ?>
                        <span class="badge rounded-pill px-3 py-2 bg-secondary">
                            <i class="fa-solid fa-minus me-1"></i>Saldo Nol
                        </span>
                    <?php elseif ($isDebet): ?>
                        <span class="badge rounded-pill px-3 py-2 bg-success">
                            <i class="fa-solid fa-arrow-up me-1"></i>Saldo Normal: Debet
                        </span>
                    <?php else: ?>
                        <span class="badge rounded-pill px-3 py-2 bg-danger">
                            <i class="fa-solid fa-arrow-down me-1"></i>Saldo Normal: Kredit
                        </span>
                    <?php endif; ?>
                </div>
                <div class="mt-2 small text-muted">
                    Rp <?= number_format($saldoAkhir, 0, ',', '.') ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php if (!empty($bukuBesar['is_grouped'])): ?>
    <?php if (empty($bukuBesar['grouped_data'])): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body text-center py-5 text-muted">
                Belum ada transaksi pada periode ini.
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($bukuBesar['grouped_data'] as $group): ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4 page-break-inside-avoid">
                <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3 border-bottom">
                    <div>
                        <h5 class="fw-bold mb-1"><?= esc($group['akun']['nama_akun']) ?></h5>
                        <div class="text-muted small">Kode Akun: <?= esc($group['akun']['kode_akun']) ?> | Tipe: <?= esc($group['akun']['tipe_akun']) ?></div>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted">Saldo Akhir</div>
                        <div class="h5 fw-bold text-success mb-0">Rp <?= number_format($group['saldo_akhir'], 0, ',', '.') ?> <span class="small text-muted"><?= $group['saldo_akhir_sisi'] === 'kredit' ? '(Kredit)' : '(Debet)' ?></span></div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 px-4 py-3">Tanggal</th>
                                    <th class="border-0 py-3">No. Ref</th>
                                    <th class="border-0 py-3">Deskripsi</th>
                                    <th class="border-0 py-3 text-end">Debet (Rp)</th>
                                    <th class="border-0 py-3 text-end">Kredit (Rp)</th>
                                    <th class="border-0 py-3 text-end px-4">Saldo (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($group['jurnal'])): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($group['jurnal'] as $item): ?>
                                    <tr>
                                        <td class="px-4 text-muted small fw-bold"><?= date('d/m/Y', strtotime($item['tanggal_transaksi'])) ?></td>
                                        <td><span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2">AUTO</span></td>
                                        <td><?= esc($item['deskripsi_transaksi']) ?></td>
                                        <td class="text-end text-success fw-bold"><?= $item['debet'] > 0 ? number_format($item['debet'], 0, ',', '.') : '-' ?></td>
                                        <td class="text-end text-danger fw-bold"><?= $item['kredit'] > 0 ? number_format($item['kredit'], 0, ',', '.') : '-' ?></td>
                                        <td class="text-end px-4 fw-bold">
                                            Rp <?= number_format($item['saldo'], 0, ',', '.') ?>
                                            <span class="badge bg-light text-secondary ms-2"><?= ucfirst($item['saldo_sisi']) ?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                            <tfoot class="bg-light fw-bold">
                                <tr>
                                    <td colspan="3" class="text-end py-3">TOTAL</td>
                                    <td class="text-end text-success py-3">Rp <?= number_format($group['total_debet'], 0, ',', '.') ?></td>
                                    <td class="text-end text-danger py-3">Rp <?= number_format($group['total_kredit'], 0, ',', '.') ?></td>
                                    <td class="text-end py-3 px-4">Rp <?= number_format($group['saldo_akhir'], 0, ',', '.') ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
<?php else: ?>
    <?php if ($akunTerpilih): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold mb-1"><?= esc($akunTerpilih['nama_akun']) ?></h5>
                    <div class="text-muted small">Kode Akun: <?= esc($akunTerpilih['kode_akun']) ?> | Tipe: <?= esc($akunTerpilih['tipe_akun']) ?></div>
                </div>
                <div class="text-end">
                    <div class="small text-muted">Saldo Akhir</div>
                    <div class="h4 fw-bold text-success mb-0">Rp <?= number_format($bukuBesar['saldo_akhir'], 0, ',', '.') ?> <span class="small text-muted"><?= $bukuBesar['saldo_akhir_sisi'] === 'kredit' ? '(Kredit)' : '(Debet)' ?></span></div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 px-4 py-3">Tanggal</th>
                            <th class="border-0 py-3">No. Ref</th>
                            <th class="border-0 py-3">Deskripsi</th>
                            <th class="border-0 py-3 text-end">Debet (Rp)</th>
                            <th class="border-0 py-3 text-end">Kredit (Rp)</th>
                            <th class="border-0 py-3 text-end px-4">Saldo (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($bukuBesar['jurnal'])): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada transaksi pada periode ini.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($bukuBesar['jurnal'] as $item): ?>
                            <tr>
                                <td class="px-4 text-muted small fw-bold"><?= date('d/m/Y', strtotime($item['tanggal_transaksi'])) ?></td>
                                <td><span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2">AUTO</span></td>
                                <td><?= esc($item['deskripsi_transaksi']) ?></td>
                                <td class="text-end text-success fw-bold"><?= $item['debet'] > 0 ? number_format($item['debet'], 0, ',', '.') : '-' ?></td>
                                <td class="text-end text-danger fw-bold"><?= $item['kredit'] > 0 ? number_format($item['kredit'], 0, ',', '.') : '-' ?></td>
                                <td class="text-end px-4 fw-bold">
                                    Rp <?= number_format($item['saldo'], 0, ',', '.') ?>
                                    <span class="badge bg-light text-secondary ms-2"><?= ucfirst($item['saldo_sisi']) ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <tfoot class="bg-light fw-bold">
                        <tr>
                            <td colspan="3" class="text-end py-3">TOTAL</td>
                            <td class="text-end text-success py-3">Rp <?= number_format($bukuBesar['total_debet'], 0, ',', '.') ?></td>
                            <td class="text-end text-danger py-3">Rp <?= number_format($bukuBesar['total_kredit'], 0, ',', '.') ?></td>
                            <td class="text-end py-3 px-4">Rp <?= number_format($bukuBesar['saldo_akhir'], 0, ',', '.') ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

</div><!-- /#printArea -->
<?= $this->endSection() ?>