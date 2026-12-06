<?php
// app/Http/Controllers/KeuanganController.php
namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF as PDF;

class KeuanganController extends Controller
{
    public function index()
    {
        // Ambil tahun dan bulan yang memiliki transaksi
        $tahunBulan = Pesanan::selectRaw('YEAR(created_at) as tahun, MONTH(created_at) as bulan')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'asc')
            ->get()
            ->groupBy('tahun');

        return view('keuangan', [
            'tahunBulan' => $tahunBulan
        ]);
    }

    /**
     * Laporan per tanggal dalam satu bulan.
     * Penghasilan = SUM(detail_pesanan.harga_total), bukan SUM(uang_dibayar)
     * (uang dibayar termasuk kembalian, jadi bukan penghasilan).
     */
    private function laporanBulanan(int $tahun, int $bulan)
    {
        $awal = Carbon::create($tahun, $bulan, 1)->startOfDay();
        // Sampai akhir bulan 23:59:59 — sebelumnya whereBetween berakhir di
        // tanggal akhir jam 00:00, sehingga transaksi hari terakhir hilang.
        $akhir = Carbon::create($tahun, $bulan, 1)->endOfMonth()->endOfDay();

        return Pesanan::query()
            ->join('detail_pesanan', 'pesanan.id', '=', 'detail_pesanan.pesanan_id')
            ->selectRaw('DATE(pesanan.created_at) as tanggal, COUNT(DISTINCT pesanan.id) as jumlah_transaksi, SUM(detail_pesanan.harga_total) as penghasilan')
            ->whereBetween('pesanan.created_at', [$awal, $akhir])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();
    }

    private function tahunBulan()
    {
        return Pesanan::selectRaw('YEAR(created_at) as tahun, MONTH(created_at) as bulan')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'asc')
            ->get()
            ->groupBy('tahun');
    }

    private function validateBulan(Request $request): ?array
    {
        $data = $request->validate([
            'tahun' => 'required|integer|min:2000|max:2100',
            'bulan' => 'required|integer|min:1|max:12',
        ]);

        return [(int) $data['tahun'], (int) $data['bulan']];
    }

    public function getLaporan(Request $request)
    {
        $tahun = $request->input('tahun', session('keuangan_tahun'));
        $bulan = $request->input('bulan', session('keuangan_bulan'));

        if (! $tahun || ! $bulan) {
            return redirect()->route('keuangan.index')->with('error', 'Pilih tahun dan bulan terlebih dahulu.');
        }

        // Simpan tahun dan bulan ke session
        session(['keuangan_tahun' => $tahun, 'keuangan_bulan' => $bulan]);

        [$tahun, $bulan] = $this->validateBulan($request->merge([
            'tahun' => $tahun,
            'bulan' => $bulan,
        ]));

        $laporan = $this->laporanBulanan($tahun, $bulan);

        $bulanOptions = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];

        return view('keuangan', [
            'laporan' => $laporan,
            'tahunBulan' => $this->tahunBulan(),
            'tahun' => $tahun,
            'bulan' => $bulan,
            'bulanOptions' => $bulanOptions
        ]);
    }

    public function downloadPdf(Request $request)
    {
        $tahun = $request->query('tahun');
        $bulan = $request->query('bulan');

        if (! $tahun || ! $bulan) {
            return redirect()->route('keuangan.index')->with('error', 'Pilih tahun dan bulan terlebih dahulu.');
        }

        [$tahun, $bulan] = $this->validateBulan($request->merge([
            'tahun' => $tahun,
            'bulan' => $bulan,
        ]));

        $tanggalAwal = Carbon::create($tahun, $bulan, 1)->startOfDay();
        $tanggalAkhir = Carbon::create($tahun, $bulan, 1)->endOfMonth()->endOfDay();

        $laporan = $this->laporanBulanan($tahun, $bulan);

        $totalPenghasilan = $laporan->sum('penghasilan');
        $pdf = PDF::loadView('templates.keuangan_pdf', compact('laporan', 'tahun', 'bulan', 'totalPenghasilan', 'tanggalAwal', 'tanggalAkhir'));

        return $pdf->download("Laporan_Keuangan_{$tahun}_{$bulan}.pdf");
    }

    public function getDetail($tanggal)
    {
        // Ambil detail transaksi dari Pesanan
        $detailPesanans = Pesanan::whereDate('created_at', $tanggal)->get();
        return view('detail_keuangan', compact('detailPesanans', 'tanggal'));
    }
}
