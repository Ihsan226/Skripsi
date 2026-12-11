<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Dimsum Yummyy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            padding: 20px 0;
        }
        .register-card { 
            border-radius: 20px; 
            overflow: hidden; 
            max-width: 900px; 
            width: 100%; 
            box-shadow: 0 15px 30px rgba(0,0,0,0.2); 
        }
        .bg-register-image { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            color: white; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            align-items: center; 
            padding: 40px; 
            text-align: center; 
        }
        .notif-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.45);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .notif-box {
            background: #fff;
            border-radius: 16px;
            padding: 40px 36px 30px;
            text-align: center;
            max-width: 380px;
            width: 90%;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }
        .notif-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            font-size: 28px;
        }
        .notif-icon-success {
            background: #e8f5e9;
            color: #28a745;
        }
        .notif-icon-error {
            background: #fdecea;
            color: #dc3545;
        }
        .notif-title {
            font-weight: 700;
            font-size: 20px;
            margin-bottom: 8px;
            color: #2d2d2d;
        }
        .notif-msg {
            color: #666;
            font-size: 14px;
            margin-bottom: 24px;
            line-height: 1.5;
        }
        .notif-btn {
            border: none;
            border-radius: 10px;
            padding: 10px 40px;
            font-weight: 600;
            font-size: 15px;
            color: #fff;
            cursor: pointer;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body>

<?php if (session()->getFlashdata('msg')): ?>
    <?php 
        $msg = session()->getFlashdata('msg');
        $isSuccess = strpos($msg, 'Berhasil') !== false;
    ?>
    <div class="notif-overlay" id="notifOverlay">
        <div class="notif-box">
            <div class="notif-icon <?= $isSuccess ? 'notif-icon-success' : 'notif-icon-error' ?>">
                <i class="fas <?= $isSuccess ? 'fa-check' : 'fa-times' ?>"></i>
            </div>
            <div class="notif-title"><?= $isSuccess ? 'Berhasil!' : 'Gagal!' ?></div>
            <div class="notif-msg"><?= $msg ?></div>
            <button class="notif-btn" onclick="document.getElementById('notifOverlay').style.display='none'">OK</button>
        </div>
    </div>
<?php endif; ?>

<div class="container">
    <div class="card border-0 register-card mx-auto">
        <div class="row g-0">
            <div class="col-md-6 bg-white p-5">
                <div class="text-center mb-4">
                    <div class="bg-primary text-white d-inline-block rounded p-2 mb-3">
                        <i class="fas fa-calculator fa-2x"></i>
                    </div>
                    <h3 class="fw-bold">Daftar Akun</h3>
                    <p class="text-muted small">Buat akun baru untuk mengakses Dimsum Yummyy</p>
                </div>

                <form action="<?= base_url('auth/proses_register') ?>" method="post">
                    <?php
                    $regErrors  = session()->getFlashdata('errors')    ?? [];
                    $oldInput   = session()->getFlashdata('old_input') ?? [];
                    ?>
                    <?php if (! empty($regErrors)): ?>
                        <div class="alert alert-danger rounded-3 py-2 px-3 mb-3" style="font-size:13px;">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($regErrors as $err): ?>
                                    <li><?= esc($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">Nama Depan</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                <input type="text" class="form-control bg-light border-start-0" name="nama_depan"
                                       placeholder="Nama depan"
                                       value="<?= esc($oldInput['nama_depan'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted">Nama Belakang</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                <input type="text" class="form-control bg-light border-start-0" name="nama_belakang"
                                       placeholder="Nama belakang"
                                       value="<?= esc($oldInput['nama_belakang'] ?? '') ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-muted">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-at text-muted"></i></span>
                            <input type="text" class="form-control bg-light border-start-0" name="username"
                                   placeholder="Pilih username unik"
                                   value="<?= esc($oldInput['username'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-muted">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                            <input type="email" class="form-control bg-light border-start-0" name="email"
                                   placeholder="email@example.com"
                                   value="<?= esc($oldInput['email'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small text-muted">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" class="form-control bg-light border-start-0" name="password"
                                   placeholder="Buat password yang kuat" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="background-color: #667eea; border: none;">
                        <i class="fas fa-user-plus me-2"></i> Daftar Sekarang
                    </button>
                </form>
                
                <div class="text-center mt-4">
                    <p class="small">Sudah punya akun? <a href="<?= base_url('auth/login') ?>" class="text-decoration-none fw-bold">Masuk di sini</a></p>
                </div>
            </div>

            <div class="col-md-6 bg-register-image d-none d-md-flex">
                <i class="fas fa-shield-check fa-5x mb-4"></i>
                <h2 class="fw-bold">Akses sistem manajemen Dimsum Yummy</h2>
                <p>Mulai kelola keuangan bisnis dengan sistem yang aman, mudah, dan terpercaya.</p>
            </div>
        </div>
    </div>
</div>



</body>
</html>