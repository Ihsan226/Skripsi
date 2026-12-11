<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$laporan = $laporan ?? [];
$filters = $filters ?? ['tanggal_awal' => '', 'tanggal_akhir' => ''];
$jenisLaporan = $jenis_laporan ?? 'semua';
$tabAktif = in_array($jenisLaporan, ['neraca', 'labarugi', 'aruskas', 'analisis'], true) ? $jenisLaporan : 'neraca';
$tabAktif = $tabAktif === 'labarugi' ? 'labarugi' : $tabAktif;
$tabAktif = $tabAktif === 'aruskas' ? 'aruskas' : $tabAktif;
$tabAktif = $tabAktif === 'analisis' ? 'analisis' : $tabAktif;
?>

<style>
@media print {
    /* 1. Sembunyikan navigasi tab (ul.nav-tabs) */
    #laporanTab {
        display: none !important;
    }

    /* 2. Hapus format box-shadow & padding pada container tab */
    #laporanTabContent {
        box-shadow: none !important;
        padding: 0 !important;
        background: transparent !important;
    }

    /* 3. Paksa seluruh tab-pane menjadi terlihat (display block) dan bersusun ke bawah */
    .tab-content > .tab-pane {
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
        height: auto !important;
        margin-bottom: 40px !important; /* Jarak antar laporan bersusun */
        border-bottom: 2px dashed #cbd5e1; /* Opsional: garis pemisah antar laporan */
        padding-bottom: 20px;
    }
    
    /* Hilangkan garis putus-putus pada elemen terakhir */
    .tab-content > .tab-pane:last-child {
        border-bottom: none;
        margin-bottom: 0 !important;
    }
    
    /* 4. Sembunyikan tab Analisis saat dicetak */
    #analisis {
        display: none !important;
    }
}
</style>

<!-- PDF Tip -->
<div id="pdfTip" class="d-none">
    <i class="fa-solid fa-circle-info me-2"></i>Di dialog cetak, pilih <strong>"Save as PDF"</strong> sebagai printer.
</div>

<div id="printArea">

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4 no-print">
    <div>
        <h3 class="fw-bold mb-1">Laporan Keuangan</h3>
        <p class="text-muted mb-0">Analisis keuangan lengkap perusahaan</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?php
        $exportQuery = http_build_query(array_filter([
            'tanggal_awal'  => $filters['tanggal_awal'] ?? '',
            'tanggal_akhir' => $filters['tanggal_akhir'] ?? '',
        ]));
        ?>
        <a href="<?= base_url('export/laporan/pdf') . ($exportQuery ? '?' . $exportQuery : '') ?>" class="btn btn-outline-danger rounded-pill px-4">
            <i class="fa-regular fa-file-pdf me-2"></i>Export PDF
        </a>
        <a href="<?= base_url('export/laporan/excel') . ($exportQuery ? '?' . $exportQuery : '') ?>" class="btn btn-outline-success rounded-pill px-4">
            <i class="fa-regular fa-file-excel me-2"></i>Export Excel
        </a>
        <button onclick="window.print()" class="btn btn-outline-info rounded-pill px-4">
            <i class="fa-solid fa-print me-2"></i>Print
        </button>
    </div>
</div>

<div class="print-header d-none">
    <h4 class="fw-bold mb-1">Laporan Keuangan — Dimsum Yummyy</h4>
    <p class="text-muted mb-3">Analisis keuangan lengkap perusahaan</p>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4 no-print">
    <div class="card-body p-4">
        <form method="get" class="row g-3 align-items-end">
            <div class="col-lg-4 col-md-6">
                <label class="form-label fw-semibold">Dari Tanggal</label>
                <input type="date" class="form-control rounded-3" name="tanggal_awal" value="<?= esc($filters['tanggal_awal'] ?? '') ?>">
            </div>
            <div class="col-lg-4 col-md-6">
                <label class="form-label fw-semibold">Sampai Tanggal</label>
                <input type="date" class="form-control rounded-3" name="tanggal_akhir" value="<?= esc($filters['tanggal_akhir'] ?? '') ?>">
            </div>
            <div class="col-lg-2 col-md-6">
                <label class="form-label fw-semibold">Jenis Laporan</label>
                <select class="form-select rounded-3" name="jenis_laporan">
                    <option value="semua" <?= $jenisLaporan === 'semua' ? 'selected' : '' ?>>Semua</option>
                    <option value="neraca" <?= $jenisLaporan === 'neraca' ? 'selected' : '' ?>>Neraca</option>
                    <option value="labarugi" <?= $jenisLaporan === 'labarugi' ? 'selected' : '' ?>>Laba Rugi</option>
                    <option value="aruskas" <?= $jenisLaporan === 'aruskas' ? 'selected' : '' ?>>Arus Kas</option>
                    <option value="analisis" <?= $jenisLaporan === 'analisis' ? 'selected' : '' ?>>Analisis</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-6 d-grid">
                <button class="btn btn-outline-primary rounded-3"><i class="fa-solid fa-magnifying-glass me-2"></i>Generate</button>
            </div>
        </form>
    </div>
</div>

<ul class="nav nav-tabs mb-4" id="laporanTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold <?= $tabAktif === 'neraca' ? 'active' : '' ?>" id="neraca-tab" data-bs-toggle="tab" data-bs-target="#neraca" type="button" role="tab"><i class="fas fa-balance-scale me-2"></i> Neraca</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold <?= $tabAktif === 'labarugi' ? 'active' : '' ?>" id="labarugi-tab" data-bs-toggle="tab" data-bs-target="#labarugi" type="button" role="tab"><i class="fas fa-chart-line me-2"></i> Laba Rugi</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold <?= $tabAktif === 'aruskas' ? 'active' : '' ?>" id="aruskas-tab" data-bs-toggle="tab" data-bs-target="#aruskas" type="button" role="tab"><i class="fas fa-money-bill-wave me-2"></i> Arus Kas</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold <?= $tabAktif === 'analisis' ? 'active' : '' ?>" id="analisis-tab" data-bs-toggle="tab" data-bs-target="#analisis" type="button" role="tab"><i class="fas fa-chart-pie me-2"></i> Analisis</button>
    </li>
</ul>

<div class="tab-content bg-white p-4 rounded-4 shadow-sm" id="laporanTabContent">
    <div class="tab-pane fade <?= $tabAktif === 'neraca' ? 'show active' : '' ?>" id="neraca" role="tabpanel">
        <?= view('laporan/neraca saldo', ['laporan' => $laporan]) ?>
    </div>

    <div class="tab-pane fade <?= $tabAktif === 'labarugi' ? 'show active' : '' ?>" id="labarugi" role="tabpanel">
        <?= view('laporan/laba rugi', ['laporan' => $laporan]) ?>
    </div>

    <div class="tab-pane fade <?= $tabAktif === 'aruskas' ? 'show active' : '' ?>" id="aruskas" role="tabpanel">
        <?= view('laporan/arus kas', ['laporan' => $laporan]) ?>
    </div>

    <div class="tab-pane fade <?= $tabAktif === 'analisis' ? 'show active' : '' ?>" id="analisis" role="tabpanel">
        <?= view('laporan/analisis', ['laporan' => $laporan]) ?>
    </div>
</div>

</div><!-- /#printArea -->
<?= $this->endSection() ?>