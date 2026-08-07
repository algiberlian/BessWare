<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pergerakan Stok - BessWare</title>
    <style>
        body { font-family: sans-serif; font-size: 10pt; color: #333; }
        .header-table { width: 100%; border-collapse: collapse; border-bottom: 2px solid #0d6efd; padding-bottom: 10px; margin-bottom: 15px; }
        .brand-title { font-size: 18pt; font-weight: bold; color: #0d6efd; }
        .brand-subtitle { font-size: 9pt; color: #6c757d; }
        .doc-title { text-align: right; font-size: 13pt; font-weight: bold; text-transform: uppercase; }
        .doc-meta { text-align: right; font-size: 8pt; color: #6c757d; }
        
        .data-table { width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 20px; }
        .data-table th { background-color: #0d6efd; color: #ffffff; font-weight: bold; font-size: 9pt; padding: 8px; border: 1px solid #0d6efd; text-align: left; }
        .data-table td { padding: 7px; border: 1px solid #dee2e6; font-size: 8.5pt; }
        .data-table tr:nth-child(even) { background-color: #f8f9fa; }
        
        .badge { padding: 3px 6px; font-size: 8pt; font-weight: bold; border-radius: 4px; }
        .badge-masuk { background-color: #d1e7dd; color: #0f5132; }
        .badge-keluar { background-color: #f8d7da; color: #842029; }
        
        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .summary-table td { width: 33.3%; padding: 10px; background-color: #f8f9fa; border: 1px solid #dee2e6; text-align: center; }
        
        .footer-table { width: 100%; margin-top: 30px; border-collapse: collapse; }
        .footer-table td { width: 50%; text-align: center; font-size: 9pt; vertical-align: bottom; }
        .signature-title { height: 35px; vertical-align: top; }
        .signature-space { height: 60px; }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td>
                <div class="brand-title">BessWare</div>
                <div class="brand-subtitle">Warehouse Management System</div>
            </td>
            <td>
                <div class="doc-title">Laporan Pergerakan Stok</div>
                <div class="doc-meta">Tanggal Cetak: <?= $tglCetak; ?> | Oleh: <?= esc($username); ?></div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Waktu</th>
                <th style="width: 15%;">SKU</th>
                <th style="width: 25%;">Nama Barang</th>
                <th style="width: 10%;">Tipe</th>
                <th style="width: 8%;">Jumlah</th>
                <th style="width: 17%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($logs)) : ?>
                <?php $no = 1; foreach ($logs as $log) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= esc($log['created_at']); ?></td>
                        <td><strong><?= esc($log['sku']); ?></strong></td>
                        <td><?= esc($log['nama_barang']); ?></td>
                        <td>
                            <span class="badge <?= $log['tipe'] === 'Masuk' ? 'badge-masuk' : 'badge-keluar'; ?>">
                                <?= esc($log['tipe']); ?>
                            </span>
                        </td>
                        <td><?= esc($log['jumlah']); ?></td>
                        <td><?= esc($log['keterangan']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada log transaksi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <table class="summary-table">
        <tr>
            <td>
                <small style="color: #6c757d;">TOTAL TRANSAKSI</small><br>
                <strong><?= count($logs); ?></strong>
            </td>
            <td>
                <small style="color: #6c757d;">TOTAL BARANG MASUK</small><br>
                <strong style="color: #0f5132;"><?= $totalMasuk; ?> Pcs</strong>
            </td>
            <td>
                <small style="color: #6c757d;">TOTAL BARANG KELUAR</small><br>
                <strong style="color: #842029;"><?= $totalKeluar; ?> Pcs</strong>
            </td>
        </tr>
    </table>

    <table class="footer-table">
        <tr>
            <td class="signature-title">
                <p style="margin: 0;">Petugas Gudang / Admin</p>
            </td>
            <td class="signature-title">
                <p style="margin: 0;">mengetahui,<br>management / supervisor</p>
            </td>
        </tr>
        <tr>
            <td>
                <div class="signature-space"></div>
                <p style="margin: 0;"><strong>( .................................... )</strong></p>
            </td>
            <td>
                <div class="signature-space"></div>
                <p style="margin: 0;"><strong>( .................................... )</strong></p>
            </td>
        </tr>
    </table>

</body>
</html>