<?= $this->extend('export/layout_print') ?>

<?= $this->section('report_content') ?>
<?php
$bb           = $buku_besar ?? ['akun_list' => [], 'akun_terpilih' => null, 'jurnal' => [], 'saldo_akhir' => 0, 'saldo_akhir_sisi' => 'debet', 'total_debet' => 0, 'total_kredit' => 0];
$akunTerpilih = is_array($bb['akun_terpilih'] ?? null) ? $bb['akun_terpilih'] : null;
?>

<?php if (!empty($bb['is_grouped'])): ?>
    <?php if (empty($bb['grouped_data'])): ?>
        <div style="text-align: center; padding: 30px; color: #6c757d; font-style: italic;">Belum ada transaksi pada periode ini.</div>
    <?php else: ?>
        <?php foreach ($bb['grouped_data'] as $group): ?>
            <div class="info-akun">
                <h3>Akun: <?= esc($group['akun']['kode_akun']) ?> - <?= esc($group['akun']['nama_akun']) ?></h3>
                <p>Tipe: <?= esc($group['akun']['tipe_akun'] ?? '-') ?> | Saldo Akhir: Rp <?= number_format($group['saldo_akhir'], 0, ',', '.') ?> (<?= ucfirst($group['saldo_akhir_sisi']) ?>)</p>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 12%; text-align: center;">Tanggal</th>
                        <th style="width: 10%; text-align: center;">No. Ref</th>
                        <th style="width: 33%; text-align: left;">Deskripsi</th>
                        <th style="width: 15%; text-align: right;">Debet (Rp)</th>
                        <th style="width: 15%; text-align: right;">Kredit (Rp)</th>
                        <th style="width: 15%; text-align: right;">Saldo (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($group['jurnal'])): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted" style="padding: 20px;">Belum ada transaksi.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($group['jurnal'] as $item): ?>
                        <tr>
                            <td style="text-align: center;"><?= date('d/m/Y', strtotime($item['tanggal_transaksi'])) ?></td>
                            <td style="text-align: center;">AUTO</td>
                            <td style="text-align: left;"><?= esc($item['deskripsi_transaksi']) ?></td>
                            <td style="text-align: right;"><?= $item['debet'] > 0 ? number_format($item['debet'], 0, ',', '.') : '-' ?></td>
                            <td style="text-align: right;"><?= $item['kredit'] > 0 ? number_format($item['kredit'], 0, ',', '.') : '-' ?></td>
                            <td style="text-align: right; font-weight: bold;">
                                Rp <?= number_format($item['saldo'], 0, ',', '.') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align: right;">TOTAL</td>
                        <td style="text-align: right;">Rp <?= number_format($group['total_debet'], 0, ',', '.') ?></td>
                        <td style="text-align: right;">Rp <?= number_format($group['total_kredit'], 0, ',', '.') ?></td>
                        <td style="text-align: right;">Rp <?= number_format($group['saldo_akhir'], 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>
        <?php endforeach; ?>
    <?php endif; ?>
<?php else: ?>
    <?php if ($akunTerpilih): ?>
    <div class="info-akun">
        <h3>Akun: <?= esc($akunTerpilih['kode_akun']) ?> - <?= esc($akunTerpilih['nama_akun']) ?></h3>
        <p>Tipe: <?= esc($akunTerpilih['tipe_akun'] ?? '-') ?> | Saldo Akhir: Rp <?= number_format($bb['saldo_akhir'], 0, ',', '.') ?> (<?= ucfirst($bb['saldo_akhir_sisi'] ?? 'debet') ?>)</p>
    </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th style="width: 12%; text-align: center;">Tanggal</th>
                <th style="width: 10%; text-align: center;">No. Ref</th>
                <th style="width: 33%; text-align: left;">Deskripsi</th>
                <th style="width: 15%; text-align: right;">Debet (Rp)</th>
                <th style="width: 15%; text-align: right;">Kredit (Rp)</th>
                <?php if ($akunTerpilih): ?>
                <th style="width: 15%; text-align: right;">Saldo (Rp)</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($bb['jurnal'])): ?>
                <tr>
                    <td colspan="<?= $akunTerpilih ? '6' : '5' ?>" class="text-center text-muted" style="padding: 30px;">Belum ada transaksi pada periode ini.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($bb['jurnal'] as $item): ?>
                <tr>
                    <td style="text-align: center;"><?= date('d/m/Y', strtotime($item['tanggal_transaksi'])) ?></td>
                    <td style="text-align: center;">AUTO</td>
                    <td style="text-align: left;"><?= esc($item['deskripsi_transaksi']) ?></td>
                    <td style="text-align: right;"><?= $item['debet'] > 0 ? number_format($item['debet'], 0, ',', '.') : '-' ?></td>
                    <td style="text-align: right;"><?= $item['kredit'] > 0 ? number_format($item['kredit'], 0, ',', '.') : '-' ?></td>
                    <?php if ($akunTerpilih): ?>
                    <td style="text-align: right; font-weight: bold;">
                        Rp <?= number_format($item['saldo'], 0, ',', '.') ?>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align: right;">TOTAL</td>
                <td style="text-align: right;">Rp <?= number_format($bb['total_debet'], 0, ',', '.') ?></td>
                <td style="text-align: right;">Rp <?= number_format($bb['total_kredit'], 0, ',', '.') ?></td>
                <?php if ($akunTerpilih): ?>
                <td style="text-align: right;">Rp <?= number_format($bb['saldo_akhir'], 0, ',', '.') ?></td>
                <?php endif; ?>
            </tr>
        </tfoot>
    </table>
<?php endif; ?>

<?= $this->endSection() ?>
