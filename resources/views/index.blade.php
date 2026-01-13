<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris - Kelola Inventaris</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #fafaf8;
            color: #1b1b18;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 32px;
        }

        .header-section {
            margin-bottom: 32px;
        }

        .header-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .header-subtitle {
            color: #706f6c;
            font-size: 14px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 8px;
            border: 1px solid #e3e3e0;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .stat-header {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .icon-box {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 20px;
        }

        .icon-box.blue {
            background: #dbeafe;
            color: #4f46e5;
        }

        .icon-box.red {
            background: #fee2e2;
            color: #ef4444;
        }

        .icon-box.green {
            background: #dcfce7;
            color: #10b981;
        }

        .icon-box.purple {
            background: #f3e8ff;
            color: #a855f7;
        }

        .stat-label {
            color: #706f6c;
            font-size: 14px;
            font-weight: 500;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 600;
        }

        .stat-value.blue {
            color: #4f46e5;
        }

        .stat-value.red {
            color: #ef4444;
        }

        .stat-value.green {
            color: #10b981;
        }

        .stat-value.purple {
            color: #a855f7;
        }

        .search-and-button {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            gap: 16px;
        }

        .search-wrapper {
            flex: 1;
            max-width: 600px;
        }

        .search-input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e3e3e0;
            border-radius: 6px;
            font-size: 14px;
            background: #f9f9f8;
        }

        .search-input::placeholder {
            color: #a5a3a0;
        }

        .btn-tambah {
            background: #1b1b18;
            color: white;
            padding: 10px 24px;
            border-radius: 6px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            white-space: nowrap;
        }

        .btn-tambah:hover {
            background: #2a2a26;
        }

        .table-container {
            background: white;
            border: 1px solid #e3e3e0;
            border-radius: 8px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #fafaf8;
            padding: 14px 16px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            color: #1b1b18;
            border-bottom: 1px solid #e3e3e0;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #e3e3e0;
            font-size: 14px;
            color: #1b1b18;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-tersedia {
            background: #1b1b18;
            color: white;
        }

        .status-rendah {
            background: #f3f4f6;
            color: #1b1b18;
            border: 1px solid #e5e7eb;
        }

        .action-icons {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border: none;
            background: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .edit-btn {
            color: #4f46e5;
        }

        .delete-btn {
            color: #ef4444;
        }

        @media (max-width: 768px) {
            .search-and-button {
                flex-direction: column;
            }

            .search-wrapper {
                max-width: 100%;
            }

            .btn-tambah {
                width: 100%;
                justify-content: center;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            table {
                font-size: 12px;
            }

            td, th {
                padding: 10px 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header-section">
            <h1 class="header-title">Inventaris</h1>
            <p class="header-subtitle">kelola inventaris</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="icon-box blue">📦</div>
                    <div>
                        <div class="stat-label">Total Item</div>
                    </div>
                </div>
                <div class="stat-value blue">{{ $total_item }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="icon-box red">⚠️</div>
                    <div>
                        <div class="stat-label">Peringatan Stok Rendah</div>
                    </div>
                </div>
                <div class="stat-value red">{{ $peringatan_stok }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="icon-box green">💵</div>
                    <div>
                        <div class="stat-label">Total Nilai</div>
                    </div>
                </div>
                <div class="stat-value green">Rp{{ number_format($total_nilai, 0, ',', '.') }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="icon-box purple">📊</div>
                    <div>
                        <div class="stat-label">Kategori</div>
                    </div>
                </div>
                <div class="stat-value purple">{{ $kategori_count }}</div>
            </div>
        </div>

        <!-- Search and Add Button -->
        <div class="search-and-button">
            <div class="search-wrapper">
                <input type="text" class="search-input" placeholder="Cari berdasarkan nama, SKU, atau kategori...">
            </div>
            <button class="btn-tambah">
                <span>+</span>
                Tambah Item
            </button>
        </div>

        <!-- Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>SKU</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Stok Min</th>
                        <th>Harga</th>
                        <th>Supplier</th>
                        <th>Status</th>
                        <th>Terakhir Diperbarui</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inventaris as $item)
                    <tr>
                        <td>{{ $item->nama_produk }}</td>
                        <td>{{ $item->sku }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>{{ $item->stok_min }}</td>
                        <td>Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>{{ $item->supplier }}</td>
                        <td>
                            <span class="status-badge @if($item->status === 'Tersedia') status-tersedia @else status-rendah @endif">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td>{{ $item->terakhir_diperbarui ? $item->terakhir_diperbarui->format('M d, Y') : 'N/A' }}</td>
                        <td>
                            <div class="action-icons">
                                <button class="action-btn edit-btn" title="Edit">✏️</button>
                                <button class="action-btn delete-btn" title="Hapus">🗑️</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" style="text-align: center; padding: 32px;">Tidak ada data inventaris</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
