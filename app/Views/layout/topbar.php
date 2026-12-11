<?php
$months = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
];

// Ambil tanggal yang dipilih dari session (di-set oleh dashboard controller)
// Fallback ke tanggal hari ini
$topbarSelectedDate = session()->get('dashboard_selected_date') ?? date('Y-m-d');
$topbarTs           = strtotime($topbarSelectedDate);
$topbarDay          = date('d', $topbarTs);
$topbarMonthName    = $months[(int) date('n', $topbarTs)];
$topbarYear         = date('Y', $topbarTs);

$userName  = session()->get('nama_depan') ?? 'Ihsan Ahmad';
$userEmail = session()->get('email') ?? 'ihsanahmad660@gmail.com';

// Deteksi apakah kita sedang di halaman dashboard
$currentUri    = service('uri');
$isDashboard   = $currentUri->getSegment(1) === 'dashboard' || $currentUri->getSegment(1) === '';
?>

<nav class="topbar-fixed d-flex align-items-center px-3 px-lg-4 justify-content-between">
    <div class="d-flex align-items-center gap-2 gap-lg-3">
        <!-- Hamburger button — hanya muncul di mobile/tablet -->
        <button id="sidebarToggleBtn"
                class="sidebar-toggle-btn"
                aria-label="Buka menu"
                aria-expanded="false"
                aria-controls="appSidebar">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="app-shell-title">
            Dimsum Yummyy
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 gap-lg-3 ms-auto">
        <div class="topbar-pill white d-none d-md-inline-flex" id="topbarDateBtn" style="cursor: pointer; user-select: none;" title="Pilih Tanggal">
            <i class="fa-regular fa-calendar-days"></i>
            <span id="topbarDateDisplay"><?= $topbarDay ?> <?= esc($topbarMonthName) ?> <?= $topbarYear ?></span>
        </div>
        <input type="date" id="topbarDatePicker" value="<?= esc($topbarSelectedDate) ?>"
               style="position: fixed; top: -100px; left: -100px; width: 1px; height: 1px; opacity: 0.01; z-index: -1; pointer-events: none;">

        <div class="topbar-pill soft">
            <i class="fa-regular fa-clock"></i>
            <span data-live-clock><?= date('H:i') ?></span>
        </div>

        <div class="dropdown">
            <button class="profile-toggle dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa-regular fa-circle-user"></i>
                <span class="text-truncate" style="max-width: 160px;"><?= esc($userName) ?></span>
                <i class="fa-solid fa-angle-down small"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end profile-menu">
                <div class="profile-menu-header">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($userName) ?>&background=2458e8&color=fff&bold=true&rounded=true&size=160" alt="Profil" class="profile-avatar mb-3">
                    <div class="fw-bold fs-5 text-dark"><?= esc($userName) ?></div>
                    <div class="profile-menu-muted text-truncate"><?= esc($userEmail) ?></div>
                    <a href="<?= base_url('profiles') ?>" class="btn btn-outline-primary rounded-pill px-4 mt-3 w-100">Kelola Profil</a>
                </div>
                <div class="profile-menu-divider"></div>
                <a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>">
                    <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<script>
(function () {
    const btn     = document.getElementById('topbarDateBtn');
    const picker  = document.getElementById('topbarDatePicker');
    const display = document.getElementById('topbarDateDisplay');

    const monthsId = ['Januari','Februari','Maret','April','Mei','Juni',
                      'Juli','Agustus','September','Oktober','November','Desember'];

    if (!btn || !picker || !display) return;

    function positionPicker() {
        const rect = btn.getBoundingClientRect();
        picker.style.position  = 'fixed';
        picker.style.top       = rect.bottom + 'px';
        picker.style.left      = (rect.left + rect.width / 2) + 'px';
        picker.style.width     = rect.width + 'px';
        picker.style.height    = '1px';
        picker.style.opacity   = '0.01';
        picker.style.overflow  = 'hidden';
        picker.style.border    = 'none';
        picker.style.padding   = '0';
        picker.style.margin    = '0';
        picker.style.visibility   = 'visible';
        picker.style.zIndex       = '9999';
        picker.style.pointerEvents = 'none';
        picker.style.transform    = 'translateX(-50%)';
    }

    positionPicker();
    window.addEventListener('resize', positionPicker);
    window.addEventListener('scroll', positionPicker);

    btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        positionPicker();
        try {
            picker.showPicker();
        } catch (err) {
            picker.style.opacity      = '1';
            picker.style.height       = 'auto';
            picker.style.pointerEvents = 'auto';
            picker.focus();
            picker.click();
            setTimeout(function () {
                picker.style.opacity      = '0.01';
                picker.style.height       = '1px';
                picker.style.pointerEvents = 'none';
            }, 100);
        }
    });

    picker.addEventListener('change', function () {
        if (!this.value) return;

        const parts = this.value.split('-');
        const year  = parseInt(parts[0], 10);
        const month = parseInt(parts[1], 10) - 1;
        const day   = parseInt(parts[2], 10);

        // Perbarui label display
        display.textContent = String(day).padStart(2, '0') + ' ' + monthsId[month] + ' ' + year;

        // Redirect ke dashboard dengan filter bulan yang dipilih
        const bulanStr = parts[0] + '-' + parts[1]; // format YYYY-MM
        window.location.href = '<?= base_url('dashboard') ?>?bulan=' + bulanStr;
    });
}());
</script>