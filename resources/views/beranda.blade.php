@extends('layouts.admin')

@section('content')
<div class="container py-1">
    @php $isAdmin = auth()->user()->role?->name === 'Administrator'; @endphp
    <h1 class="text-start mb-1 font-weight-bold">Beranda Hari ini</h1>
    <p class="text-muted mb-4">Ringkasan penjualan AfterSunset.idn, {{ now()->translatedFormat('l, d F Y') }}.</p>

    {{-- Kartu ringkasan --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}</h3>
                    <p>Penjualan Hari Ini</p>
                </div>
                <div class="icon"><i class="fas fa-wallet"></i></div>
                @if ($isAdmin)
                    <a href="{{ route('keuangan.index') }}" class="small-box-footer">Lihat Keuangan <i class="fas fa-arrow-circle-right"></i></a>
                @else
                    <a href="{{ route('riwayat.index') }}" class="small-box-footer">Lihat Riwayat <i class="fas fa-arrow-circle-right"></i></a>
                @endif
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $transaksiHariIni }}</h3>
                    <p>Transaksi Hari Ini</p>
                </div>
                <div class="icon"><i class="fas fa-receipt"></i></div>
                <a href="{{ route('riwayat.index') }}" class="small-box-footer">Lihat Riwayat <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>Rp {{ number_format($penjualanBulanIni, 0, ',', '.') }}</h3>
                    <p>Penjualan Bulan Ini ({{ $transaksiBulanIni }} transaksi)</p>
                </div>
                <div class="icon"><i class="fas fa-chart-line"></i></div>
                @if ($isAdmin)
                    <a href="{{ route('keuangan.index') }}" class="small-box-footer">Lihat Laporan <i class="fas fa-arrow-circle-right"></i></a>
                @else
                    <a href="{{ route('riwayat.index') }}" class="small-box-footer">Lihat Riwayat <i class="fas fa-arrow-circle-right"></i></a>
                @endif
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ $totalMenu }}</h3>
                    <p>Menu Aktif ({{ $totalKategori }} kategori)</p>
                </div>
                <div class="icon"><i class="fas fa-utensils"></i></div>
                @if ($isAdmin)
                    <a href="{{ route('menu.index') }}" class="small-box-footer">Kelola Menu <i class="fas fa-arrow-circle-right"></i></a>
                @else
                    <a href="{{ route('pemesanan.index') }}" class="small-box-footer">Buat Pesanan <i class="fas fa-arrow-circle-right"></i></a>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Penjualan 7 hari terakhir --}}
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Penjualan 7 Hari Terakhir</h3>
                </div>
                <div class="card-body">
                    @php $tertinggi = collect($penjualan7Hari)->max('total') ?: 1; @endphp
                    @forelse ($penjualan7Hari as $hari)
                        <div class="mb-2">
                            <div class="d-flex justify-content-between">
                                <span>{{ $hari['label'] }}</span>
                                <span class="font-weight-bold">Rp {{ number_format($hari['total'], 0, ',', '.') }}</span>
                            </div>
                            <div class="progress" style="height: 12px;">
                                <div class="progress-bar bg-success" role="progressbar"
                                     style="width: {{ $hari['total'] > 0 ? round($hari['total'] / $tertinggi * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">Belum ada penjualan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Menu terlaris --}}
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Menu Terlaris</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th class="text-center">Terjual</th>
                                <th class="text-right">Penjualan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($menuTerlaris as $menu)
                                <tr>
                                    <td>{{ $menu->nama }}</td>
                                    <td class="text-center">{{ $menu->total_jumlah }}</td>
                                    <td class="text-right">Rp {{ number_format($menu->total_penjualan, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-muted">Belum ada penjualan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Pesanan terbaru --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Pesanan Terbaru</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pemesan</th>
                        <th>Isi Pesanan</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesananTerbaru as $pesanan)
                        <tr>
                            <td>{{ $pesanan->created_at->format('d M Y H:i') }}</td>
                            <td>{{ $pesanan->nama_pemesanan }}</td>
                            <td>
                                @foreach ($pesanan->detailPesanan as $detail)
                                    {{ $detail->menu->nama ?? '-' }} ({{ $detail->jumlah }})@if (!$loop->last), @endif
                                @endforeach
                            </td>
                            <td class="text-right">Rp {{ number_format($pesanan->detailPesanan->sum('harga_total'), 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
