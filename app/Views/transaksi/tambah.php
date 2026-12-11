<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $akun = $akun ?? []; ?>

<div class="content-header d-flex flex-wrap align-items-start justify-content-between gap-3">
    <div>
        <div class="content-title">Input Transaksi</div>
        <p class="content-subtitle">Tambahkan transaksi keuangan baru dengan pasangan debet dan kredit yang seimbang.</p>
    </div>
    <div>
        <a href="<?= base_url('transaksi') ?>" class="btn btn-outline-secondary rounded-pill px-4 bg-white shadow-sm">
            <i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger shadow-sm border-0 rounded-4">
        <div class="fw-bold mb-2">Periksa kembali isian berikut:</div>
        <ul class="mb-0 ps-3">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="section-card bg-white h-100">
            <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1">Form Transaksi Baru</h5>
                    <p class="text-muted small mb-0">Lengkapi tanggal, deskripsi, akun, dan nominal transaksi.</p>
                </div>
                <span class="badge rounded-pill bg-light text-secondary border px-3 py-2">Wajib seimbang</span>
            </div>

            <div class="p-4">
                <form action="<?= base_url('transaksi/simpan') ?>" method="post" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold">Tanggal Transaksi</label>
                        <input type="date" class="form-control rounded-4" name="tanggal_transaksi" value="<?= esc(old('tanggal_transaksi', date('Y-m-d'))) ?>" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label text-muted small fw-semibold">Deskripsi Transaksi</label>
                        <textarea class="form-control rounded-4" name="deskripsi_transaksi" rows="3" placeholder="Masukkan deskripsi transaksi..." required><?= esc(old('deskripsi_transaksi')) ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-success small fw-semibold"><i class="fa-solid fa-arrow-up me-2"></i>Akun Debet</label>
                        <select class="form-select rounded-4 border-success-subtle" name="kode_akun_debet" required>
                            <option value="">Pilih Akun Debet</option>
                            <?php foreach ($akun as $item) : ?>
                                <option value="<?= esc($item['kode_akun']) ?>" <?= old('kode_akun_debet') == $item['kode_akun'] ? 'selected' : '' ?>>
                                    <?= esc($item['kode_akun']) ?> - <?= esc($item['nama_akun']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text text-muted">Akun yang bertambah di sisi debet.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-danger small fw-semibold"><i class="fa-solid fa-arrow-down me-2"></i>Akun Kredit</label>
                        <select class="form-select rounded-4 border-danger-subtle" name="kode_akun_kredit" required>
                            <option value="">Pilih Akun Kredit</option>
                            <?php foreach ($akun as $item) : ?>
                                <option value="<?= esc($item['kode_akun']) ?>" <?= old('kode_akun_kredit') == $item['kode_akun'] ? 'selected' : '' ?>>
                                    <?= esc($item['kode_akun']) ?> - <?= esc($item['nama_akun']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text text-muted">Akun lawan transaksi di sisi kredit.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold">Jumlah Nominal (Rp)</label>
                        <input type="number" class="form-control form-control-lg rounded-4 text-end fw-bold text-primary" name="jumlah_nominal" placeholder="0" value="<?= esc(old('jumlah_nominal')) ?>" required>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                        <a href="<?= base_url('transaksi') ?>" class="btn btn-light border rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="d-grid gap-3 h-100">
            <div class="info-card bg-white p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-4 text-white flex-shrink-0" style="width: 48px; height: 48px; background: linear-gradient(135deg, #2458e8 0%, #60a5fa 100%);">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <div>
                        <div class="text-uppercase text-muted fw-bold small">Panduan</div>
                        <div class="fw-bold text-dark">Debet dan kredit harus seimbang</div>
                        <div class="text-muted small">Masukkan nominal yang sama pada satu transaksi.</div>
                    </div>
                </div>
            </div>

            <div class="info-card bg-white p-3">
                <div class="fw-bold mb-2">Tips Input Cepat</div>
                <div class="text-muted small mb-2">1. Pilih tanggal transaksi terlebih dahulu.</div>
                <div class="text-muted small mb-2">2. Isi deskripsi agar mudah ditelusuri di jurnal.</div>
                <div class="text-muted small mb-2">3. Pastikan akun debet dan kredit sesuai jenis transaksi.</div>
                <div class="text-muted small">4. Gunakan nominal dalam rupiah tanpa pemisah manual.</div>
            </div>

            <div class="info-card bg-white p-3">
                <div class="fw-bold mb-2">Status Form</div>
                <div class="text-success fw-bold"><i class="fa-solid fa-circle-check me-1"></i>Siap disimpan</div>
                <div class="text-muted small mt-1">Setelah disimpan, transaksi langsung masuk ke daftar dan jurnal.</div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
