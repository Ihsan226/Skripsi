<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Laporan') ?> — Dimsum Yummyy</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
            color: #000; /* Use black for sharper printing */
            background: #fff;
            font-size: 10pt;
            line-height: 1.4;
        }

        .report-container {
            max-width: 210mm;
            margin: 0 auto;
            padding: 20mm 15mm;
        }

        /* ── Kop Surat ── */
        .kop-laporan {
            text-align: center;
            border-bottom: 3px solid #1f4acc;
            padding-bottom: 14px;
            margin-bottom: 24px;
        }
        .kop-nama {
            font-size: 22pt;
            font-weight: 800;
            color: #1f4acc;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .kop-subtitle {
            font-size: 9pt;
            color: #64748b;
            margin-top: 2px;
        }
        .kop-laporan-title {
            font-size: 14pt;
            font-weight: 700;
            color: #0f172a;
            margin-top: 14px;
        }
        .kop-meta {
            font-size: 9pt;
            color: #64748b;
            margin-top: 4px;
        }

        /* ── Info akun (Buku Besar) ── */
        .info-akun {
            margin-bottom: 10px;
            margin-top: 20px;
        }
        .info-akun h3 {
            font-size: 11pt;
            margin-bottom: 2px;
            font-weight: 700;
        }
        .info-akun p {
            font-size: 10pt;
            color: #333;
        }

        /* ── Tabel ── */
        table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10pt;
        }
        table, th, td {
            border: 1px solid #333;
        }
        thead th {
            background: #f1f5f9;
            color: #000;
            font-weight: 700;
            padding: 4px 6px;
            text-align: left;
            font-size: 9.5pt;
        }
        tbody td {
            padding: 4px 6px;
            vertical-align: top;
        }
        tbody tr:nth-child(even) {
            background: #f8faff;
        }
        tfoot td, tfoot th {
            padding: 4px 6px;
            font-weight: 700;
            background: #f1f5f9;
            color: #000;
        }

        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .text-success { color: #198754; }
        .text-danger { color: #dc3545; }
        .text-muted { color: #64748b; }
        .fw-bold { font-weight: 700; }
        .ps-4 { padding-left: 24px; }
        .small { font-size: 8.5pt; }

        .badge-status {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 9pt;
            font-weight: 700;
        }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-danger { background: #fee2e2; color: #991b1b; }

        /* ── Tombol Cetak (hanya tampil di browser, hilang saat print) ── */
        .print-actions {
            text-align: center;
            margin-bottom: 24px;
        }
        .btn-print {
            display: inline-block;
            padding: 10px 28px;
            background: #1f4acc;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 11pt;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            margin: 0 6px;
        }
        .btn-print:hover { background: #163ba3; }
        .btn-back {
            display: inline-block;
            padding: 10px 28px;
            background: #e2e8f0;
            color: #475569;
            border: none;
            border-radius: 8px;
            font-size: 11pt;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            margin: 0 6px;
        }
        .btn-back:hover { background: #cbd5e1; }

        /* ── Print Media ── */
        @media print {
            body { background: #fff; }
            .report-container { padding: 10mm 10mm; max-width: none; }
            .print-actions { display: none !important; }
            .kop-laporan { border-bottom-width: 2px; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; }
            thead { display: table-header-group; }
            tfoot { display: table-footer-group; }
        }

        @page {
            size: A4 portrait;
            margin: 12mm 10mm;
        }
    </style>
</head>
<body>
    <div class="report-container">

        <?= $this->include('export/kop_laporan') ?>

        <?= $this->renderSection('report_content') ?>
    </div>

    <?php if (!empty($auto_close)): ?>
    <script>
        window.addEventListener('load', function() {
            window.print();
        });
        
        window.addEventListener('afterprint', function() {
            window.close();
        });
        
        // Fallback for some browsers
        window.onafterprint = function() {
            window.close();
        };
    </script>
    <?php endif; ?>
</body>
</html>
