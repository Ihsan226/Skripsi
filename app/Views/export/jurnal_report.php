<?= $this->extend('export/layout_print') ?>

<?= $this->section('report_content') ?>
<?php
$jurnalData  = $jurnal ?? [];
$totalDebet  = $total_debet ?? 0;
$totalKredit = $total_kredit ?? 0;
$seimbang    = $seimbang ?? true;
?>

<table>
    <thead>
        <tr>
            <th style="width: 12%; text-align: center;">Tanggal</th>
            <th style="width: 12%; text-align: center;">No. Ref</th>
            <th style="width: 26%; text-align: left;">Deskripsi</th>
            <th style="width: 24%; text-align: left;">Akun</th>
            <th style="width: 13%; text-align: right;">Debet (Rp)</th>
            <th style="width: 13%; text-align: right;">Kredit (Rp)</th>
        </tr>
    </thead>
    <?php if (empty($jurnalData)): ?>
    <tbody>
        <tr>
            <td colspan="6" class="text-center text-muted" style="padding: 30px;">Belum ada data transaksi.</td>
        </tr>
    </tbody>
    <?php else: ?>
        <?php foreach ($jurnalData as $j): ?>
        <tbody style="page-break-inside: avoid;">
            <tr>
                <td style="text-align: center; vertical-align: top; border-bottom: none;"><?= date('d/m/Y', strtotime($j['tanggal_transaksi'])) ?></td>
                <td style="text-align: center; vertical-align: top; border-bottom: none;"><?= esc('AUTO-' . $j['id_transaksi']) ?></td>
                <td style="text-align: left; vertical-align: top; border-bottom: none;"><?= esc($j['deskripsi_transaksi']) ?></td>
                <td style="text-align: left; vertical-align: top;"><?= esc($j['kode_akun_debet'] . ' - ' . $j['nama_akun_debet']) ?></td>
                <td style="text-align: right; vertical-align: top; font-weight: bold;"><?= number_format($j['jumlah_nominal'], 0, ',', '.') ?></td>
                <td style="text-align: right; vertical-align: top;">-</td>
            </tr>
            <tr>
                <td style="border-top: none;"></td>
                <td style="border-top: none;"></td>
                <td style="border-top: none;"></td>
                <td style="text-align: left; vertical-align: top; padding-left: 20px;"><?= esc($j['kode_akun_kredit'] . ' - ' . $j['nama_akun_kredit']) ?></td>
                <td style="text-align: right; vertical-align: top;">-</td>
                <td style="text-align: right; vertical-align: top; font-weight: bold;"><?= number_format($j['jumlah_nominal'], 0, ',', '.') ?></td>
            </tr>
        </tbody>
        <?php endforeach; ?>
    <?php endif; ?>
    <tfoot>
        <tr>
            <td colspan="4" style="text-align: right; font-weight: bold;">TOTAL KESELURUHAN</td>
            <td style="text-align: right; font-weight: bold;">Rp <?= number_format($totalDebet, 0, ',', '.') ?></td>
            <td style="text-align: right; font-weight: bold;">Rp <?= number_format($totalKredit, 0, ',', '.') ?></td>
        </tr>
    </tfoot>
</table>

<div style="margin-top: 8px; font-size: 9pt; color: #64748b;">
    Status: <span class="badge-status <?= $seimbang ? 'badge-success' : 'badge-danger' ?>"><?= $seimbang ? '✓ Seimbang' : '✗ Tidak Seimbang' ?></span>
    &nbsp;&bull;&nbsp; Total Transaksi: <?= count($jurnalData) ?>
</div>

<?= $this->endSection() ?>
