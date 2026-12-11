<div class="kop-laporan">
    <div class="kop-nama">Dimsum Yummyy</div>
    <div class="kop-subtitle">Sistem Pencatatan Keuangan</div>
    <div class="kop-laporan-title"><?= esc($nama_laporan ?? 'Laporan') ?></div>
    <div class="kop-meta">
        Periode: <?= esc($periode ?? 'Semua Periode') ?> &nbsp;&bull;&nbsp; Dicetak: <?= esc($tanggal_cetak ?? date('d F Y')) ?>
    </div>
</div>
