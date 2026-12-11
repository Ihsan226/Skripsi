<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $akun = $akun ?? []; ?>

<div class="content-header d-flex flex-wrap align-items-start justify-content-between gap-3">
    <div>
        <div class="content-title">Edit Transaksi</div>
        <p class="content-subtitle">Perbarui data transaksi yang sudah tercatat dalam jurnal.</p>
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
                    <h5 class="fw-bold mb-1">Form Edit Transaksi <span class="text-muted fw-normal">#<?= esc($transaksi['id_transaksi']) ?></span></h5>
                    <p class="text-muted small mb-0">Ubah data transaksi yang diperlukan, lalu simpan.</p>
                </div>
                <span class="badge rounded-pill bg-warning-subtle text-warning border px-3 py-2">Mode Edit</span>
            </div>

            <div class="p-4">
                <form action="<?= base_url('transaksi/update/' . $transaksi['id_transaksi']) ?>" method="post" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold">Tanggal Transaksi</label>
                        <input type="date" class="form-control rounded-4" name="tanggal_transaksi"
                               value="<?= esc(old('tanggal_transaksi', $transaksi['tanggal_transaksi'])) ?>" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label text-muted small fw-semibold">Deskripsi Transaksi</label>
                        <textarea class="form-control rounded-4" name="deskripsi_transaksi" rows="3"
                                  placeholder="Masukkan deskripsi transaksi..." required><?= esc(old('deskripsi_transaksi', $transaksi['deskripsi_transaksi'])) ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-success small fw-semibold">
                            <i class="fa-solid fa-arrow-up me-2"></i>Akun Debet
                        </label>
                        <select class="form-select rounded-4 border-success-subtle" name="kode_akun_debet" required>
                            <option value="">Pilih Akun Debet</option>
                            <?php foreach ($akun as $item): ?>
                                <option value="<?= esc($item['kode_akun']) ?>"
                                    <?= (old('kode_akun_debet', $transaksi['kode_akun_debet']) == $item['kode_akun']) ? 'selected' : '' ?>>
                                    <?= esc($item['kode_akun']) ?> - <?= esc($item['nama_akun']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text text-muted">Akun yang bertambah di sisi debet.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-danger small fw-semibold">
                            <i class="fa-solid fa-arrow-down me-2"></i>Akun Kredit
                        </label>
                        <select class="form-select rounded-4 border-danger-subtle" name="kode_akun_kredit" required>
                            <option value="">Pilih Akun Kredit</option>
                            <?php foreach ($akun as $item): ?>
                                <option value="<?= esc($item['kode_akun']) ?>"
                                    <?= (old('kode_akun_kredit', $transaksi['kode_akun_kredit']) == $item['kode_akun']) ? 'selected' : '' ?>>
                                    <?= esc($item['kode_akun']) ?> - <?= esc($item['nama_akun']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text text-muted">Akun lawan transaksi di sisi kredit.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold">Jumlah Nominal (Rp)</label>
                        <input type="number" class="form-control form-control-lg rounded-4 text-end fw-bold text-primary"
                               name="jumlah_nominal" placeholder="0"
                               value="<?= esc(old('jumlah_nominal', (int) $transaksi['jumlah_nominal'])) ?>" required>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                        <a href="<?= base_url('transaksi/lihat/' . $transaksi['id_transaksi']) ?>" class="btn btn-light border rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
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
                    <div class="d-flex align-items-center justify-content-center rounded-4 text-white flex-shrink-0"
                         style="width: 48px; height: 48px; background: linear-gradient(135deg, #f59e0b 0%, #fb7185 100%);">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div>
                        <div class="text-uppercase text-muted fw-bold small">Perhatian</div>
                        <div class="fw-bold text-dark">Perubahan langsung tersimpan</div>
                        <div class="text-muted small">Data lama akan digantikan setelah klik simpan.</div>
                    </div>
                </div>
            </div>

            <div class="info-card bg-white p-3">
                <div class="fw-bold mb-2">Data Saat Ini</div>
                <div class="text-muted small mb-1">ID: <span class="text-dark fw-semibold">#<?= esc($transaksi['id_transaksi']) ?></span></div>
                <div class="text-muted small mb-1">Tanggal: <span class="text-dark fw-semibold"><?= esc(date('d/m/Y', strtotime($transaksi['tanggal_transaksi']))) ?></span></div>
                <div class="text-muted small">Nominal: <span class="text-primary fw-semibold">Rp <?= esc(number_format($transaksi['jumlah_nominal'], 0, ',', '.')) ?></span></div>
            </div>

            <div class="info-card bg-white p-3">
                <div class="fw-bold mb-2">Aksi Lainnya</div>
                <div class="d-grid gap-2">
                    <a href="<?= base_url('transaksi/lihat/' . $transaksi['id_transaksi']) ?>" class="btn btn-outline-info btn-sm rounded-pill">
                        <i class="fa-regular fa-eye me-1"></i>Lihat Detail
                    </a>
                    <a href="<?= base_url('transaksi/hapus/' . $transaksi['id_transaksi']) ?>"
                       class="btn btn-outline-danger btn-sm rounded-pill"
                       onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                        <i class="fa-regular fa-trash-can me-1"></i>Hapus Transaksi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
