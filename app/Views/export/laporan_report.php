<?= $this->extend('export/layout_print') ?>

<?= $this->section('report_content') ?>
<?php
$laporan = $laporan ?? [];
$arusKas = $laporan['arus_kas'] ?? ['kas_masuk' => 0, 'kas_keluar' => 0, 'kas_bersih' => 0];
?>

<div style="margin-bottom: 30px;">
    <h3 style="margin-bottom: 15px; border-bottom: 2px solid #1f4acc; padding-bottom: 5px; color: #1f4acc;">1. LAPORAN LABA RUGI</h3>
    <table>
        <thead>
            <tr>
                <th colspan="2" style="font-size: 11pt;">PENDAPATAN</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (($laporan['kelompok']['pendapatan'] ?? []) as $item): ?>
            <tr>
                <td style="padding-left: 30px;"><?= esc($item['nama_akun']) ?></td>
                <td class="text-end">Rp <?= number_format($item['saldo_nominal'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr style="background-color: #f8f9fa; font-weight: bold;">
                <td style="padding-left: 30px;">Total Pendapatan</td>
                <td class="text-end">Rp <?= number_format($laporan['total_pendapatan'] ?? 0, 0, ',', '.') ?></td>
            </tr>
        </tbody>
        
        <thead>
            <tr>
                <th colspan="2" style="font-size: 11pt; margin-top: 20px;">BEBAN</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (($laporan['kelompok']['beban'] ?? []) as $item): ?>
            <tr>
                <td style="padding-left: 30px;"><?= esc($item['nama_akun']) ?></td>
                <td class="text-end">Rp <?= number_format($item['saldo_nominal'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr style="background-color: #f8f9fa; font-weight: bold;">
                <td style="padding-left: 30px;">Total Beban</td>
                <td class="text-end">Rp <?= number_format($laporan['total_beban'] ?? 0, 0, ',', '.') ?></td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td style="font-size: 12pt;">LABA (RUGI) BERSIH</td>
                <td class="text-end" style="font-size: 12pt; color: #198754;">Rp <?= number_format($laporan['laba_bersih'] ?? 0, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>
</div>

<div style="margin-bottom: 30px;">
    <h3 style="margin-bottom: 15px; border-bottom: 2px solid #1f4acc; padding-bottom: 5px; color: #1f4acc;">2. LAPORAN POSISI KEUANGAN (NERACA)</h3>
    <table>
        <thead>
            <tr>
                <th colspan="2" style="font-size: 11pt;">ASET</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (($laporan['kelompok']['aset'] ?? []) as $item): ?>
            <tr>
                <td style="padding-left: 30px;"><?= esc($item['nama_akun']) ?></td>
                <td class="text-end">Rp <?= number_format($item['saldo_nominal'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr style="background-color: #f8f9fa; font-weight: bold;">
                <td style="padding-left: 30px;">TOTAL ASET</td>
                <td class="text-end">Rp <?= number_format($laporan['total_aset'] ?? 0, 0, ',', '.') ?></td>
            </tr>
        </tbody>
        
        <thead>
            <tr>
                <th colspan="2" style="font-size: 11pt; margin-top: 20px;">KEWAJIBAN & MODAL</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="2" style="font-weight: bold; padding-left: 15px; background: #fff;">KEWAJIBAN</td>
            </tr>
            <?php foreach (($laporan['kelompok']['kewajiban'] ?? []) as $item): ?>
            <tr>
                <td style="padding-left: 30px;"><?= esc($item['nama_akun']) ?></td>
                <td class="text-end">Rp <?= number_format($item['saldo_nominal'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr style="background-color: #f8f9fa; font-weight: bold;">
                <td style="padding-left: 30px;">Total Kewajiban</td>
                <td class="text-end">Rp <?= number_format($laporan['total_kewajiban'] ?? 0, 0, ',', '.') ?></td>
            </tr>
            
            <tr>
                <td colspan="2" style="font-weight: bold; padding-left: 15px; background: #fff;">MODAL</td>
            </tr>
            <?php foreach (($laporan['kelompok']['ekuitas'] ?? []) as $item): ?>
            <tr>
                <td style="padding-left: 30px;"><?= esc($item['nama_akun']) ?></td>
                <td class="text-end">Rp <?= number_format($item['saldo_nominal'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td style="padding-left: 30px;">Laba Periode Berjalan</td>
                <td class="text-end">Rp <?= number_format($laporan['laba_bersih'] ?? 0, 0, ',', '.') ?></td>
            </tr>
            <tr style="background-color: #f8f9fa; font-weight: bold;">
                <td style="padding-left: 30px;">TOTAL KEWAJIBAN & MODAL</td>
                <td class="text-end">Rp <?= number_format($laporan['sisi_kanan'] ?? 0, 0, ',', '.') ?></td>
            </tr>
        </tbody>
    </table>
    <div style="text-align: right; font-weight: bold; color: <?= !empty($laporan['seimbang']) ? '#198754' : '#DC3545' ?>;">
        Status: <?= !empty($laporan['seimbang']) ? '✓ Seimbang' : '✗ Tidak Seimbang' ?>
    </div>
</div>

<div>
    <h3 style="margin-bottom: 15px; border-bottom: 2px solid #1f4acc; padding-bottom: 5px; color: #1f4acc;">3. LAPORAN ARUS KAS</h3>
    <table>
        <tbody>
            <tr>
                <td style="padding-left: 30px;">Penerimaan Kas</td>
                <td class="text-end">Rp <?= number_format($arusKas['kas_masuk'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td style="padding-left: 30px;">Pengeluaran Kas</td>
                <td class="text-end text-danger">(Rp <?= number_format($arusKas['kas_keluar'], 0, ',', '.') ?>)</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td style="font-size: 11pt;">KAS BERSIH DARI AKTIVITAS OPERASIONAL</td>
                <td class="text-end" style="font-size: 11pt;">Rp <?= number_format($arusKas['kas_bersih'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td style="font-size: 11pt;">KENAIKAN (PENURUNAN) KAS BERSIH</td>
                <td class="text-end" style="font-size: 11pt;">Rp <?= number_format($arusKas['kas_bersih'], 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>
</div>

<?= $this->endSection() ?>
