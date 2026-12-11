<?php
$laporan = $laporan ?? [];
$kelompok = $laporan['kelompok'] ?? [];
$pendapatan = $kelompok['pendapatan'] ?? [];
$beban = $kelompok['beban'] ?? [];
?>

<h5 class="fw-bold text-dark mb-4 d-flex justify-content-between align-items-center">
    <span>Laporan Laba Rugi periode Awal - Akhir</span>
    <span class="badge bg-info text-white">Laba Bersih Rp <?= number_format($laporan['laba_bersih'] ?? 0, 0, ',', '.') ?></span>
</h5>

<div class="card border-0 bg-light rounded-4 mb-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0">
                <thead class="table-success bg-opacity-55 text-success">
                    <tr>
                        <th class="px-4 py-2 fw-bold" colspan="2"><i class="fas fa-arrow-trend-up me-2"></i> PENDAPATAN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pendapatan)): ?>
                        <tr>
                            <td class="px-4 ps-5 text-muted py-3" colspan="2">Belum ada akun pendapatan</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pendapatan as $item): ?>
                            <tr>
                                <td class="px-4 ps-5 text-dark py-3"><?= esc($item['nama_akun']) ?></td>
                                <td class="text-end fw-semibold px-4 py-3">Rp <?= number_format($item['saldo_nominal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <tr class="border-top fw-bold text-secondary bg-white">
                        <td class="px-4 py-3">Total Pendapatan</td>
                        <td class="text-end px-4 py-3">Rp <?= number_format($laporan['total_pendapatan'] ?? 0, 0, ',', '.') ?></td>
                    </tr>
                </tbody>

                <tr><td colspan="2" class="py-2 bg-white border-0"></td></tr>

                <thead class="table-warning bg-opacity-55 text-warning">
                    <tr>
                        <th class="px-4 py-2 fw-bold" colspan="2"><i class="fas fa-arrow-trend-down me-2"></i> BEBAN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($beban)): ?>
                        <tr>
                            <td class="px-4 ps-5 text-muted py-3" colspan="2">Belum ada akun beban</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($beban as $item): ?>
                            <tr>
                                <td class="px-4 ps-5 text-dark py-3"><?= esc($item['nama_akun']) ?></td>
                                <td class="text-end fw-semibold px-4 py-3">Rp <?= number_format($item['saldo_nominal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <tr class="border-top fw-bold text-secondary bg-white">
                        <td class="px-4 py-3">Total Beban</td>
                        <td class="text-end px-4 py-3">Rp <?= number_format($laporan['total_beban'] ?? 0, 0, ',', '.') ?></td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr class="border-top border-2 fw-bold bg-white align-middle shadow-sm">
                        <td class="px-4 py-4 fs-5 text-dark">LABA (RUGI) BERSIH</td>
                        <td class="text-end text-success px-4 py-4 fs-5">Rp <?= number_format($laporan['laba_bersih'] ?? 0, 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>