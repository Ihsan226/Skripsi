<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $akun = $akun ?? ['kode_akun'=>'','nama_akun'=>'','tipe_akun'=>'']; ?>
<div class="card p-4 shadow-sm border-0">
    <h5 class="fw-bold mb-3">Detail Akun: <?= esc($akun['kode_akun']) ?></h5>

    <dl class="row">
        <dt class="col-sm-3">Kode Akun</dt>
        <dd class="col-sm-9"><?= esc($akun['kode_akun']) ?></dd>

        <dt class="col-sm-3">Nama Akun</dt>
        <dd class="col-sm-9"><?= esc($akun['nama_akun']) ?></dd>

        <dt class="col-sm-3">Tipe Akun</dt>
        <dd class="col-sm-9"><?= esc($akun['tipe_akun']) ?></dd>
    </dl>

    <div class="mt-3">
        <a href="<?= base_url('akun') ?>" class="btn btn-secondary">Kembali</a>
        <a href="<?= base_url('akun/edit/' . $akun['kode_akun']) ?>" class="btn btn-primary ms-2">Edit</a>
    </div>
</div>

<?= $this->endSection() ?>
