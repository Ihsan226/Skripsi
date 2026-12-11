<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dimsum Yummyy - Sistem Pencatatan Keuangan' ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <!-- App CSS -->
    <link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
    <style>
        @media print {
            body { background: #fff !important; }
            #appSidebar, .sidebar-backdrop, .topbar, header, .navbar, #page-loader, #scrollTopBtn, .no-print, form, .btn { display: none !important; }
            .main-content { margin-left: 0 !important; padding: 0 !important; width: 100% !important; }
            .card, .section-card, .app-card { 
                border: none !important; 
                box-shadow: none !important; 
                page-break-inside: auto !important; 
                break-inside: auto !important; 
            }
            .print-header { display: block !important; }
            .table-responsive { overflow: visible !important; }
        }
    </style>
</head>
<body>

    <!-- Progress loader bar (below topbar) -->
    <div id="page-loader" class="page-loader"></div>

    <!-- Sidebar backdrop (mobile) -->
    <div id="sidebarBackdrop" class="sidebar-backdrop" style="display:none;"></div>

    <!-- Scroll to top button -->
    <button id="scrollTopBtn" title="Kembali ke atas" aria-label="Scroll ke atas">
        <i class="fa-solid fa-chevron-up"></i>
    </button>

    <?= $this->include('layout/topbar') ?>
    <?= $this->include('layout/sidebar') ?>

    <div class="main-content">
        <div class="container-fluid px-0">
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SheetJS untuk Export Excel -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <!-- Export utility -->
    <script src="<?= base_url('js/export.js') ?>"></script>
    <!-- App JS -->
    <script src="<?= base_url('js/app.js') ?>"></script>

    <!-- Ghost Print Iframe -->
    <iframe id="ghostPrintFrame" style="display:none;"></iframe>
    <script>
        function printLaporan(url) {
            const iframe = document.getElementById('ghostPrintFrame');
            iframe.onload = function() {
                iframe.contentWindow.focus();
                iframe.contentWindow.print();
            };
            iframe.src = url;
        }
    </script>
</body>
</html>
