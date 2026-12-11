<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Dimsum Yummyy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { border-radius: 20px; overflow: hidden; max-width: 900px; width: 100%; box-shadow: 0 15px 30px rgba(0,0,0,0.2); }
        .bg-login-image { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 40px; text-align: center; }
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
        }
        .notif-btn-success {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .notif-btn-error {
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
            <button class="notif-btn <?= $isSuccess ? 'notif-btn-success' : 'notif-btn-error' ?>" onclick="document.getElementById('notifOverlay').style.display='none'">OK</button>
        </div>
    </div>
<?php endif; ?>

<div class="container">
    <div class="card border-0 login-card mx-auto">
        <div class="row g-0">
            <div class="col-md-6 bg-white p-5">
                <div class="text-center mb-4">
                    <div class="bg-primary text-white d-inline-block rounded p-2 mb-3"><i class="fas fa-calculator fa-2x"></i></div>
                    <h3 class="fw-bold">Login</h3>
                    <p class="text-muted small">Selamat datang kembali! Masuk ke akun Anda.</p>
                </div>

                <form action="<?= base_url('auth/proses_login') ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label small text-muted">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                            <input type="text" class="form-control bg-light border-start-0" name="username" placeholder="Masukkan username Anda" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small text-muted">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" class="form-control bg-light border-start-0" name="password" placeholder="Masukkan password Anda" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="background-color: #667eea; border: none;">
                        <i class="fas fa-sign-in-alt me-2"></i> Masuk Sekarang
                    </button>
                </form>
                
                <div class="text-center mt-4">
                    <p class="small">Belum punya akun? <a href="<?= base_url('auth/register') ?>" class="text-decoration-none fw-bold">Daftar sekarang</a></p>
                </div>
            </div>

            <div class="col-md-6 bg-login-image d-none d-md-flex">
                <i class="fas fa-chart-line fa-5x mb-4"></i>
                <h2 class="fw-bold">Dimsum Yummyy</h2>
                <p>Kelola keuangan usaha dimsum Anda dengan mudah dan efisien.<br>Laporan lengkap, akurat, dan real-time.</p>
            </div>
        </div>
    </div>
</div>



</body>
</html>