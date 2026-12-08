
@extends('layouts.management')

@section('title', 'Dashboard Management - BrowTwins')

@section('styles')
<style>
    .page-header {
        margin-bottom: 30px;
    }

    .page-header h1 {
        color: #4b302b;
        font-size: 27px;
        margin-bottom: 8px;
    }

    .page-header p {
        color: #777;
        font-size: 14px;
    }

    .summary-cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .summary-card,
    .content-box {
        background: white;
        padding: 22px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        box-sizing: border-box;
        min-width: 0;
    }

    .summary-card {
        border-left: 5px solid #795548;
    }

    .summary-card p {
        color: #777;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .summary-card h2 {
        color: #4b302b;
        font-size: 25px;
    }

    .content-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .content-box {
        margin-bottom: 20px;
    }

    .content-box h3 {
        color: #4b302b;
        font-size: 17px;
        margin-bottom: 20px;
    }

    .chart-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .chart-date {
        width: 45px;
        flex-shrink: 0;
        font-size: 12px;
    }

    .chart-bar {
        flex: 1;
        height: 20px;
        background: #eadbd5;
        border-radius: 5px;
        overflow: hidden;
    }

    .chart-fill {
        height: 100%;
        background: #795548;
        border-radius: 5px;
    }

    .chart-value {
        width: 105px;
        flex-shrink: 0;
        text-align: right;
        font-size: 11px;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 450px;
    }

    .data-table th,
    .data-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #eee;
        font-size: 13px;
    }

    .data-table th {
        color: #795548;
        background: #f8f3f0;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .stock-warning {
        color: #a66b00;
        font-weight: bold;
    }

    .empty {
        color: #888;
        font-size: 13px;
        text-align: center;
        padding: 20px;
    }

    @media (max-width: 1100px) {
        .summary-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 800px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 500px) {
        .summary-cards {
            grid-template-columns: 1fr;
        }

        .chart-value {
            width: 85px;
        }
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Dashboard Management</h1>
    <p>Selamat datang di halaman Management BrowTwins.</p>
</div>

<div class="summary-cards">

    <div class="summary-card">
        <p>Total Pesanan</p>
        <h2>{{ $totalPesanan }}</h2>
    </div>

    <div class="summary-card">
        <p>Pesanan Dibayar</p>
        <h2>{{ $pesananDibayar }}</h2>
    </div>

    <div class="summary-card">
        <p>Total Pendapatan</p>
        <h2>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
    </div>

    <div class="summary-card">
        <p>Total Produk</p>
        <h2>{{ $totalProduk }}</h2>
    </div>

</div>

<div class="content-box">
    <h3>Grafik Penjualan 7 Hari Terakhir</h3>

    @php
        $maksimalPenjualan = max($grafikPenjualan->max('total'), 1);
    @endphp

    @foreach ($grafikPenjualan as $data)
        <div class="chart-row">
            <div class="chart-date">
                {{ $data['tanggal'] }}
            </div>

            <div class="chart-bar">
                <div class="chart-fill"
                    style="width: {{ ($data['total'] / $maksimalPenjualan) * 100 }}%">
                </div>
            </div>

            <div class="chart-value">
                Rp {{ number_format($data['total'], 0, ',', '.') }}
            </div>
        </div>
    @endforeach
</div>

<div class="content-grid">

    <div class="content-box">
        <h3>Produk Terlaris</h3>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Terjual</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($produkTerlaris as $item)
                        <tr>
                            <td>{{ $item->produk->nama_produk ?? '-' }}</td>
                            <td>{{ $item->total_terjual }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="empty">
                                Belum ada data produk terlaris.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="content-box">
        <h3>Stok Menipis</h3>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Stok</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($stokMenipis as $produk)
                        <tr>
                            <td>{{ $produk->nama_produk }}</td>
                            <td class="stock-warning">{{ $produk->stok }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="empty">
                                Tidak ada stok menipis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<div class="content-box">
    <h3>Pesanan Terbaru</h3>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Nama Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pesananTerbaru as $pesanan)
                    <tr>
                        <td>{{ $pesanan->kode_pesanan }}</td>
                        <td>{{ $pesanan->nama_pelanggan ?? '-' }}</td>
                        <td>
                            {{ $pesanan->tanggal_pesanan
                                ? $pesanan->tanggal_pesanan->format('d-m-Y')
                                : '-' }}
                        </td>
                        <td>
                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty">
                            Belum ada pesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
