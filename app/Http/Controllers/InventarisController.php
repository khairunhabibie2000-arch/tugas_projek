<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // order newest first so newly added item appears at top
        $inventaris = Inventaris::orderBy('created_at', 'desc')->get();

        // Calculate statistics
        $total_item = $inventaris->count();

        // Count low stock manually
        $peringatan_stok = $inventaris->filter(function ($item) {
            return $item->jumlah < $item->stok_min;
        })->count();

        $total_nilai = $inventaris->sum(function ($item) {
            return $item->jumlah * $item->harga;
        });

        $kategori_count = $inventaris->pluck('kategori')->unique()->count();

        $new_id = $request->query('new_id');

        return view('inventaris.index', compact('inventaris', 'total_item', 'peringatan_stok', 'total_nilai', 'kategori_count', 'new_id'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // not used (modal in index)
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:inventaris,sku',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:0',
            'stok_min' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'supplier' => 'required|string|max:255',
            'status' => 'nullable|in:Tersedia,Stok Rendah',
        ]);

        $validated['terakhir_diperbarui'] = now();

        $item = Inventaris::create($validated);

        // redirect with new_id so view can highlight/scroll to it
        return redirect()->route('inventaris.index', ['new_id' => $item->id])->with('success', 'Item berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // not used
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // not used (modal in index)
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $inventaris = Inventaris::findOrFail($id);

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:inventaris,sku,' . $inventaris->id,
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:0',
            'stok_min' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'supplier' => 'required|string|max:255',
            'status' => 'nullable|in:Tersedia,Stok Rendah',
        ]);

        $validated['terakhir_diperbarui'] = now();

        $inventaris->update($validated);

        return redirect()->route('inventaris.index', ['new_id' => $inventaris->id])->with('success', 'Item berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Inventaris::find($id);
        if (!$item) {
            return redirect()->route('inventaris.index')->with('error', 'Item tidak ditemukan.');
        }

        try {
            $item->delete();
        } catch (\Exception $e) {
            return redirect()->route('inventaris.index')->with('error', 'Gagal menghapus item.');
        }

        return redirect()->route('inventaris.index')->with('success', 'Item berhasil dihapus.');
    }

}

