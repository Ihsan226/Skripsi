<?= $this->extend('export/layout_print') ?>

<?= $this->section('report_content') ?>
<?php
$neraca = $neraca ?? ['akun' => [], 'total_debet' => 0, 'total_kredit' => 0, 'selisih' => 0, 'seimbang' => true];
?>

<table>
    <thead>
        <tr>
            <th style="width: 50px;" class="text-center">No.</th>
            <th style="width: 100px;">Kode Akun</th>
            <th>Nama Akun</th>
            <th class="text-end" style="width: 130px;">Debet (Rp)</th>
            <th class="text-end" style="width: 130px;">Kredit (Rp)</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($neraca['akun'])): ?>
            <tr>
                <td colspan="5" class="text-center text-muted" style="padding: 30px;">Belum ada data akun.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($neraca['akun'] as $index => $akun): ?>
            <tr>
                <td class="text-center"><?= $index + 1 ?></td>
                <td class="fw-bold"><?= esc($akun['kode_akun']) ?></td>
                <td>
                    <?= esc($akun['nama_akun']) ?>
                    <div class="small text-muted"><?= esc($akun['tipe_akun']) ?></div>
                </td>
                <td class="text-end fw-bold"><?= $akun['saldo_debet'] > 0 ? number_format($akun['saldo_debet'], 0, ',', '.') : '-' ?></td>
                <td class="text-end fw-bold"><?= $akun['saldo_kredit'] > 0 ? number_format($akun['saldo_kredit'], 0, ',', '.') : '-' ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" class="text-end">TOTAL KESELURUHAN</td>
            <td class="text-end">Rp <?= number_format($neraca['total_debet'], 0, ',', '.') ?></td>
            <td class="text-end">Rp <?= number_format($neraca['total_kredit'], 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td colspan="3" class="text-end">STATUS NERACA</td>
            <td colspan="2" class="text-end">
                <span class="badge-status <?= $neraca['seimbang'] ? 'badge-success' : 'badge-danger' ?>">
                    <?= $neraca['seimbang'] ? '✓ Seimbang' : '✗ Tidak Seimbang (Selisih: Rp ' . number_format(abs($neraca['selisih']), 0, ',', '.') . ')' ?>
                </span>
            </td>
        </tr>
    </tfoot>
</table>

<?= $this->endSection() ?>
