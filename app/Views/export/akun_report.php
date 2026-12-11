<?= $this->extend('export/layout_print') ?>

<?= $this->section('report_content') ?>
<?php $akun = $akun ?? []; ?>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Kode Akun</th>
            <th>Nama Akun</th>
            <th>Tipe Akun</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($akun)): ?>
            <tr>
                <td colspan="4" class="text-center" style="padding: 20px;">Belum ada data akun yang terdaftar.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($akun as $index => $item): ?>
                <tr>
                    <td class="text-center"><?= $index + 1 ?></td>
                    <td class="text-center fw-bold"><?= esc($item['kode_akun']) ?></td>
                    <td><?= esc($item['nama_akun']) ?></td>
                    <td class="text-center"><?= esc($item['tipe_akun']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?= $this->endSection() ?>
