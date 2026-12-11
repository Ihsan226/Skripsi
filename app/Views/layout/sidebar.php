<?php
$currentPage = service('uri')->getSegment(1) ?: 'dashboard';

$menuClass = static function (string $segment) use ($currentPage): string {
    return $currentPage === $segment ? 'sidebar-link active' : 'sidebar-link';
};
?>

<aside class="sidebar-fixed py-3" id="appSidebar">
    <div class="px-3 pb-2 d-none d-lg-block">
        <div class="layout-surface p-3 mb-3">
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-4 text-white flex-shrink-0" style="width: 48px; height: 48px; background: linear-gradient(135deg, #2f5be9 0%, #5d8bff 100%); box-shadow: 0 12px 24px rgba(47, 91, 233, 0.28);">
                    <i class="fa-solid fa-calculator"></i>
                </div>
                <div>
                    <div class="fw-bold text-dark" style="font-size: 15px; letter-spacing: 1px;">Dimsum Yummyy</div>
                    <div class="text-muted" style="font-size: 12px;">Kuliner Dimsum Terbaik</div>
                </div>
            </div>
        </div>
    </div>

    <div class="sidebar-title">Menu Utama</div>
    <a href="<?= base_url('dashboard') ?>" class="<?= $menuClass('dashboard') ?>">
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </a>
    <a href="<?= base_url('akun') ?>" class="<?= $menuClass('akun') ?>">
        <i class="fa-solid fa-list"></i>
        <span>Daftar Akun</span>
    </a>
    <a href="<?= base_url('transaksi') ?>" class="<?= $menuClass('transaksi') ?>">
        <i class="fa-solid fa-circle-plus"></i>
        <span>Input Transaksi</span>
    </a>

    <div class="sidebar-divider"></div>

    <div class="sidebar-title">Siklus Akuntansi</div>
    <a href="<?= base_url('jurnal') ?>" class="<?= $menuClass('jurnal') ?>">
        <i class="fa-regular fa-bookmark"></i>
        <span>Jurnal Umum</span>
    </a>
    <a href="<?= base_url('bukubesar') ?>" class="<?= $menuClass('bukubesar') ?>">
        <i class="fa-solid fa-book-open"></i>
        <span>Buku Besar</span>
    </a>
    <a href="<?= base_url('neraca') ?>" class="<?= $menuClass('neraca') ?>">
        <i class="fa-solid fa-scale-balanced"></i>
        <span>Neraca Saldo</span>
    </a>

    <div class="sidebar-divider"></div>

    <div class="sidebar-title">Laporan</div>
    <a href="<?= base_url('laporan') ?>" class="<?= $menuClass('laporan') ?>">
        <i class="fa-solid fa-chart-line"></i>
        <span>Laporan Keuangan</span>
    </a>

</aside>