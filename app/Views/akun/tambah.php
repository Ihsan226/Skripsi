<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold"><i class="fas fa-plus-circle text-primary me-2"></i> Tambah Akun Baru</h4>
            <a href="<?= base_url('akun') ?>" class="btn btn-light border shadow-sm rounded-pill"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
        </div>
    </div>

    <div class="col-lg-10 mx-auto">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="<?= base_url('akun/simpan') ?>" method="post">
                    <?php $errors = session()->getFlashdata('errors') ?? [];
                    if (! empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $e): ?>
                                    <li><?= esc($e) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label text-muted small"># Kode Akun</label>
                            <input type="text" class="form-control" name="kode_akun" placeholder="Contoh: 1100, 2100, 3100" value="<?= old('kode_akun') ?>" required autofocus>
                            <div class="form-text text-muted">Contoh: 1100 (Kas), 2100 (Utang Usaha), 3100 (Modal)</div>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label text-muted small">Tipe Akun</label>
                            <select class="form-select" name="tipe_akun" required>
                                <option value="">-- Pilih Tipe Akun --</option>
                                <option value="Aktiva Lancar" <?= old('tipe_akun') == 'Aktiva Lancar' ? 'selected' : '' ?>>Aktiva Lancar</option>
                                <option value="Aktiva Tetap" <?= old('tipe_akun') == 'Aktiva Tetap' ? 'selected' : '' ?>>Aktiva Tetap</option>
                                <option value="Kewajiban Lancar" <?= old('tipe_akun') == 'Kewajiban Lancar' ? 'selected' : '' ?>>Kewajiban Lancar</option>
                                <option value="Kewajiban Jangka Panjang" <?= old('tipe_akun') == 'Kewajiban Jangka Panjang' ? 'selected' : '' ?>>Kewajiban Jangka Panjang</option>
                                <option value="Modal" <?= old('tipe_akun') == 'Modal' ? 'selected' : '' ?>>Modal</option>
                                <option value="Pendapatan" <?= old('tipe_akun') == 'Pendapatan' ? 'selected' : '' ?>>Pendapatan</option>
                                <option value="Beban" <?= old('tipe_akun') == 'Beban' ? 'selected' : '' ?>>Beban</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-muted small">Nama Akun</label>
                            <input type="text" class="form-control" name="nama_akun" placeholder="Masukkan nama akun" value="<?= old('nama_akun') ?>" required>
                            <div class="form-text text-muted">Nama akun harus jelas dan deskriptif</div>
                        </div>

                        <div class="col-12">
                            <div class="card border-0 bg-light p-3 mt-2">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Panduan Kode Akun</strong>
                                        <ul class="mb-0 mt-2" style="list-style:none;padding-left:0;">
                                            <li>1xxx: Aktiva Lancar</li>
                                            <li>2xxx: Aktiva Tetap</li>
                                            <li>3xxx: Kewajiban Lancar</li>
                                            <li>4xxx: Kewajiban Jangka Panjang</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="mb-0 mt-4" style="list-style:none;padding-left:0;">
                                            <li>5xxx: Modal</li>
                                            <li>6xxx: Pendapatan</li>
                                            <li>7xxx: Beban Operasional</li>
                                            <li>8xxx: Beban Non-Operasional</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 d-flex align-items-center justify-content-between mt-3">
                            <a href="<?= base_url('akun') ?>" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill"><i class="fas fa-save me-2"></i> Simpan Akun</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>