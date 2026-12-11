<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$transaksiTerbaru = $transaksi_terbaru ?? [];
$totalTransaksi   = (int)   ($total_transaksi ?? 0);
$totalDebet       = (float) ($total_debet     ?? 0);
$totalKredit      = (float) ($total_kredit    ?? 0);
$totalAkun        = (int)   ($total_akun      ?? 0);
$totalOmzet       = (float) ($total_omzet     ?? 0);
$totalPengeluaran = (float) ($total_pengeluaran ?? 0);
$saldoBersih      = $totalOmzet - $totalPengeluaran;
$marginLaba       = $totalOmzet > 0 ? ($saldoBersih / $totalOmzet) * 100 : 0;
$periodLabel      = $period_label      ?? date('F Y');
$selectedYear     = $selected_year     ?? (int) date('Y');
$selectedMonth    = $selected_month    ?? (int) date('n');
$selectedDateStr  = $selected_date_str ?? date('Y-m-d');
$formatRupiah = static fn (float|int $value): string => 'Rp ' . number_format((float) $value, 0, ',', '.');
?>

<div class="content-header d-flex flex-wrap align-items-start justify-content-between gap-3">
    <div>
        <div class="content-title">Dashboard</div>
        <p class="content-subtitle">Selamat siang, <?= esc(session()->get('nama_depan') ?? 'Ihsan') ?>. Berikut ringkasan aktivitas keuangan hari ini.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <span class="badge rounded-pill px-3 py-2 text-primary border border-primary-subtle bg-white shadow-sm"><?= esc($periodLabel) ?></span>
        <span class="badge rounded-pill px-3 py-2 text-success border border-success-subtle bg-white shadow-sm"><?= esc($totalTransaksi) ?> transaksi aktif</span>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-lg-3 col-md-6">
        <div class="stat-card h-100 text-white p-3" style="background: linear-gradient(135deg, #2357ea 0%, #2f87ff 100%);">
            <div class="d-flex justify-content-between align-items-center h-100 gap-3">
                <div>
                    <div class="small text-white-50 mb-1"><i class="fa-solid fa-bars-progress me-1"></i>Total Transaksi</div>
                    <div class="fs-3 fw-bold mb-1"><?= esc($totalTransaksi) ?></div>
                    <div class="small text-white-50"><i class="fa-solid fa-arrow-trend-up me-1"></i>Aktif</div>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 64px; height: 64px; background: rgba(255, 255, 255, 0.18);">
                    <i class="fa-solid fa-chart-line fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-3 col-md-6">
        <div class="stat-card h-100 text-white p-3" style="background: linear-gradient(135deg, #0ea5a4 0%, #22c55e 100%);">
            <div class="d-flex justify-content-between align-items-center h-100 gap-3">
                <div>
                    <div class="small text-white-50 mb-1"><i class="fa-solid fa-hand-holding-dollar me-1"></i>Total Debet</div>
                    <div class="fs-4 fw-bold mb-1"><?= esc($formatRupiah($totalDebet)) ?></div>
                    <div class="small text-white-50"><i class="fa-solid fa-circle-plus me-1"></i>Pemasukan</div>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 64px; height: 64px; background: rgba(255, 255, 255, 0.18);">
                    <i class="fa-solid fa-wallet fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-3 col-md-6">
        <div class="stat-card h-100 text-white p-3" style="background: linear-gradient(135deg, #ef4444 0%, #d946ef 100%);">
            <div class="d-flex justify-content-between align-items-center h-100 gap-3">
                <div>
                    <div class="small text-white-50 mb-1"><i class="fa-solid fa-circle-minus me-1"></i>Total Pengeluaran</div>
                    <div class="fs-4 fw-bold mb-1"><?= esc($formatRupiah($totalPengeluaran)) ?></div>
                    <div class="small text-white-50"><i class="fa-solid fa-circle-exclamation me-1"></i>Beban</div>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 64px; height: 64px; background: rgba(255, 255, 255, 0.18);">
                    <i class="fa-solid fa-credit-card fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-3 col-md-6">
        <div class="stat-card h-100 text-white p-3" style="background: linear-gradient(135deg, #f59e0b 0%, #8b5cf6 100%);">
            <div class="d-flex justify-content-between align-items-center h-100 gap-3">
                <div>
                    <div class="small text-white-50 mb-1"><i class="fa-solid fa-sitemap me-1"></i>Total Akun</div>
                    <div class="fs-3 fw-bold mb-1"><?= esc($totalAkun) ?></div>
                    <div class="small text-white-50"><i class="fa-solid fa-diagram-project me-1"></i>Chart of Accounts</div>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width: 64px; height: 64px; background: rgba(255, 255, 255, 0.18);">
                    <i class="fa-solid fa-network-wired fs-3"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section-card mb-4 bg-white">
    <div class="px-4 py-3 text-white fw-bold d-flex align-items-center gap-2" style="background: linear-gradient(90deg, #2357ea 0%, #2f87ff 100%);">
        <i class="fa-solid fa-signal"></i>
        <span>Ringkasan Keuangan</span>
    </div>
    <div class="p-4">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="app-card p-4 h-100 bg-white">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <div>
                            <div class="fw-bold text-dark">Grafik Pemasukan & Pengeluaran - <?= esc($periodLabel) ?></div>
                            <div class="text-muted small"><i class="fa-regular fa-calendar me-1"></i><?= esc($periodLabel) ?></div>
                        </div>
                        <span class="badge rounded-pill bg-light text-secondary border">
                            Periode <?= esc(sprintf('%04d-%02d', $selectedYear, $selectedMonth)) ?>
                        </span>
                    </div>

                    <div class="mt-3" style="position: relative; height: 300px;">
                        <canvas id="chartKeuangan"></canvas>
                    </div>

                    <div class="d-flex justify-content-center gap-4 mt-3">
                        <div class="text-center">
                            <span class="fw-semibold text-secondary small">Pemasukan</span>
                            <div class="fw-bold text-dark"><?= esc($formatRupiah($totalOmzet)) ?></div>
                        </div>
                        <div class="text-center">
                            <span class="fw-semibold text-secondary small">Pengeluaran</span>
                            <div class="fw-bold text-dark"><?= esc($formatRupiah($totalPengeluaran)) ?></div>
                        </div>
                        <div class="text-center">
                            <span class="fw-semibold text-secondary small">Saldo Bersih</span>
                            <div class="fw-bold text-dark"><?= esc($formatRupiah(max($saldoBersih, 0))) ?></div>
                        </div>
                    </div>

                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const canvas = document.getElementById('chartKeuangan');
                        if (!canvas) return;
                        const ctx = canvas.getContext('2d');

                        const chartLabels     = <?= $chart_labels ?>;
                        const chartPemasukan  = <?= $chart_pemasukan ?>;
                        const chartPengeluaran = <?= $chart_pengeluaran ?>;

                        // Gradient Pemasukan (biru sesuai primary app)
                        const gradPemasukan = ctx.createLinearGradient(0, 0, 0, 300);
                        gradPemasukan.addColorStop(0, 'rgba(47, 91, 233, 0.35)');
                        gradPemasukan.addColorStop(0.6, 'rgba(47, 135, 255, 0.10)');
                        gradPemasukan.addColorStop(1, 'rgba(47, 135, 255, 0.0)');

                        // Gradient Pengeluaran (merah-pink)
                        const gradPengeluaran = ctx.createLinearGradient(0, 0, 0, 300);
                        gradPengeluaran.addColorStop(0, 'rgba(239, 68, 68, 0.30)');
                        gradPengeluaran.addColorStop(0.6, 'rgba(239, 68, 68, 0.08)');
                        gradPengeluaran.addColorStop(1, 'rgba(239, 68, 68, 0.0)');

                        const formatRupiah = (value) => {
                            if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                            if (value >= 1000) return 'Rp ' + (value / 1000).toFixed(0) + 'K';
                            return 'Rp ' + value.toLocaleString('id-ID');
                        };

                        new Chart(canvas, {
                            type: 'line',
                            data: {
                                labels: chartLabels,
                                datasets: [
                                    {
                                        label: 'Pemasukan',
                                        data: chartPemasukan,
                                        borderColor: '#2f5be9',
                                        backgroundColor: gradPemasukan,
                                        borderWidth: 2.5,
                                        fill: true,
                                        tension: 0.4,
                                        pointRadius: 0,
                                        pointHoverRadius: 6,
                                        pointHoverBackgroundColor: '#fff',
                                        pointHoverBorderColor: '#2f5be9',
                                        pointHoverBorderWidth: 3,
                                    },
                                    {
                                        label: 'Pengeluaran',
                                        data: chartPengeluaran,
                                        borderColor: '#ef4444',
                                        backgroundColor: gradPengeluaran,
                                        borderWidth: 2.5,
                                        fill: true,
                                        tension: 0.4,
                                        pointRadius: 0,
                                        pointHoverRadius: 6,
                                        pointHoverBackgroundColor: '#fff',
                                        pointHoverBorderColor: '#ef4444',
                                        pointHoverBorderWidth: 3,
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: {
                                    intersect: false,
                                    mode: 'index'
                                },
                                plugins: {
                                    legend: {
                                        display: true,
                                        position: 'top',
                                        align: 'end',
                                        labels: {
                                            usePointStyle: true,
                                            pointStyle: 'circle',
                                            boxWidth: 8,
                                            boxHeight: 8,
                                            padding: 16,
                                            color: '#64748b',
                                            font: {
                                                family: 'Inter',
                                                size: 12,
                                                weight: '600'
                                            }
                                        }
                                    },
                                    tooltip: {
                                        backgroundColor: '#fff',
                                        titleColor: '#0f172a',
                                        bodyColor: '#334155',
                                        borderColor: 'rgba(226, 232, 240, 0.9)',
                                        borderWidth: 1,
                                        titleFont: { family: 'Inter', size: 13, weight: '700' },
                                        bodyFont: { family: 'Inter', size: 12 },
                                        padding: { top: 10, bottom: 10, left: 14, right: 14 },
                                        cornerRadius: 12,
                                        boxPadding: 6,
                                        usePointStyle: true,
                                        callbacks: {
                                            title: function(items) {
                                                return 'Tanggal ' + items[0].label + ' <?= esc($periodLabel) ?>';
                                            },
                                            label: function(context) {
                                                return ' ' + context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    x: {
                                        grid: { display: false },
                                        ticks: {
                                            font: { family: 'Inter', size: 10 },
                                            color: '#94a3b8',
                                            maxRotation: 0,
                                            autoSkip: true,
                                            maxTicksLimit: 15
                                        },
                                        border: { display: false }
                                    },
                                    y: {
                                        beginAtZero: true,
                                        grid: {
                                            color: 'rgba(226, 232, 240, 0.45)',
                                            drawBorder: false,
                                            lineWidth: 1
                                        },
                                        ticks: {
                                            font: { family: 'Inter', size: 10 },
                                            color: '#94a3b8',
                                            padding: 8,
                                            callback: function(value) {
                                                return formatRupiah(value);
                                            }
                                        },
                                        border: { display: false, dash: [4, 4] }
                                    }
                                }
                            }
                        });
                    });
                    </script>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="d-grid gap-3 h-100">
                    <div class="info-card bg-white p-3 h-100">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-4 text-white flex-shrink-0" style="width: 48px; height: 48px; background: linear-gradient(135deg, #06b6d4 0%, #14b8a6 100%);">
                                <i class="fa-solid fa-percent"></i>
                            </div>
                            <div>
                                <div class="text-uppercase text-muted fw-bold small">Margin Laba</div>
                                <div class="fs-4 fw-bold text-success mb-1"><?= esc(number_format($marginLaba, 2, ',', '.')) ?>%</div>
                                <div class="text-muted small">Dari total pemasukan bulan ini</div>
                            </div>
                        </div>
                    </div>

                    <div class="info-card bg-white p-3 h-100">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-4 text-white flex-shrink-0" style="width: 48px; height: 48px; background: linear-gradient(135deg, #ef4444 0%, #fb7185 100%);">
                                <i class="fa-solid fa-calculator"></i>
                            </div>
                            <div>
                                <div class="text-uppercase text-muted fw-bold small">Rata-rata Pengeluaran</div>
                                <div class="fs-4 fw-bold text-danger mb-1"><?= esc($formatRupiah($totalTransaksi > 0 ? ($totalPengeluaran / $totalTransaksi) : 0)) ?></div>
                                <div class="text-muted small">Per transaksi tercatat</div>
                            </div>
                        </div>
                    </div>

                    <div class="info-card bg-white p-3 h-100">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-4 text-white flex-shrink-0" style="width: 48px; height: 48px; background: linear-gradient(135deg, #10b981 0%, #22c55e 100%);">
                                <i class="fa-solid fa-shield-heart"></i>
                            </div>
                            <div>
                                <div class="text-uppercase text-muted fw-bold small">Status Sistem</div>
                                <div class="fs-5 fw-bold text-success mb-1"><i class="fa-solid fa-circle-check me-1"></i>Aktif</div>
                                <div class="text-muted small">Berjalan normal</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="section-card bg-white h-100">
            <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-regular fa-clock text-muted"></i>
                    <h5 class="mb-0 fw-bold">Transaksi Terbaru</h5>
                </div>
                <a href="<?= base_url('jurnal') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table soft-table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Tanggal</th>
                            <th>Deskripsi</th>
                            <th>Debet</th>
                            <th>Kredit</th>
                            <th class="pe-4 text-end">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($transaksiTerbaru)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">Belum ada transaksi yang tercatat.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($transaksiTerbaru as $transaksi): ?>
                                <tr>
                                    <td class="ps-4 fw-semibold text-secondary"><?= esc(date('d/m/Y', strtotime($transaksi['tanggal_transaksi'] ?? 'now'))) ?></td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= esc($transaksi['deskripsi_transaksi'] ?? '-') ?></div>
                                        <div class="small text-muted"><?= esc($transaksi['nama_akun_debet'] ?? '-') ?> -> <?= esc($transaksi['nama_akun_kredit'] ?? '-') ?></div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill text-bg-success-subtle text-success px-3 py-2"><?= esc($transaksi['nama_akun_debet'] ?? '-') ?></span>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill text-bg-danger-subtle text-danger px-3 py-2"><?= esc($transaksi['nama_akun_kredit'] ?? '-') ?></span>
                                    </td>
                                    <td class="pe-4 text-end fw-bold"><?= esc($formatRupiah($transaksi['jumlah_nominal'] ?? 0)) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="section-card bg-white h-100">
            <div class="d-flex align-items-center gap-2 px-4 py-3 border-bottom">
                <i class="fa-regular fa-circle-question text-muted"></i>
                <h5 class="mb-0 fw-bold">Panduan Cepat</h5>
            </div>
            <div class="p-4 d-grid gap-3">
                <div class="d-flex gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 34px; height: 34px; background: linear-gradient(135deg, #2f5be9 0%, #4f8cff 100%);">1</div>
                    <div>
                        <div class="fw-bold">Input Transaksi</div>
                        <div class="text-muted small">Masukkan semua transaksi keuangan harian.</div>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 34px; height: 34px; background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">2</div>
                    <div>
                        <div class="fw-bold">Periksa Jurnal</div>
                        <div class="text-muted small">Pastikan semua transaksi tercatat benar.</div>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 34px; height: 34px; background: linear-gradient(135deg, #f59e0b 0%, #fb7185 100%);">3</div>
                    <div>
                        <div class="fw-bold">Buat Laporan</div>
                        <div class="text-muted small">Generate laporan keuangan secara otomatis.</div>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 34px; height: 34px; background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);">4</div>
                    <div>
                        <div class="fw-bold">Analisis Data</div>
                        <div class="text-muted small">Gunakan data untuk pengambilan keputusan.</div>
                    </div>
                </div>
                <div class="mt-2 p-3 rounded-4 bg-light border">
                    <div class="small text-muted mb-1">Status saat ini</div>
                    <div class="fw-bold text-success"><i class="fa-solid fa-circle-check me-1"></i>Siap digunakan</div>
                    <div class="text-muted small">Dashboard sudah terhubung dengan data transaksi terbaru.</div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
