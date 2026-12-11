<?php
$laporan    = $laporan ?? [];
$aset       = (float) ($laporan['total_aset']       ?? 0);
$kewajiban  = (float) ($laporan['total_kewajiban']  ?? 0);
$ekuitas    = (float) ($laporan['total_ekuitas']    ?? 0);
$pendapatan = (float) ($laporan['total_pendapatan'] ?? 0);
$beban      = (float) ($laporan['total_beban']      ?? 0);
$labaBersih = (float) ($laporan['laba_bersih']      ?? 0);
$seimbang   = $laporan['seimbang'] ?? true;

$fmt = fn(float $v): string => 'Rp ' . number_format($v, 0, ',', '.');

// --- Rasio keuangan ---
$marginLaba      = $pendapatan > 0 ? round(($labaBersih / $pendapatan) * 100, 2) : 0;
$rasioLikuiditas = $kewajiban  > 0 ? round($aset / $kewajiban, 2) : null;
$rasioEkuitas    = ($kewajiban + $ekuitas) > 0
    ? round(($ekuitas / ($kewajiban + $ekuitas)) * 100, 2)
    : 100;
?>

<h5 class="fw-bold text-dark mb-4">Analisis Akuntansi</h5>

<!-- ── Summary cards ── -->
<div class="row g-3 mb-4">
    <?php
    $summaryCards = [
        ['label' => 'Aset',        'color' => 'text-success', 'value' => $aset],
        ['label' => 'Kewajiban',   'color' => 'text-danger',  'value' => $kewajiban],
        ['label' => 'Ekuitas',     'color' => 'text-primary', 'value' => $ekuitas],
        ['label' => 'Pendapatan',  'color' => 'text-info',    'value' => $pendapatan],
        ['label' => 'Beban',       'color' => 'text-warning', 'value' => $beban],
        ['label' => 'Laba Bersih', 'color' => 'text-dark',    'value' => $labaBersih,
         'bold_color' => 'text-success'],
    ];
    foreach ($summaryCards as $c): ?>
    <div class="col-md-4 col-lg-2">
        <div class="p-3 rounded-4 bg-light border h-100">
            <div class="<?= $c['color'] ?> fw-semibold small"><?= $c['label'] ?></div>
            <div class="fs-5 fw-bold <?= $c['bold_color'] ?? '' ?>"><?= $fmt($c['value']) ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- ── Persamaan & Verifikasi ── -->
<div class="row g-4 mb-5">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Persamaan Dasar</h6>
                <div class="mb-3 p-3 rounded-4 bg-light border small">
                    Aset = Kewajiban + Ekuitas + (Pendapatan - Beban)
                </div>
                <ul class="list-unstyled mb-0 small">
                    <li class="mb-2">Sisi kiri: <strong><?= $fmt($laporan['sisi_kiri'] ?? 0) ?></strong></li>
                    <li class="mb-2">Sisi kanan: <strong><?= $fmt($laporan['sisi_kanan'] ?? 0) ?></strong></li>
                    <li>Selisih:
                        <strong class="<?= $seimbang ? 'text-success' : 'text-danger' ?>">
                            <?= $fmt(abs($laporan['selisih'] ?? 0)) ?>
                        </strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Verifikasi Akuntansi</h6>
                <div class="d-flex justify-content-between mb-2">
                    <span>Status</span>
                    <span class="badge <?= $seimbang ? 'bg-success' : 'bg-danger' ?>">
                        <?= $seimbang ? 'Valid' : 'Tidak Valid' ?>
                    </span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Aset</span>
                    <span class="fw-semibold text-success"><?= $fmt($aset) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="small">Kewajiban + Ekuitas + (Pendapatan - Beban)</span>
                    <span class="fw-semibold text-danger"><?= $fmt($laporan['sisi_kanan'] ?? 0) ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Laba Bersih Periode</span>
                    <span class="fw-semibold text-primary"><?= $fmt($labaBersih) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ════════════════════════════════════════════════
     GRAFIK ANALISIS KEUANGAN
════════════════════════════════════════════════ -->
<div class="d-flex align-items-center gap-2 mb-4">
    <div class="rounded-3 d-flex align-items-center justify-content-center text-white"
         style="width:36px;height:36px;background:linear-gradient(135deg,#2f5be9,#2552d8);">
        <i class="fa-solid fa-chart-pie fa-sm"></i>
    </div>
    <div>
        <h5 class="fw-bold mb-0">Grafik Analisis Keuangan</h5>
        <p class="text-muted small mb-0">Profitabilitas, Likuiditas, dan Struktur Modal</p>
    </div>
</div>

<div class="row g-4 mb-4">

    <!-- ── 1. PROFITABILITAS ── -->
    <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="rounded-3 d-inline-flex align-items-center justify-content-center text-white"
                          style="width:30px;height:30px;background:linear-gradient(135deg,#10b981,#22c55e);">
                        <i class="fa-solid fa-percent fa-xs"></i>
                    </span>
                    <h6 class="fw-bold mb-0">Profitabilitas</h6>
                </div>
                <p class="text-muted small mb-3">Komposisi pendapatan, beban, dan laba bersih</p>

                <div style="position:relative;height:220px;">
                    <canvas id="chartProfit"></canvas>
                </div>

                <!-- Rasio -->
                <div class="mt-3 pt-3 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted">Margin Laba Bersih</span>
                        <span class="fw-bold <?= $marginLaba >= 0 ? 'text-success' : 'text-danger' ?>">
                            <?= $marginLaba ?>%
                        </span>
                    </div>
                    <div class="progress rounded-pill" style="height:8px;">
                        <div class="progress-bar bg-success rounded-pill"
                             style="width:<?= min(abs($marginLaba), 100) ?>%;"
                             role="progressbar"
                             aria-valuenow="<?= $marginLaba ?>"
                             aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="mt-2">
                        <span class="badge rounded-pill px-3 py-2
                            <?= $marginLaba >= 20 ? 'bg-success' : ($marginLaba >= 0 ? 'bg-warning text-dark' : 'bg-danger') ?>">
                            <?php
                            if ($marginLaba >= 20)       echo '✓ Margin Sehat';
                            elseif ($marginLaba >= 0)    echo '⚠ Margin Rendah';
                            else                         echo '✗ Merugi';
                            ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── 2. LIKUIDITAS ── -->
    <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="rounded-3 d-inline-flex align-items-center justify-content-center text-white"
                          style="width:30px;height:30px;background:linear-gradient(135deg,#2458e8,#60a5fa);">
                        <i class="fa-solid fa-droplet fa-xs"></i>
                    </span>
                    <h6 class="fw-bold mb-0">Likuiditas</h6>
                </div>
                <p class="text-muted small mb-3">Perbandingan aset terhadap kewajiban</p>

                <div style="position:relative;height:220px;">
                    <canvas id="chartLikuid"></canvas>
                </div>

                <!-- Current ratio -->
                <div class="mt-3 pt-3 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted">Current Ratio</span>
                        <span class="fw-bold text-primary">
                            <?= $rasioLikuiditas !== null ? $rasioLikuiditas . 'x' : '∞ (No Liabilities)' ?>
                        </span>
                    </div>
                    <?php if ($rasioLikuiditas !== null): ?>
                    <div class="progress rounded-pill" style="height:8px;">
                        <?php $barWidth = min(($rasioLikuiditas / 3) * 100, 100); ?>
                        <div class="progress-bar rounded-pill
                                    <?= $rasioLikuiditas >= 2 ? 'bg-success' : ($rasioLikuiditas >= 1 ? 'bg-warning' : 'bg-danger') ?>"
                             style="width:<?= $barWidth ?>%;"
                             role="progressbar"
                             aria-valuenow="<?= $barWidth ?>"
                             aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <?php endif; ?>
                    <div class="mt-2">
                        <span class="badge rounded-pill px-3 py-2
                            <?php
                            if ($rasioLikuiditas === null)       echo 'bg-success';
                            elseif ($rasioLikuiditas >= 2)       echo 'bg-success';
                            elseif ($rasioLikuiditas >= 1)       echo 'bg-warning text-dark';
                            else                                  echo 'bg-danger';
                            ?>">
                            <?php
                            if ($rasioLikuiditas === null)       echo '✓ Bebas Hutang';
                            elseif ($rasioLikuiditas >= 2)       echo '✓ Sangat Likuid';
                            elseif ($rasioLikuiditas >= 1)       echo '⚠ Cukup Likuid';
                            else                                  echo '✗ Kurang Likuid';
                            ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── 3. STRUKTUR MODAL ── -->
    <div class="col-lg-4 col-md-12">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="rounded-3 d-inline-flex align-items-center justify-content-center text-white"
                          style="width:30px;height:30px;background:linear-gradient(135deg,#f59e0b,#8b5cf6);">
                        <i class="fa-solid fa-building-columns fa-xs"></i>
                    </span>
                    <h6 class="fw-bold mb-0">Struktur Modal</h6>
                </div>
                <p class="text-muted small mb-3">Komposisi kewajiban, ekuitas, dan laba</p>

                <div style="position:relative;height:220px;">
                    <canvas id="chartModal"></canvas>
                </div>

                <!-- Equity ratio -->
                <div class="mt-3 pt-3 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted">Equity Ratio</span>
                        <span class="fw-bold text-warning"><?= $rasioEkuitas ?>%</span>
                    </div>
                    <div class="progress rounded-pill" style="height:8px;">
                        <div class="progress-bar rounded-pill"
                             style="width:<?= $rasioEkuitas ?>%;background:linear-gradient(90deg,#f59e0b,#8b5cf6);"
                             role="progressbar"
                             aria-valuenow="<?= $rasioEkuitas ?>"
                             aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="mt-2">
                        <span class="badge rounded-pill px-3 py-2
                            <?= $rasioEkuitas >= 50 ? 'bg-success' : ($rasioEkuitas >= 30 ? 'bg-warning text-dark' : 'bg-danger') ?>">
                            <?php
                            if ($rasioEkuitas >= 50)      echo '✓ Modal Kuat';
                            elseif ($rasioEkuitas >= 30)  echo '⚠ Modal Sedang';
                            else                          echo '✗ Leverage Tinggi';
                            ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Ringkasan Indikator ── -->
<div class="card border-0 shadow-sm rounded-4 mb-2">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="fa-solid fa-gauge-high me-2 text-primary"></i>Ringkasan Indikator Kesehatan Keuangan</h6>
        <div class="row g-3">
            <?php
            $indicators = [
                [
                    'icon'  => 'fa-chart-line',
                    'label' => 'Profitabilitas',
                    'value' => $marginLaba . '%',
                    'desc'  => 'Margin laba bersih terhadap pendapatan',
                    'color' => $marginLaba >= 20 ? '#10b981' : ($marginLaba >= 0 ? '#f59e0b' : '#ef4444'),
                    'status'=> $marginLaba >= 20 ? 'Baik' : ($marginLaba >= 0 ? 'Cukup' : 'Merugi'),
                ],
                [
                    'icon'  => 'fa-droplet',
                    'label' => 'Likuiditas',
                    'value' => $rasioLikuiditas !== null ? $rasioLikuiditas . 'x' : '∞',
                    'desc'  => 'Kemampuan bayar kewajiban jangka pendek',
                    'color' => ($rasioLikuiditas === null || $rasioLikuiditas >= 2) ? '#10b981' : ($rasioLikuiditas >= 1 ? '#f59e0b' : '#ef4444'),
                    'status'=> ($rasioLikuiditas === null || $rasioLikuiditas >= 2) ? 'Baik' : ($rasioLikuiditas >= 1 ? 'Cukup' : 'Rendah'),
                ],
                [
                    'icon'  => 'fa-building-columns',
                    'label' => 'Ekuitas / Modal',
                    'value' => $rasioEkuitas . '%',
                    'desc'  => 'Porsi modal sendiri dalam total pendanaan',
                    'color' => $rasioEkuitas >= 50 ? '#10b981' : ($rasioEkuitas >= 30 ? '#f59e0b' : '#ef4444'),
                    'status'=> $rasioEkuitas >= 50 ? 'Kuat' : ($rasioEkuitas >= 30 ? 'Sedang' : 'Lemah'),
                ],
                [
                    'icon'  => 'fa-coins',
                    'label' => 'Laba Bersih',
                    'value' => $fmt($labaBersih),
                    'desc'  => 'Pendapatan bersih setelah dikurangi semua beban',
                    'color' => $labaBersih > 0 ? '#10b981' : ($labaBersih == 0 ? '#64748b' : '#ef4444'),
                    'status'=> $labaBersih > 0 ? 'Untung' : ($labaBersih == 0 ? 'BEP' : 'Rugi'),
                ],
            ];
            foreach ($indicators as $ind): ?>
            <div class="col-lg-3 col-md-6">
                <div class="p-3 rounded-4 border h-100" style="border-color:<?= $ind['color'] ?>22!important;background:<?= $ind['color'] ?>08;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center text-white flex-shrink-0"
                             style="width:32px;height:32px;background:<?= $ind['color'] ?>;">
                            <i class="fa-solid <?= $ind['icon'] ?> fa-xs"></i>
                        </div>
                        <span class="fw-bold small"><?= $ind['label'] ?></span>
                    </div>
                    <div class="fs-5 fw-bold mb-1" style="color:<?= $ind['color'] ?>;"><?= $ind['value'] ?></div>
                    <div class="text-muted small mb-2"><?= $ind['desc'] ?></div>
                    <span class="badge rounded-pill px-3 py-1" style="background:<?= $ind['color'] ?>20;color:<?= $ind['color'] ?>;">
                        <?= $ind['status'] ?>
                    </span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ════════════
     CHART JS
════════════ -->
<script>
(function () {
    const rupiah = (v) => {
        if (v >= 1e9)  return 'Rp ' + (v / 1e9).toFixed(1)  + 'M';
        if (v >= 1e6)  return 'Rp ' + (v / 1e6).toFixed(1)  + 'Jt';
        if (v >= 1e3)  return 'Rp ' + (v / 1e3).toFixed(0)  + 'Rb';
        return 'Rp ' + v.toLocaleString('id-ID');
    };

    const tooltipDefaults = {
        backgroundColor: '#fff',
        titleColor: '#0f172a',
        bodyColor: '#334155',
        borderColor: 'rgba(226,232,240,0.9)',
        borderWidth: 1,
        titleFont: { family: 'Inter', size: 13, weight: '700' },
        bodyFont: { family: 'Inter', size: 12 },
        padding: { top: 10, bottom: 10, left: 14, right: 14 },
        cornerRadius: 12,
        boxPadding: 6,
        usePointStyle: true,
        callbacks: {
            label: function (ctx) {
                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                const pct   = total > 0 ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
                return '  ' + ctx.label + ': ' + rupiah(ctx.parsed) + ' (' + pct + '%)';
            }
        }
    };

    const legendDefaults = {
        position: 'bottom',
        labels: {
            usePointStyle: true,
            pointStyle: 'circle',
            boxWidth: 8, boxHeight: 8,
            padding: 14,
            color: '#64748b',
            font: { family: 'Inter', size: 11, weight: '600' }
        }
    };

    // ── 1. Profitabilitas (Doughnut) ──
    const pendapatan = <?= $pendapatan ?>;
    const beban      = <?= $beban ?>;
    const labaBersih = <?= $labaBersih ?>;

    const ctxProfit = document.getElementById('chartProfit');
    if (ctxProfit && pendapatan > 0) {
        new Chart(ctxProfit, {
            type: 'doughnut',
            data: {
                labels: ['Beban', 'Laba Bersih'],
                datasets: [{
                    data: [Math.max(beban, 0), Math.max(labaBersih, 0)],
                    backgroundColor: ['#ef444480', '#10b98180'],
                    borderColor:     ['#ef4444',   '#10b981'],
                    borderWidth: 2,
                    hoverOffset: 10,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: legendDefaults,
                    tooltip: { ...tooltipDefaults,
                        callbacks: {
                            title: () => 'Dari Pendapatan <?= $fmt($pendapatan) ?>',
                            label: tooltipDefaults.callbacks.label
                        }
                    }
                }
            }
        });
    } else if (ctxProfit) {
        // Tidak ada data
        const ctx2d = ctxProfit.getContext('2d');
        ctx2d.fillStyle = '#94a3b8';
        ctx2d.textAlign = 'center';
        ctx2d.font = '600 13px Inter';
        ctx2d.fillText('Belum ada data', ctxProfit.width / 2, ctxProfit.height / 2);
    }

    // ── 2. Likuiditas (Pie) ──
    const aset      = <?= $aset ?>;
    const kewajiban = <?= $kewajiban ?>;

    const ctxLikuid = document.getElementById('chartLikuid');
    if (ctxLikuid && (aset > 0 || kewajiban > 0)) {
        const likuidData  = kewajiban > 0
            ? [aset, kewajiban]
            : [aset, 0.0001]; // avoid empty chart when no liabilities

        new Chart(ctxLikuid, {
            type: 'pie',
            data: {
                labels: ['Aset', 'Kewajiban'],
                datasets: [{
                    data: likuidData,
                    backgroundColor: ['#2458e880', '#ef444440'],
                    borderColor:     ['#2458e8',   '#ef4444'],
                    borderWidth: 2,
                    hoverOffset: 10,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: legendDefaults,
                    tooltip: tooltipDefaults
                }
            }
        });
    }

    // ── 3. Struktur Modal (Doughnut) ──
    const ekuitas = <?= $ekuitas ?>;

    const ctxModal = document.getElementById('chartModal');
    if (ctxModal) {
        const modalData = [
            Math.max(kewajiban, 0),
            Math.max(ekuitas, 0),
            Math.max(labaBersih, 0),
        ];

        const hasData = modalData.some(v => v > 0);

        if (hasData) {
            new Chart(ctxModal, {
                type: 'doughnut',
                data: {
                    labels: ['Kewajiban', 'Ekuitas', 'Laba Bersih'],
                    datasets: [{
                        data: modalData,
                        backgroundColor: ['#ef444450', '#2458e850', '#10b98150'],
                        borderColor:     ['#ef4444',   '#2458e8',   '#10b981'],
                        borderWidth: 2,
                        hoverOffset: 10,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '60%',
                    plugins: {
                        legend: legendDefaults,
                        tooltip: tooltipDefaults
                    }
                }
            });
        }
    }
}());
</script>
