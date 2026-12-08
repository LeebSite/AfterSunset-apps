<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    // Menampilkan form pemesanan
    public function index()
    {
        $menu = Menu::all();
        return view('pemesanan', compact('menu'));
    }

    // Menyimpan transaksi pemesanan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pemesan' => 'required|string|max:255',
            'uang_dibayar' => 'required|numeric|min:0',
            'menu' => 'required|string',
        ]);

        $items = json_decode($validated['menu'], true);

        if (! is_array($items) || $items === []) {
            return response()->json(['success' => false, 'message' => 'Pilih minimal satu menu.'], 422);
        }

        // Validasi tiap item: menu harus ada, jumlah integer >= 1.
        foreach ($items as $item) {
            if (! isset($item['id'], $item['jumlah'])
                || ! is_numeric($item['id'])
                || ! is_numeric($item['jumlah'])
                || (int) $item['jumlah'] < 1) {
                return response()->json(['success' => false, 'message' => 'Data menu tidak valid.'], 422);
            }
        }

        $menuIds = collect($items)->pluck('id')->unique()->values();
        $menuItems = Menu::whereIn('id', $menuIds)->get()->keyBy('id');

        if ($menuItems->count() !== $menuIds->count()) {
            return response()->json(['success' => false, 'message' => 'Ada menu yang tidak ditemukan.'], 422);
        }

        // Menu yang sudah habis tidak boleh dipesan, meskipun client
        // memaksa lewat request langsung (bukan lewat tombol di halaman).
        $menuHabis = $menuItems->filter(fn ($menu) => ! $menu->tersedia);
        if ($menuHabis->isNotEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Menu sudah habis: ' . $menuHabis->pluck('nama')->join(', ') . '.',
            ], 422);
        }

        // Total dihitung dari harga di database, BUKAN dari total_harga
        // kiriman client (bisa diubah di browser).
        $totalHarga = 0;
        foreach ($items as $item) {
            $totalHarga += $menuItems[$item['id']]->harga * (int) $item['jumlah'];
        }

        if ((float) $validated['uang_dibayar'] < $totalHarga) {
            return response()->json(['success' => false, 'message' => 'Uang dibayar kurang dari total harga.'], 422);
        }

        try {
            $pesanan = DB::transaction(function () use ($validated, $items, $menuItems, $totalHarga) {
                $pesanan = Pesanan::create([
                    'nama_pemesanan' => $validated['nama_pemesan'],
                    'uang_dibayar' => $validated['uang_dibayar'],
                    'kembalian' => (float) $validated['uang_dibayar'] - $totalHarga,
                ]);

                foreach ($items as $item) {
                    DetailPesanan::create([
                        'pesanan_id' => $pesanan->id,
                        'menu_id' => $item['id'],
                        'jumlah' => (int) $item['jumlah'],
                        'harga_total' => $menuItems[$item['id']]->harga * (int) $item['jumlah'],
                    ]);
                }

                return $pesanan;
            });

            return response()->json(['success' => true, 'message' => 'Pesanan berhasil disimpan.', 'id' => $pesanan->id], 201);
        } catch (\Exception $e) {
            report($e);

            return response()->json(['success' => false, 'message' => 'Pesanan gagal disimpan.'], 500);
        }
    }
}
