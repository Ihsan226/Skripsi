<?php
$laporan = $laporan ?? [];
$arusKas = $laporan['arus_kas'] ?? ['kas_masuk' => 0, 'kas_keluar' => 0, 'kas_bersih' => 0];
?>

<h5 class="fw-bold text-dark mb-2">Laporan Arus Kas periode Awal - Akhir</h5>

<div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-4 rounded-4" role="alert">
    <i class="fas fa-info-circle me-3 fs-4 text-info"></i>
    <div class="small text-dark">
        <strong>Catatan:</strong> Arus kas dihitung otomatis dari transaksi yang melibatkan akun kas atau bank.
    </div>
</div>

<div class="card border-0 rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0">
                <thead class="table-primary bg-opacity-25 text-primary border-bottom">
                    <tr>
                        <th class="px-4 py-2 fw-bold" colspan="2"><i class="fas fa-wallet me-2"></i> ARUS KAS DARI AKTIVITAS OPERASIONAL</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-5 py-3">Penerimaan Kas</td>
                        <td class="text-end fw-semibold px-4 py-3">Rp <?= number_format($arusKas['kas_masuk'], 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <td class="ps-5 py-3">Pengeluaran Kas</td>
                        <td class="text-end fw-semibold text-danger px-4 py-3">(Rp <?= number_format($arusKas['kas_keluar'], 0, ',', '.') ?>)</td>
                    </tr>
                    <tr class="table-light fw-bold text-dark border-top border-bottom">
                        <td class="ps-4 py-3">Kas Bersih dari Aktivitas Operasional</td>
                        <td class="text-end px-4 py-3">Rp <?= number_format($arusKas['kas_bersih'], 0, ',', '.') ?></td>
                    </tr>
                </tbody>

                <tr><td colspan="2" class="py-2"></td></tr>

                <thead class="table-success bg-opacity-25 text-success border-bottom">
                    <tr>
                        <th class="px-4 py-2 fw-bold" colspan="2"><i class="fas fa-building me-2"></i> ARUS KAS DARI AKTIVITAS INVESTASI</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-5 py-3 text-muted">Belum dipisahkan otomatis</td>
                        <td class="text-end fw-semibold text-muted px-4 py-3">Rp 0</td>
                    </tr>
                    <tr class="table-light fw-bold text-dark border-top border-bottom">
                        <td class="ps-4 py-3">Kas Bersih dari Aktivitas Investasi</td>
                        <td class="text-end px-4 py-3">Rp 0</td>
                    </tr>
                </tbody>

                <tr><td colspan="2" class="py-2"></td></tr>

                <thead class="table-warning bg-opacity-25 text-warning border-bottom">
                    <tr>
                        <th class="px-4 py-2 fw-bold" colspan="2"><i class="fas fa-hand-holding-dollar me-2"></i> ARUS KAS DARI AKTIVITAS PENDANAAN</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-5 py-3 text-muted">Belum dipisahkan otomatis</td>
                        <td class="text-end fw-semibold text-muted px-4 py-3">Rp 0</td>
                    </tr>
                    <tr class="table-light fw-bold text-dark border-top border-bottom">
                        <td class="ps-4 py-3">Kas Bersih dari Aktivitas Pendanaan</td>
                        <td class="text-end px-4 py-3">Rp 0</td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr><td colspan="2" class="py-2"></td></tr>
                    <tr class="border-top fw-bold text-dark bg-light">
                        <td class="px-4 py-3">KENAIKAN (PENURUNAN) KAS BERSIH</td>
                        <td class="text-end text-success px-4 py-3">Rp <?= number_format($arusKas['kas_bersih'], 0, ',', '.') ?></td>
                    </tr>
                    <tr class="table-dark fw-bold border-top border-2 align-middle shadow-sm">
                        <td class="px-4 py-4 fs-6">KAS AKHIR PERIODE</td>
                        <td class="text-end px-4 py-4 fs-6">Rp <?= number_format($arusKas['kas_bersih'], 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>