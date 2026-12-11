<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<?php $akun = $akun ?? ['kode_akun'=>'','nama_akun'=>'','tipe_akun'=>'']; ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold"><i class="fas fa-edit text-primary me-2"></i> Edit Akun</h4>
            <a href="<?= base_url('akun') ?>" class="btn btn-light border shadow-sm rounded-pill"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
        </div>
    </div>

    <div class="col-lg-10 mx-auto">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">

                <?php $errors = session()->getFlashdata('errors') ?? []; if (! empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $e): ?>
                                <li><?= esc($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('akun/update/' . $akun['kode_akun']) ?>" method="post">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label text-muted small"># Kode Akun</label>
                            <input type="text" class="form-control" name="kode_akun" placeholder="Contoh: 1100, 2100, 3100" value="<?= esc(old('kode_akun', $akun['kode_akun'])) ?>" readonly>
                            <div class="form-text text-muted">Contoh: 1100 (Kas), 2100 (Utang Usaha), 3100 (Modal)</div>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label text-muted small">Tipe Akun</label>
                            <?php $selectedType = old('tipe_akun', $akun['tipe_akun']); ?>
                            <select class="form-select" name="tipe_akun" required>
                                <option value="">-- Pilih Tipe Akun --</option>
                                <option value="Aktiva Lancar" <?= $selectedType == 'Aktiva Lancar' ? 'selected' : '' ?>>Aktiva Lancar</option>
                                <option value="Aktiva Tetap" <?= $selectedType == 'Aktiva Tetap' ? 'selected' : '' ?>>Aktiva Tetap</option>
                                <option value="Kewajiban Lancar" <?= $selectedType == 'Kewajiban Lancar' ? 'selected' : '' ?>>Kewajiban Lancar</option>
                                <option value="Kewajiban Jangka Panjang" <?= $selectedType == 'Kewajiban Jangka Panjang' ? 'selected' : '' ?>>Kewajiban Jangka Panjang</option>
                                <option value="Modal" <?= $selectedType == 'Modal' ? 'selected' : '' ?>>Modal</option>
                                <option value="Pendapatan" <?= $selectedType == 'Pendapatan' ? 'selected' : '' ?>>Pendapatan</option>
                                <option value="Beban" <?= $selectedType == 'Beban' ? 'selected' : '' ?>>Beban</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-muted small">Nama Akun</label>
                            <input type="text" class="form-control" name="nama_akun" placeholder="Masukkan nama akun" value="<?= esc(old('nama_akun', $akun['nama_akun'])) ?>" required>
                            <div class="form-text text-muted">Nama akun harus jelas dan deskriptif</div>
                        </div>

                        <div class="col-12">
                            <div class="card border-0 bg-light p-3 mt-2">
                                <strong class="small">Panduan Kode Akun</strong>
                                <div class="row mt-2 small">
                                    <div class="col-sm-6">
                                        <div>1xxx: Aktiva Lancar</div>
                                        <div>2xxx: Aktiva Tetap</div>
                                        <div>3xxx: Kewajiban Lancar</div>
                                        <div>4xxx: Kewajiban Jangka Panjang</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div>5xxx: Modal</div>
                                        <div>6xxx: Pendapatan</div>
                                        <div>7xxx: Beban Operasional</div>
                                        <div>8xxx: Beban Non-Operasional</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 d-flex align-items-center justify-content-between mt-3">
                            <a href="<?= base_url('akun') ?>" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill"><i class="fas fa-save me-2"></i> Simpan Perubahan</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>