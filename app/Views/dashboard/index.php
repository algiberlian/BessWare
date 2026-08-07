<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BessWare</title>
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        .modal {
            z-index: 1060 !important;
        }
        .modal-backdrop {
            z-index: 1050 !important;
        }
    </style>
</head>
<body class="bg-light">

    <!-- Navbar Header -->
    <nav class="navbar navbar-expand-lg navbar-white bg-white shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="/dashboard">
                <i class="bi bi-box-seam me-2"></i>Dashboard BessWare
            </a>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-secondary-subtle text-dark border px-3 py-2">
                    <i class="bi bi-person-fill me-1"></i><?= esc($username); ?> (<strong><?= esc($role); ?></strong>)
                </span>
                <a href="/logout" class="btn btn-outline-danger btn-sm">Keluar</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        
        <!-- Flash Alert Message -->
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- BARIS 1: DASHBOARD STOK & FORM BARANG MASUK/KELUAR -->
        <div class="row g-4">
            <!-- 1. DASHBOARD STOK BARANG -->
            <div class="<?= $role === 'Admin' ? 'col-lg-6' : 'col-12'; ?>">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title fw-bold mb-0 text-primary">
                                <i class="bi bi-boxes me-2"></i>Stok Barang
                            </h5>
                            
                            <!-- FORM PENCARIAN STOK BARANG (INDEPENDEN) -->
                            <form action="<?= base_url('dashboard'); ?>" method="get" class="d-flex" style="max-width: 240px;">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="search_product" class="form-control" placeholder="Ketik kata kunci..." value="<?= esc($search_product ?? ''); ?>">
                                    <button class="btn btn-outline-secondary" type="submit">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>SKU</th>
                                        <th>Nama Barang</th>
                                        <th class="text-end">Stok Current</th>
                                        <?php if ($role === 'Admin') : ?>
                                            <th class="text-center">Aksi</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody id="tableProductBody">
                                    <?php if (empty($products)) : ?>
                                        <tr>
                                            <td colspan="<?= $role === 'Admin' ? '4' : '3'; ?>" class="text-center text-muted py-3">
                                                Data barang tidak ditemukan.
                                            </td>
                                        </tr>
                                    <?php endif; ?>

                                    <?php foreach ($products as $item) : ?>
                                        <tr>
                                            <td><span class="badge bg-secondary-subtle text-dark border"><?= esc($item['sku']); ?></span></td>
                                            <td><?= esc($item['nama_barang']); ?></td>
                                            <td class="text-end fw-bold fs-6"><?= esc($item['stok']); ?></td>
                                            
                                            <?php if ($role === 'Admin') : ?>
                                                <td class="text-center">
                                                    <button type="button" 
                                                            class="btn btn-sm btn-outline-warning me-1 btn-edit-master" 
                                                            data-id="<?= $item['id']; ?>" 
                                                            data-product-id="<?= $item['id']; ?>" 
                                                            data-stok="<?= $item['stok']; ?>">
                                                        Edit
                                                    </button>
                                                    <form action="/product/delete/<?= $item['id']; ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini? Semua log transaksi terkait juga akan terpengaruh.');">
                                                        <?= csrf_field(); ?>
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                                    </form>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- NAVIGASI PAGINATION STOK BARANG -->
                        <div class="d-flex justify-content-end mt-3">
                            <?= $pager_product->only(['search_product', 'search_log'])->links('products', 'bootstrap_pagination') ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. FORM BARANG MASUK & KELUAR (HANYA DITAMPILKAN JIKA ROLE = ADMIN) -->
            <?php if ($role === 'Admin') : ?>
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title fw-bold mb-0 text-primary">
                                    <i class="bi bi-arrow-down-up me-1"></i> Barang Masuk & Keluar
                                </h5>
                                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
                                    <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                                </button>
                            </div>

                            <form action="/stock/update" method="post">
                                <?= csrf_field(); ?>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Pilih Barang</label>
                                    <select name="product_id" class="form-select" required>
                                        <option value="">-- Pilih Barang --</option>
                                        <?php foreach ($products as $p): ?>
                                            <option value="<?= $p['id']; ?>"><?= esc($p['nama_barang']); ?> (Stok: <?= esc($p['stok']); ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Tipe Transaksi</label>
                                    <select name="tipe" class="form-select" required>
                                        <option value="Masuk">Barang Masuk (+)</option>
                                        <option value="Keluar">Barang Keluar (-)</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Jumlah</label>
                                    <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Keterangan / Catatan</label>
                                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Restok supplier / Kirim ke outlet..."></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 fw-bold">
                                    <i class="bi bi-download me-1"></i> Simpan Transaksi
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- 3. TABEL LOG TRACKING PERGERAKAN BARANG -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title fw-bold mb-0 text-primary">
                                <i class="bi bi-list-check me-2"></i>Log Tracking Pergerakan Barang <?= ($role === 'Admin') ? '(Admin Access)' : ''; ?>
                            </h5>

                            <div class="d-flex gap-2">
                                <!-- FORM PENCARIAN LOG TRACKING (INDEPENDEN) -->
                                <form action="<?= base_url('dashboard'); ?>" method="get" class="d-flex" style="max-width: 240px;">
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="search_log" class="form-control" placeholder="Ketik kata kunci..." value="<?= esc($search_log ?? ''); ?>">
                                        <button class="btn btn-outline-secondary" type="submit">
                                            <i class="bi bi-search"></i>
                                        </button>
                                    </div>
                                </form>
                                <a href="/dashboard/exportPdf" target="_blank" class="btn btn-danger btn-sm text-nowrap">
                                    <i class="bi bi-file-earmark-pdf me-1"></i> Cetak Laporan PDF
                                </a>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Waktu</th>
                                        <th>SKU</th>
                                        <th>Nama Barang</th>
                                        <th>Tipe</th>
                                        <th>Jumlah</th>
                                        <th>Keterangan</th>
                                        <?php if ($role === 'Admin') : ?>
                                            <th class="text-center">Aksi</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody id="tableLogBody">
                                    <?php if (empty($stock_logs)) : ?>
                                        <tr>
                                            <td colspan="<?= $role === 'Admin' ? '7' : '6'; ?>" class="text-center text-muted py-4">Belum ada riwayat transaksi.</td>
                                        </tr>
                                    <?php endif; ?>

                                    <?php foreach ($stock_logs as $log) : ?>
                                        <tr>
                                            <td><?= esc($log['created_at']); ?></td>
                                            <td><span class="badge bg-secondary-subtle text-dark border"><?= esc($log['sku']); ?></span></td>
                                            <td><?= esc($log['nama_barang']); ?></td>
                                            <td>
                                                <?php if ($log['tipe'] === 'Masuk') : ?>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Masuk</span>
                                                <?php else : ?>
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Keluar</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><strong><?= esc($log['jumlah']); ?></strong></td>
                                            <td><?= esc($log['keterangan']); ?></td>
                                            
                                            <?php if ($role === 'Admin') : ?>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal" data-bs-target="#editModal<?= $log['id']; ?>">
                                                        Edit
                                                    </button>
                                                    <form action="/log/delete/<?= $log['id']; ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus log ini? Stok barang akan disesuaikan secara otomatis.');">
                                                        <?= csrf_field(); ?>
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                                    </form>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- NAVIGASI PAGINATION LOG TRACKING -->
                        <div class="d-flex justify-content-end mt-3">
                            <?= $pager_log->only(['search_product', 'search_log'])->links('logs', 'bootstrap_pagination') ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- ================= MODAL SECTION ================= -->

    <!-- 1. MODAL EDIT STOK BARANG -->
    <?php if ($role === 'Admin' && !empty($products)) : ?>
        <div class="modal fade" id="modalEditBarangMaster" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title fw-bold">Edit Barang Master</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?= base_url('stock/updateMaster'); ?>" method="post">
                        <?= csrf_field(); ?>
                        <div class="modal-body">
                            <input type="hidden" name="id" id="edit_master_id">

                            <div class="mb-3">
                                <label for="edit_master_product_id" class="form-label fw-semibold">Pilih Barang</label>
                                <select class="form-select" name="product_id" id="edit_master_product_id" required>
                                    <option value="" disabled selected>-- Pilih Barang --</option>
                                    <?php foreach ($products as $p) : ?>
                                        <option value="<?= $p['id']; ?>">
                                            <?= esc($p['sku']); ?> - <?= esc($p['nama_barang']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="edit_master_stok" class="form-label fw-semibold">Jumlah Stok Current</label>
                                <input type="number" min="0" class="form-control" name="stok" id="edit_master_stok" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning fw-bold">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- 2. MODAL EDIT LOG TRACKING -->
    <?php if ($role === 'Admin' && !empty($stock_logs)) : ?>
        <?php foreach ($stock_logs as $log) : ?>
            <div class="modal fade" id="editModal<?= $log['id']; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="/log/update/<?= $log['id']; ?>" method="post">
                            <?= csrf_field(); ?>
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">Edit Log Tracking (SKU: <?= esc($log['sku']); ?>)</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Pilih Barang</label>
                                    <select name="product_id" class="form-select" required>
                                        <?php foreach ($products as $item) : ?>
                                            <option value="<?= $item['id']; ?>" <?= ($item['sku'] === $log['sku']) ? 'selected' : ''; ?>>
                                                <?= esc($item['sku']); ?> - <?= esc($item['nama_barang']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tipe Transaksi</label>
                                    <select name="tipe" class="form-select" required>
                                        <option value="Masuk" <?= $log['tipe'] === 'Masuk' ? 'selected' : ''; ?>>Masuk (+)</option>
                                        <option value="Keluar" <?= $log['tipe'] === 'Keluar' ? 'selected' : ''; ?>>Keluar (-)</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Jumlah</label>
                                    <input type="number" name="jumlah" class="form-control" value="<?= esc($log['jumlah']); ?>" min="1" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Keterangan</label>
                                    <textarea name="keterangan" class="form-control" rows="2"><?= esc($log['keterangan']); ?></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary btn-sm fw-bold">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- 3. MODAL TAMBAH BARANG BARU -->
    <?php if ($role === 'Admin') : ?>
        <div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-box-seam me-2"></i>Tambah Barang Baru
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="/dashboard/createProduct" method="post">
                        <?= csrf_field(); ?>
                        <div class="modal-body">
                            <div class="mb-3">
                               <label class="form-label fw-bold">SKU Barang (Otomatis)</label>
                                <input type="text" class="form-control bg-light" value="<?= esc($next_sku); ?>" readonly required>
                                <small class="text-muted">Kode SKU dibuat otomatis oleh sistem.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Barang</label>
                                <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Keyboard Wireless" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Stok Awal</label>
                                <input type="number" name="stok_awal" class="form-control" min="1" value="1" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Keterangan / Catatan</label>
                                <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan opsional..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i> Simpan Barang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript Live Auto-Submit Search & Modal Edit -->
    <script>
    document.addEventListener("DOMContentLoaded", function () {

        function setupAutoSearch(inputId) {
            const input = document.querySelector(`input[name="${inputId}"]`);
            if (!input) return;

            let timer;

            // Fokus kembali ke input & tempatkan kursor di ujung jika parameter ada di URL
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has(inputId)) {
                input.focus();
                const valLength = input.value.length;
                input.setSelectionRange(valLength, valLength);
            }

            input.addEventListener("input", function () {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    // Jika teks dihapus total hingga kosong, reset ke URL dashboard bersih
                    if (input.value.trim() === "") {
                        window.location.href = "<?= base_url('dashboard'); ?>";
                    } else {
                        input.closest("form").submit();
                    }
                }, 400);
            });
        }

        // Jalankan auto-submit untuk kedua kolom pencarian
        setupAutoSearch("search_product");
        setupAutoSearch("search_log");

        // Trigger Modal Edit Barang Master
        const editMasterButtons = document.querySelectorAll('.btn-edit-master');
    
        editMasterButtons.forEach(button => {
            button.addEventListener('click', function () {
                const id        = this.getAttribute('data-id');
                const productId = this.getAttribute('data-product-id');
                const stok      = this.getAttribute('data-stok');

                document.getElementById('edit_master_id').value = id;
                document.getElementById('edit_master_product_id').value = productId;
                document.getElementById('edit_master_stok').value = stok;

                const modal = new bootstrap.Modal(document.getElementById('modalEditBarangMaster'));
                modal.show();
            });
        });
    });
    </script>
</body>
</html>