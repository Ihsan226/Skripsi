<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$akun = $akun ?? [];
$totalAkun = count($akun);
$typeCounts = [];
foreach ($akun as $item) {
    $type = $item['tipe_akun'] ?? 'Lainnya';
    $typeCounts[$type] = ($typeCounts[$type] ?? 0) + 1;
}
$topTypes = array_slice($typeCounts, 0, 3, true);
?>

<div class="content-header d-flex flex-wrap align-items-start justify-content-between gap-3">
    <div>
        <div class="content-title">Daftar Akun</div>
        <p class="content-subtitle">Kelola chart of accounts yang dipakai di sistem akuntansi.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('akun/tambah') ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="fa-solid fa-plus me-2"></i>Tambah Akun
        </a>
        <a href="<?= base_url('export/akun/pdf') ?>" class="btn btn-outline-danger rounded-pill px-4 shadow-sm">
            <i class="fa-regular fa-file-pdf me-2"></i>PDF
        </a>
        <a href="<?= base_url('export/akun/excel') ?>" class="btn btn-outline-success rounded-pill px-4 shadow-sm">
            <i class="fa-regular fa-file-excel me-2"></i>Excel
        </a>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i><?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-4" role="alert">
        <i class="fa-solid fa-circle-xmark me-2"></i><?= esc(session()->getFlashdata('error')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-xl-4 col-md-6">
        <div class="info-card bg-white p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-4 text-white flex-shrink-0" style="width: 48px; height: 48px; background: linear-gradient(135deg, #2458e8 0%, #60a5fa 100%);">
                    <i class="fa-solid fa-list"></i>
                </div>
                <div>
                    <div class="text-uppercase text-muted fw-bold small">Total Akun</div>
                    <div class="fs-4 fw-bold text-dark mb-0"><?= esc($totalAkun) ?></div>
                    <div class="text-muted small">Chart of accounts aktif</div>
                </div>
            </div>
        </div>
    </div>
    <?php foreach ($topTypes as $label => $value): ?>
        <div class="col-xl-4 col-md-6">
            <div class="info-card bg-white p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-4 text-white flex-shrink-0" style="width: 48px; height: 48px; background: linear-gradient(135deg, #0ea5a4 0%, #22c55e 100%);">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <div class="text-uppercase text-muted fw-bold small"><?= esc($label) ?></div>
                        <div class="fs-4 fw-bold text-success mb-0"><?= esc($value) ?></div>
                        <div class="text-muted small">Klasifikasi terdaftar</div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="section-card bg-white">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 px-4 py-3 border-bottom">
        <div>
            <h4 class="fw-bold mb-1">Daftar Akun</h4>
            <p class="text-muted small mb-0">Tabel akun dengan aksi lihat, edit, dan hapus.</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge rounded-pill bg-light text-secondary border px-3 py-2"><?= esc($totalAkun) ?> akun terdaftar</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 soft-table">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">No</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th class="text-center pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($akun)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="fa-regular fa-folder-open fa-3x mb-3 opacity-25"></i>
                            <div>Belum ada akun yang terdaftar.</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($akun as $index => $item): ?>
                        <tr>
                            <td class="ps-4 fw-semibold text-secondary"><?= $index + 1 ?></td>
                            <td><span class="badge rounded-pill text-bg-primary-subtle text-primary px-3 py-2"><?= esc($item['kode_akun']) ?></span></td>
                            <td class="fw-semibold text-dark"><?= esc($item['nama_akun']) ?></td>
                            <td>
                                <span class="badge rounded-pill text-bg-light text-secondary border px-3 py-2"><?= esc($item['tipe_akun']) ?></span>
                            </td>
                            <td class="pe-4">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="<?= base_url('akun/lihat/' . $item['kode_akun']) ?>" class="btn btn-outline-secondary btn-sm rounded-3" title="Lihat">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('akun/edit/' . $item['kode_akun']) ?>" class="btn btn-outline-primary btn-sm rounded-3" title="Edit">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <a href="<?= base_url('akun/hapus/' . $item['kode_akun']) ?>" class="btn btn-outline-danger btn-sm rounded-3" title="Hapus" onclick="return confirm('Yakin hapus akun <?= esc($item['nama_akun']) ?>?')">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
