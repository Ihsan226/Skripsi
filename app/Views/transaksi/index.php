<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$transaksi = $transaksi ?? [];
$totalTransaksi = count($transaksi);
$totalNominal = 0;
foreach ($transaksi as $item) {
    $totalNominal += (float) ($item['jumlah_nominal'] ?? 0);
}
$formatRupiah = static fn (float|int $value): string => 'Rp ' . number_format((float) $value, 0, ',', '.');
?>

<div class="content-header d-flex flex-wrap align-items-start justify-content-between gap-3">
    <div>
        <div class="content-title">Input Transaksi</div>
        <p class="content-subtitle">Tambahkan transaksi keuangan baru atau telusuri transaksi yang sudah tercatat.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-4 bg-white shadow-sm">
            <i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Dashboard
        </a>
        <a href="<?= base_url('transaksi/tambah') ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="fa-solid fa-circle-plus me-2"></i>Tambah Transaksi
        </a>
    </div>
</div>

<?php if (session()->getFlashdata('pesan')) : ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i><?= esc(session()->getFlashdata('pesan')); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-xl-4 col-md-6">
        <div class="info-card bg-white p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-4 text-white flex-shrink-0" style="width: 48px; height: 48px; background: linear-gradient(135deg, #2458e8 0%, #60a5fa 100%);">
                    <i class="fa-solid fa-chart-column"></i>
                </div>
                <div>
                    <div class="text-uppercase text-muted fw-bold small">Total Transaksi</div>
                    <div class="fs-4 fw-bold text-dark mb-0"><?= esc($totalTransaksi) ?></div>
                    <div class="text-muted small">Data tercatat dalam jurnal</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="info-card bg-white p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-4 text-white flex-shrink-0" style="width: 48px; height: 48px; background: linear-gradient(135deg, #10b981 0%, #22c55e 100%);">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <div>
                    <div class="text-uppercase text-muted fw-bold small">Total Nilai</div>
                    <div class="fs-4 fw-bold text-success mb-0"><?= esc($formatRupiah($totalNominal)) ?></div>
                    <div class="text-muted small">Akumulasi nominal transaksi</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-12">
        <div class="info-card bg-white p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-4 text-white flex-shrink-0" style="width: 48px; height: 48px; background: linear-gradient(135deg, #f59e0b 0%, #fb7185 100%);">
                    <i class="fa-solid fa-bell"></i>
                </div>
                <div>
                    <div class="text-uppercase text-muted fw-bold small">Status Input</div>
                    <div class="fs-5 fw-bold text-primary mb-0">Siap menambah transaksi</div>
                    <div class="text-muted small">Gunakan tombol tambah untuk input baru</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section-card bg-white mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 px-4 py-3 border-bottom">
        <div>
            <h5 class="fw-bold mb-1">Daftar Transaksi (Inline)</h5>
            <p class="text-muted small mb-0">Filter cepat berdasarkan deskripsi dan tanggal transaksi.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary rounded-pill px-4 bg-white shadow-sm" id="clearTransactionFilters">
                <i class="fa-regular fa-circle-xmark me-2"></i>Bersihkan
            </button>
        </div>
    </div>

    <div class="p-4 border-bottom bg-white">
        <div class="row g-3 align-items-end">
            <div class="col-lg-5 col-md-6">
                <label class="form-label text-muted small fw-semibold">Cari Deskripsi</label>
                <input type="text" class="form-control rounded-4" id="transactionSearch" placeholder="Ketik untuk mencari...">
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label text-muted small fw-semibold">Dari Tanggal</label>
                <input type="date" class="form-control rounded-4" id="transactionStartDate">
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="form-label text-muted small fw-semibold">Sampai Tanggal</label>
                <input type="date" class="form-control rounded-4" id="transactionEndDate">
            </div>
            <div class="col-lg-1 col-md-6 d-grid">
                <button type="button" class="btn btn-outline-primary rounded-4" id="applyTransactionFilters">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 soft-table" id="transactionTable">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Tanggal</th>
                    <th>Deskripsi</th>
                    <th>Akun Debet</th>
                    <th>Akun Kredit</th>
                    <th>Jumlah</th>
                    <th class="text-center pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transaksi)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="fa-regular fa-file-lines fa-3x mb-3 opacity-25"></i>
                            <div>Belum ada transaksi yang tercatat.</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transaksi as $item): ?>
                        <tr data-transaction-row data-date="<?= esc($item['tanggal_transaksi'] ?? '') ?>" data-description="<?= esc(strtolower($item['deskripsi_transaksi'] ?? '')) ?>">
                            <td class="ps-4 fw-semibold text-secondary" data-transaction-date><?= esc(date('d/m/Y', strtotime($item['tanggal_transaksi'] ?? 'now'))) ?></td>
                            <td>
                                <div class="fw-semibold text-dark" data-transaction-description><?= esc($item['deskripsi_transaksi'] ?? '-') ?></div>
                                <div class="small text-muted">Input jurnal keuangan</div>
                            </td>
                            <td>
                                <span class="badge rounded-pill text-bg-success-subtle text-success px-3 py-2">
                                    <i class="fa-solid fa-arrow-up me-1"></i><?= esc($item['kode_akun_debet'] ?? '-') ?> - <?= esc($item['nama_akun_debet'] ?? '-') ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge rounded-pill text-bg-danger-subtle text-danger px-3 py-2">
                                    <i class="fa-solid fa-arrow-down me-1"></i><?= esc($item['kode_akun_kredit'] ?? '-') ?> - <?= esc($item['nama_akun_kredit'] ?? '-') ?>
                                </span>
                            </td>
                            <td class="fw-bold text-dark"><?= esc($formatRupiah($item['jumlah_nominal'] ?? 0)) ?></td>
                            <td class="pe-4">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="<?= base_url('transaksi/edit/' . $item['id_transaksi']) ?>" class="btn btn-outline-primary btn-sm rounded-3" title="Edit">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <a href="<?= base_url('transaksi/lihat/' . $item['id_transaksi']) ?>" class="btn btn-outline-info btn-sm rounded-3" title="Lihat">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('transaksi/hapus/' . $item['id_transaksi']) ?>"
                                       class="btn btn-outline-danger btn-sm rounded-3" title="Hapus"
                                       onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    (function () {
        const searchInput = document.getElementById('transactionSearch');
        const startDateInput = document.getElementById('transactionStartDate');
        const endDateInput = document.getElementById('transactionEndDate');
        const applyButton = document.getElementById('applyTransactionFilters');
        const clearButton = document.getElementById('clearTransactionFilters');
        const rows = Array.from(document.querySelectorAll('[data-transaction-row]'));

        const normalize = (value) => (value || '').toString().trim().toLowerCase();

        const applyFilters = () => {
            const term = normalize(searchInput.value);
            const start = startDateInput.value ? new Date(startDateInput.value + 'T00:00:00') : null;
            const end = endDateInput.value ? new Date(endDateInput.value + 'T23:59:59') : null;

            rows.forEach((row) => {
                const description = normalize(row.dataset.description);
                const rowDate = row.dataset.date ? new Date(row.dataset.date + 'T00:00:00') : null;

                const matchesTerm = !term || description.includes(term);
                const matchesStart = !start || (rowDate && rowDate >= start);
                const matchesEnd = !end || (rowDate && rowDate <= end);

                row.style.display = matchesTerm && matchesStart && matchesEnd ? '' : 'none';
            });
        };

        applyButton.addEventListener('click', applyFilters);
        [searchInput, startDateInput, endDateInput].forEach((input) => {
            input.addEventListener('keyup', applyFilters);
            input.addEventListener('change', applyFilters);
        });

        clearButton.addEventListener('click', () => {
            searchInput.value = '';
            startDateInput.value = '';
            endDateInput.value = '';
            applyFilters();
        });
    }());
</script>

<?= $this->endSection() ?>
