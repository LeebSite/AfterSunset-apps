<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = Carbon::today();
        $awalBulan = Carbon::now()->startOfMonth();
        $akhirBulan = Carbon::now()->endOfMonth();

        return view('beranda', [
            // Kartu ringkasan: penghasilan = SUM(detail_pesanan.harga_total),
            // bukan SUM(uang_dibayar) karena uang dibayar termasuk kembalian.
            'penjualanHariIni' => $this->totalPenjualan($hariIni, $hariIni->copy()->endOfDay()),
            'transaksiHariIni' => Pesanan::whereDate('created_at', $hariIni)->count(),
            'penjualanBulanIni' => $this->totalPenjualan($awalBulan, $akhirBulan),
            'transaksiBulanIni' => Pesanan::whereBetween('created_at', [$awalBulan, $akhirBulan])->count(),
            'totalMenu' => Menu::count(),
            'totalKategori' => Kategori::count(),
            'menuTerlaris' => $this->menuTerlaris(),
            'penjualan7Hari' => $this->penjualan7Hari(),
            'pesananTerbaru' => Pesanan::with('detailPesanan.menu')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }

    private function totalPenjualan(Carbon $awal, Carbon $akhir): float
    {
        return (float) Pesanan::query()
            ->join('detail_pesanan', 'pesanan.id', '=', 'detail_pesanan.pesanan_id')
            ->whereBetween('pesanan.created_at', [$awal, $akhir])
            ->sum('detail_pesanan.harga_total');
    }

    private function menuTerlaris()
    {
        return DB::table('detail_pesanan')
            ->join('menu', 'detail_pesanan.menu_id', '=', 'menu.id')
            ->selectRaw('menu.nama as nama, SUM(detail_pesanan.jumlah) as total_jumlah, SUM(detail_pesanan.harga_total) as total_penjualan')
            ->groupBy('detail_pesanan.menu_id', 'menu.nama')
            ->orderByDesc('total_jumlah')
            ->limit(5)
            ->get();
    }

    private function penjualan7Hari()
    {
        $perTanggal = Pesanan::query()
            ->join('detail_pesanan', 'pesanan.id', '=', 'detail_pesanan.pesanan_id')
            ->selectRaw('DATE(pesanan.created_at) as tanggal, SUM(detail_pesanan.harga_total) as total')
            ->whereBetween('pesanan.created_at', [Carbon::today()->subDays(6)->startOfDay(), Carbon::today()->endOfDay()])
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $hasil = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $hasil[] = [
                'label' => $tanggal->translatedFormat('d M'),
                'total' => (float) ($perTanggal[$tanggal->toDateString()] ?? 0),
            ];
        }

        return $hasil;
    }
}
