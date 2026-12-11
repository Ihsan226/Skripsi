<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$formatRupiah = static fn (float|int $value): string => 'Rp ' . number_format((float) $value, 0, ',', '.');
?>

<div class="content-header d-flex flex-wrap align-items-start justify-content-between gap-3">
    <div>
        <div class="content-title">Detail Transaksi</div>
        <p class="content-subtitle">Informasi lengkap transaksi yang tercatat dalam jurnal.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('transaksi') ?>" class="btn btn-outline-secondary rounded-pill px-4 bg-white shadow-sm">
            <i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Daftar
        </a>
        <a href="<?= base_url('transaksi/edit/' . $transaksi['id_transaksi']) ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="fa-regular fa-pen-to-square me-2"></i>Edit Transaksi
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="section-card bg-white">
            <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                <h5 class="fw-bold mb-0">Informasi Transaksi</h5>
                <span class="badge rounded-pill bg-success-subtle text-success border px-3 py-2">
                    <i class="fa-solid fa-circle-check me-1"></i>Tercatat
                </span>
            </div>
            <div class="p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="text-muted small fw-semibold mb-1">ID Transaksi</div>
                        <div class="fw-bold text-dark">#<?= esc($transaksi['id_transaksi']) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small fw-semibold mb-1">Tanggal Transaksi</div>
                        <div class="fw-bold text-dark">
                            <?= esc(date('d F Y', strtotime($transaksi['tanggal_transaksi']))) ?>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted small fw-semibold mb-1">Deskripsi</div>
                        <div class="fw-semibold text-dark"><?= esc($transaksi['deskripsi_transaksi']) ?></div>
                    </div>
                    <div class="col-12">
                        <hr class="my-1">
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small fw-semibold mb-2">
                            <i class="fa-solid fa-arrow-up text-success me-1"></i>Akun Debet
                        </div>
                        <div class="p-3 rounded-4 border border-success-subtle bg-success-subtle">
                            <div class="fw-bold text-success fs-6"><?= esc($transaksi['kode_akun_debet']) ?></div>
                            <div class="text-dark"><?= esc($akunDebet['nama_akun'] ?? '-') ?></div>
                            <div class="text-muted small"><?= esc($akunDebet['tipe_akun'] ?? '') ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small fw-semibold mb-2">
                            <i class="fa-solid fa-arrow-down text-danger me-1"></i>Akun Kredit
                        </div>
                        <div class="p-3 rounded-4 border border-danger-subtle bg-danger-subtle">
                            <div class="fw-bold text-danger fs-6"><?= esc($transaksi['kode_akun_kredit']) ?></div>
                            <div class="text-dark"><?= esc($akunKredit['nama_akun'] ?? '-') ?></div>
                            <div class="text-muted small"><?= esc($akunKredit['tipe_akun'] ?? '') ?></div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted small fw-semibold mb-1">Jumlah Nominal</div>
                        <div class="fs-3 fw-bold text-primary"><?= esc($formatRupiah($transaksi['jumlah_nominal'])) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="d-grid gap-3">
            <div class="info-card bg-white p-4">
                <div class="fw-bold mb-3">Aksi Lainnya</div>
                <div class="d-grid gap-2">
                    <a href="<?= base_url('transaksi/edit/' . $transaksi['id_transaksi']) ?>" class="btn btn-outline-primary rounded-pill">
                        <i class="fa-regular fa-pen-to-square me-2"></i>Edit Transaksi
                    </a>
                    <a href="<?= base_url('transaksi/hapus/' . $transaksi['id_transaksi']) ?>"
                       class="btn btn-outline-danger rounded-pill"
                       onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                        <i class="fa-regular fa-trash-can me-2"></i>Hapus Transaksi
                    </a>
                    <a href="<?= base_url('transaksi') ?>" class="btn btn-light border rounded-pill">
                        <i class="fa-solid fa-list me-2"></i>Semua Transaksi
                    </a>
                </div>
            </div>

            <div class="info-card bg-white p-4">
                <div class="fw-bold mb-2">Persamaan Akuntansi</div>
                <div class="text-muted small">
                    Debet dan kredit dalam transaksi ini masing-masing sebesar
                    <span class="fw-bold text-dark"><?= esc($formatRupiah($transaksi['jumlah_nominal'])) ?></span>
                    — keduanya seimbang.
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
