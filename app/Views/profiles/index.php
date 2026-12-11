<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$user = $user ?? [];
$fullName = trim(($user['nama_depan'] ?? '') . ' ' . ($user['nama_belakang'] ?? ''));
$photoName = $user['foto_profile'] ?? '';
$photoUrl = $photoName !== '' ? base_url('uploads/profiles/' . $photoName) : 'https://ui-avatars.com/api/?name=' . urlencode($fullName ?: 'User') . '&background=2458e8&color=fff&bold=true&rounded=true&size=256';
$joinedLabel = '16 Jul 2025';
?>

<div class="content-header d-flex flex-wrap align-items-start justify-content-between gap-3">
    <div>
        <div class="content-title"><i class="fa-regular fa-circle-user text-primary me-2"></i>Profil Pengguna</div>
        <p class="content-subtitle">Kelola informasi profil dan foto profil Anda.</p>
    </div>
    <div>
        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-4 bg-white shadow-sm">
            <i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Dashboard
        </a>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i><?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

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
    <div class="col-lg-4">
        <div class="section-card bg-white h-100 p-4 text-center">
            <img src="<?= esc($photoUrl) ?>" alt="Foto Profil" class="rounded-circle mb-3 border border-4 border-white shadow" style="width: 150px; height: 150px; object-fit: cover;">
            <h4 class="fw-bold mb-1"><?= esc($fullName ?: 'Pengguna') ?></h4>
            <div class="text-muted mb-2"><?= esc($user['email'] ?? '-') ?></div>

            <hr class="my-4">

            <div class="text-start">
                <div class="fw-bold mb-2">Ringkasan Akun</div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Username</span>
                    <span class="fw-semibold"><?= esc($user['username'] ?? '-') ?></span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Email</span>
                    <span class="fw-semibold text-truncate ms-3" style="max-width: 180px;"><?= esc($user['email'] ?? '-') ?></span>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted">Status</span>
                    <span class="badge rounded-pill text-bg-success px-3 py-2">Aktif</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="section-card bg-white">
            <div class="d-flex align-items-center gap-2 px-4 py-3 border-bottom">
                <i class="fa-regular fa-pen-to-square text-primary"></i>
                <h5 class="mb-0 fw-bold">Edit Profil</h5>
            </div>
            <div class="p-4">
                <form action="<?= base_url('profiles/update') ?>" method="post" enctype="multipart/form-data" class="row g-3">
                    <div class="col-12">
                        <div class="fw-semibold text-dark mb-2">Informasi Dasar</div>
                        <hr class="mt-0">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold"><i class="fa-regular fa-user me-2"></i>Nama Depan</label>
                        <input type="text" class="form-control rounded-4" name="nama_depan" value="<?= esc(old('nama_depan', $user['nama_depan'] ?? '')) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold"><i class="fa-regular fa-user me-2"></i>Nama Belakang</label>
                        <input type="text" class="form-control rounded-4" name="nama_belakang" value="<?= esc(old('nama_belakang', $user['nama_belakang'] ?? '')) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold"><i class="fa-regular fa-at me-2"></i>Username</label>
                        <input type="text" class="form-control rounded-4" name="username" value="<?= esc(old('username', $user['username'] ?? '')) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold"><i class="fa-regular fa-envelope me-2"></i>Email</label>
                        <input type="email" class="form-control rounded-4" name="email" value="<?= esc(old('email', $user['email'] ?? '')) ?>" required>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2 pt-3">
                        <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                            <i class="fa-regular fa-circle-check me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
