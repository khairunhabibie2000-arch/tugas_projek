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

        /* highlight for newly added row */
        .highlight-row {
            animation: highlightFlash 2.5s ease-in-out;
        }

        @keyframes highlightFlash {
            0% { background: #fff7ed; }
            50% { background: #fffbe6; }
            100% { background: transparent; }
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
            <button id="openAddBtn" type="button" class="btn-tambah">
                <span>+</span>
                Tambah Item
            </button>
        </div>

        {{-- Success message --}}
        @if(session('success'))
            <div style="margin-bottom:16px;padding:12px 16px;background:#ecfdf5;border:1px solid #d1fae5;border-radius:6px;color:#065f46;">
                {{ session('success') }}
            </div>
        @endif

        <!-- Add Item Modal -->
        <div id="modalAdd" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);align-items:center;justify-content:center;padding:24px;z-index:1000;">
            <div style="background:#fff;width:720px;max-width:100%;border-radius:8px;padding:24px;box-shadow:0 10px 30px rgba(0,0,0,0.2);position:relative;">
                <button id="closeAddBtn" type="button" style="position:absolute;right:16px;top:12px;border:none;background:transparent;font-size:18px;cursor:pointer;">✕</button>
                <h3 style="font-size:20px;margin-bottom:12px;font-weight:700;">Tambah Item Baru</h3>
                <form method="POST" action="{{ route('inventaris.store') }}">
                    @csrf
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;">Nama Produk *</label>
                            <input name="nama_produk" value="{{ old('nama_produk') }}" placeholder="contoh: Mouse Nirkabel" style="width:100%;padding:10px;border:1px solid #e6e6e6;border-radius:6px;">
                            @error('nama_produk')<div style="color:#b91c1c;font-size:13px;margin-top:6px;">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;">SKU *</label>
                            <input name="sku" value="{{ old('sku') }}" placeholder="contoh: WM-001" style="width:100%;padding:10px;border:1px solid #e6e6e6;border-radius:6px;">
                            @error('sku')<div style="color:#b91c1c;font-size:13px;margin-top:6px;">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;">Kategori *</label>
                            <input name="kategori" value="{{ old('kategori') }}" placeholder="contoh: Elektronik" style="width:100%;padding:10px;border:1px solid #e6e6e6;border-radius:6px;">
                            @error('kategori')<div style="color:#b91c1c;font-size:13px;margin-top:6px;">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;">Supplier *</label>
                            <input name="supplier" value="{{ old('supplier') }}" placeholder="contoh: TechSupply Co" style="width:100%;padding:10px;border:1px solid #e6e6e6;border-radius:6px;">
                            @error('supplier')<div style="color:#b91c1c;font-size:13px;margin-top:6px;">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;">Jumlah *</label>
                            <input name="jumlah" type="number" value="{{ old('jumlah') }}" placeholder="contoh: 100" style="width:100%;padding:10px;border:1px solid #e6e6e6;border-radius:6px;">
                            @error('jumlah')<div style="color:#b91c1c;font-size:13px;margin-top:6px;">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;">Level Stok Minimum *</label>
                            <input name="stok_min" type="number" value="{{ old('stok_min') }}" placeholder="contoh: 20" style="width:100%;padding:10px;border:1px solid #e6e6e6;border-radius:6px;">
                            @error('stok_min')<div style="color:#b91c1c;font-size:13px;margin-top:6px;">{{ $message }}</div>@enderror
                        </div>

                        <div style="grid-column:span 2;">
                            <label style="display:block;font-weight:600;margin-bottom:6px;">Harga (Rp) *</label>
                            <input name="harga" type="number" value="{{ old('harga') }}" placeholder="contoh: 450000" style="width:100%;padding:10px;border:1px solid #e6e6e6;border-radius:6px;">
                            @error('harga')<div style="color:#b91c1c;font-size:13px;margin-top:6px;">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:18px;">
                        <button type="button" id="cancelAddBtn" style="background:#fff;border:1px solid #e6e6e6;padding:8px 16px;border-radius:8px;cursor:pointer;">Batal</button>
                        <button type="submit" style="background:#0b1020;color:#fff;padding:8px 18px;border-radius:8px;border:none;cursor:pointer;">Tambah Item</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Item Modal -->
        <div id="modalEdit" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);align-items:center;justify-content:center;padding:24px;z-index:1000;">
            <div style="background:#fff;width:720px;max-width:100%;border-radius:8px;padding:24px;box-shadow:0 10px 30px rgba(0,0,0,0.2);position:relative;">
                <button id="closeEditBtn" type="button" style="position:absolute;right:16px;top:12px;border:none;background:transparent;font-size:18px;cursor:pointer;">✕</button>
                <h3 style="font-size:20px;margin-bottom:12px;font-weight:700;">Edit Item</h3>
                <form id="editForm" method="POST" action="">
                    @csrf
                    <input type="hidden" name="_method" value="PATCH">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;">Nama Produk *</label>
                            <input id="edit_nama_produk" name="nama_produk" placeholder="contoh: Mouse Nirkabel" style="width:100%;padding:10px;border:1px solid #e6e6e6;border-radius:6px;">
                        </div>
                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;">SKU *</label>
                            <input id="edit_sku" name="sku" placeholder="contoh: WM-001" style="width:100%;padding:10px;border:1px solid #e6e6e6;border-radius:6px;">
                        </div>

                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;">Kategori *</label>
                            <input id="edit_kategori" name="kategori" placeholder="contoh: Elektronik" style="width:100%;padding:10px;border:1px solid #e6e6e6;border-radius:6px;">
                        </div>
                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;">Supplier *</label>
                            <input id="edit_supplier" name="supplier" placeholder="contoh: TechSupply Co" style="width:100%;padding:10px;border:1px solid #e6e6e6;border-radius:6px;">
                        </div>

                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;">Jumlah *</label>
                            <input id="edit_jumlah" name="jumlah" type="number" placeholder="contoh: 100" style="width:100%;padding:10px;border:1px solid #e6e6e6;border-radius:6px;">
                        </div>
                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;">Level Stok Minimum *</label>
                            <input id="edit_stok_min" name="stok_min" type="number" placeholder="contoh: 20" style="width:100%;padding:10px;border:1px solid #e6e6e6;border-radius:6px;">
                        </div>

                        <div style="grid-column:span 2;">
                            <label style="display:block;font-weight:600;margin-bottom:6px;">Harga (Rp) *</label>
                            <input id="edit_harga" name="harga" type="number" placeholder="contoh: 450000" style="width:100%;padding:10px;border:1px solid #e6e6e6;border-radius:6px;">
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:18px;">
                        <button type="button" id="cancelEditBtn" style="background:#fff;border:1px solid #e6e6e6;padding:8px 16px;border-radius:8px;cursor:pointer;">Batal</button>
                        <button type="submit" style="background:#0b1020;color:#fff;padding:8px 18px;border-radius:8px;border:none;cursor:pointer;">Perbarui Item</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div id="modalDelete" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);align-items:center;justify-content:center;padding:24px;z-index:1000;">
            <div style="background:#fff;width:600px;max-width:100%;border-radius:8px;padding:20px;box-shadow:0 10px 30px rgba(0,0,0,0.2);position:relative;">
                <button id="closeDeleteBtn" type="button" style="position:absolute;right:12px;top:8px;border:none;background:transparent;font-size:18px;cursor:pointer;">✕</button>
                <h3 style="font-size:20px;margin-bottom:8px;font-weight:700;">Hapus Item</h3>
                <p id="deleteMessage" style="color:#4b5563;margin-bottom:18px;">Apakah Anda yakin ingin menghapus item ini? Tindakan ini tidak dapat dibatalkan.</p>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    <input type="hidden" name="_method" value="DELETE">
                    <div style="display:flex;gap:12px;justify-content:flex-end;">
                        <button type="button" id="cancelDeleteBtn" style="background:#fff;border:1px solid #e6e6e6;padding:8px 16px;border-radius:8px;cursor:pointer;">Batal</button>
                        <button type="submit" style="background:#0b1020;color:#fff;padding:8px 16px;border-radius:8px;border:none;cursor:pointer;">Hapus</button>
                    </div>
                </form>
            </div>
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
                    <tr id="row-{{ $item->id }}"
                        data-id="{{ $item->id }}"
                        data-nama="{{ $item->nama_produk }}"
                        data-sku="{{ $item->sku }}"
                        data-kategori="{{ $item->kategori }}"
                        data-jumlah="{{ $item->jumlah }}"
                        data-stok_min="{{ $item->stok_min }}"
                        data-harga="{{ $item->harga }}"
                        data-supplier="{{ $item->supplier }}"
                        data-status="{{ $item->status }}"
                        @if(isset($new_id) && $new_id == $item->id) class="highlight-row" @endif>
                        <td>{{ $item->nama_produk }}</td>
                        <td>{{ $item->sku }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>{{ $item->stok_min }}</td>
                        <td>Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>{{ $item->supplier }}</td>
                        <td>
                            @php
                                $displayStatus = $item->jumlah < $item->stok_min ? 'Stok Rendah' : 'Tersedia';
                            @endphp
                            <span class="status-badge @if($displayStatus === 'Tersedia') status-tersedia @else status-rendah @endif">
                                {{ $displayStatus }}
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
    <script>
        (function(){
            const openBtn = document.getElementById('openAddBtn');
            const modal = document.getElementById('modalAdd');
            const closeBtn = document.getElementById('closeAddBtn');
            const cancelBtn = document.getElementById('cancelAddBtn');

            function openModal(){
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
            function closeModal(){
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }

            if(openBtn) openBtn.addEventListener('click', openModal);
            if(closeBtn) closeBtn.addEventListener('click', closeModal);
            if(cancelBtn) cancelBtn.addEventListener('click', closeModal);

            // close when clicking overlay
            if(modal) modal.addEventListener('click', function(e){
                if(e.target === modal) closeModal();
            });
        })();

        // scroll to and briefly highlight newly added item
        (function(){
            var newId = @json($new_id ?? null);
            if(newId){
                var el = document.getElementById('row-' + newId);
                if(el){
                    // scroll into view smoothly
                    el.scrollIntoView({behavior: 'smooth', block: 'center'});
                    // ensure class applied (in case page loaded without class)
                    el.classList.add('highlight-row');
                    // remove highlight class after animation
                    setTimeout(function(){ el.classList.remove('highlight-row'); }, 3000);
                }
            }
        })();

        // Edit modal handling
        (function(){
            var editModal = document.getElementById('modalEdit');
            var closeEdit = document.getElementById('closeEditBtn');
            var cancelEdit = document.getElementById('cancelEditBtn');
            var editForm = document.getElementById('editForm');

            function openEdit(){
                if(editModal){ editModal.style.display = 'flex'; document.body.style.overflow = 'hidden'; }
            }
            function closeEditModal(){
                if(editModal){ editModal.style.display = 'none'; document.body.style.overflow = ''; }
            }

            if(closeEdit) closeEdit.addEventListener('click', closeEditModal);
            if(cancelEdit) cancelEdit.addEventListener('click', closeEditModal);
            if(editModal) editModal.addEventListener('click', function(e){ if(e.target === editModal) closeEditModal(); });

            // attach edit buttons
            var editButtons = document.querySelectorAll('.action-icons .edit-btn');
            editButtons.forEach(function(btn){
                btn.addEventListener('click', function(e){
                    var tr = btn.closest('tr');
                    if(!tr) return;
                    var id = tr.getAttribute('data-id');
                    // populate form inputs
                    document.getElementById('edit_nama_produk').value = tr.getAttribute('data-nama') || '';
                    document.getElementById('edit_sku').value = tr.getAttribute('data-sku') || '';
                    document.getElementById('edit_kategori').value = tr.getAttribute('data-kategori') || '';
                    document.getElementById('edit_supplier').value = tr.getAttribute('data-supplier') || '';
                    document.getElementById('edit_jumlah').value = tr.getAttribute('data-jumlah') || '';
                    document.getElementById('edit_stok_min').value = tr.getAttribute('data-stok_min') || '';
                    document.getElementById('edit_harga').value = tr.getAttribute('data-harga') || '';

                    // set form action to update route
                    if(editForm) editForm.action = '/inventaris/' + id;

                    openEdit();
                });
            });

            // attach delete buttons
            var deleteButtons = document.querySelectorAll('.action-icons .delete-btn');
            var deleteModal = document.getElementById('modalDelete');
            var closeDeleteBtn = document.getElementById('closeDeleteBtn');
            var cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
            var deleteForm = document.getElementById('deleteForm');
            var deleteMessage = document.getElementById('deleteMessage');

            function openDelete(){ if(deleteModal){ deleteModal.style.display = 'flex'; document.body.style.overflow = 'hidden'; } }
            function closeDelete(){ if(deleteModal){ deleteModal.style.display = 'none'; document.body.style.overflow = ''; } }

            if(closeDeleteBtn) closeDeleteBtn.addEventListener('click', closeDelete);
            if(cancelDeleteBtn) cancelDeleteBtn.addEventListener('click', closeDelete);
            if(deleteModal) deleteModal.addEventListener('click', function(e){ if(e.target === deleteModal) closeDelete(); });

            deleteButtons.forEach(function(btn){
                btn.addEventListener('click', function(e){
                    var tr = btn.closest('tr');
                    if(!tr) return;
                    var id = tr.getAttribute('data-id');
                    var name = tr.getAttribute('data-nama') || 'item ini';
                    // set message and form action
                    if(deleteMessage) deleteMessage.textContent = 'Apakah Anda yakin ingin menghapus "' + name + '"? Tindakan ini tidak dapat dibatalkan.';
                    if(deleteForm) deleteForm.action = '/inventaris/' + id;
                    openDelete();
                });
            });
        })();
    </script>
</body>
</html>
