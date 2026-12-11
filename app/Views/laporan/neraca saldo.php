<?php
$laporan = $laporan ?? [];
$kelompok = $laporan['kelompok'] ?? [];
$aset = $kelompok['aset'] ?? [];
$kewajiban = $kelompok['kewajiban'] ?? [];
$ekuitas = $kelompok['ekuitas'] ?? [];
$seimbang = $laporan['seimbang'] ?? true;
?>

<h5 class="fw-bold text-dark mb-4 d-flex justify-content-between align-items-center">
    <span>Laporan Posisi Keuangan</span>
    <span class="badge <?= $seimbang ? 'bg-success' : 'bg-danger' ?>"><?= $seimbang ? 'Balance' : 'Tidak Balance' ?></span>
</h5>

<div class="alert alert-primary border-0 shadow-sm rounded-4 mb-4">
    <strong>Rumus otomatis:</strong> <?= esc($laporan['rumus'] ?? 'Aset = Kewajiban + Ekuitas + (Pendapatan - Beban)') ?>
    <div class="small mt-1">Sisi kiri Rp <?= number_format($laporan['sisi_kiri'] ?? 0, 0, ',', '.') ?> dan sisi kanan Rp <?= number_format($laporan['sisi_kanan'] ?? 0, 0, ',', '.') ?>.</div>
</div>

<div class="row">
    <div class="col-md-6 border-end">
        <h6 class="fw-bold text-success border-bottom pb-2 mb-3"><i class="fas fa-plus-circle me-1"></i> ASET</h6>
        <div class="table-responsive">
            <table class="table table-borderless align-middle">
                <tbody>
                    <?php if (empty($aset)): ?>
                        <tr>
                            <td class="text-muted small border-0 py-2 ps-3 bg-light rounded-3" colspan="2">Belum ada data aset</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($aset as $item): ?>
                            <tr>
                                <td class="text-dark"><?= esc($item['nama_akun']) ?></td>
                                <td class="text-end fw-semibold">Rp <?= number_format($item['saldo_nominal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot class="border-top fw-bold text-dark">
                    <tr>
                        <td class="py-3">TOTAL ASET</td>
                        <td class="text-end py-3 text-success">Rp <?= number_format($laporan['total_aset'] ?? 0, 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="col-md-6 ps-md-4">
        <h6 class="fw-bold text-danger border-bottom pb-2 mb-3"><i class="fas fa-minus-circle me-1"></i> KEWAJIBAN & MODAL</h6>

        <p class="text-muted small fw-bold mb-1">KEWAJIBAN</p>
        <div class="table-responsive mb-4">
            <table class="table table-borderless align-middle mb-0">
                <tbody>
                    <?php if (empty($kewajiban)): ?>
                        <tr>
                            <td class="text-muted small border-0 py-2 ps-3 bg-light rounded-3" colspan="2">Belum ada data kewajiban</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($kewajiban as $item): ?>
                            <tr>
                                <td class="text-dark"><?= esc($item['nama_akun']) ?></td>
                                <td class="text-end fw-semibold">Rp <?= number_format($item['saldo_nominal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot class="border-top fw-bold text-dark">
                    <tr>
                        <td class="py-2">Total Kewajiban</td>
                        <td class="text-end py-2">Rp <?= number_format($laporan['total_kewajiban'] ?? 0, 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <p class="text-muted small fw-bold mb-1">MODAL</p>
        <div class="table-responsive">
            <table class="table table-borderless align-middle">
                <tbody>
                    <?php if (empty($ekuitas)): ?>
                        <tr>
                            <td class="text-muted small border-0 py-2 ps-3 bg-light rounded-3" colspan="2">Belum ada data modal</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($ekuitas as $item): ?>
                            <tr>
                                <td class="text-dark"><?= esc($item['nama_akun']) ?></td>
                                <td class="text-end fw-semibold">Rp <?= number_format($item['saldo_nominal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <tr class="table-light">
                        <td class="text-muted small ps-3">Laba Periode Berjalan</td>
                        <td class="text-end text-success small pe-3">Rp <?= number_format($laporan['laba_bersih'] ?? 0, 0, ',', '.') ?></td>
                    </tr>
                </tbody>
                <tfoot class="border-top fw-bold text-dark">
                    <tr>
                        <td class="py-3">TOTAL KEWAJIBAN & MODAL</td>
                        <td class="text-end py-3 text-danger">Rp <?= number_format($laporan['sisi_kanan'] ?? 0, 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>