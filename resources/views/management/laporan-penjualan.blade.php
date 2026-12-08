
@extends('layouts.management')

@section('title', 'Laporan Penjualan - BrowTwins')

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
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .summary-card,
    .section {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        box-sizing: border-box;
        min-width: 0;
    }

    .summary-card {
        border-left: 5px solid #795548;
    }

    .summary-card p {
        color: #777;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .summary-card h2 {
        color: #4b302b;
        font-size: 24px;
        overflow-wrap: anywhere;
    }

    .section {
        margin-bottom: 25px;
    }

    .section h3 {
        color: #4b302b;
        margin-bottom: 20px;
        font-size: 18px;
    }

    .chart-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .chart-date {
        width: 50px;
        flex-shrink: 0;
        font-size: 13px;
        color: #555;
    }

    .chart-bar {
        flex: 1;
        height: 22px;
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
        width: 125px;
        flex-shrink: 0;
        text-align: right;
        font-size: 12px;
        color: #555;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .sales-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .sales-table th,
    .sales-table td {
        padding: 13px;
        text-align: left;
        border-bottom: 1px solid #eee;
        font-size: 14px;
    }

    .sales-table th {
        color: #795548;
        background: #f8f3f0;
        font-weight: 600;
    }

    .sales-table tbody tr:hover {
        background: #fcf9f7;
    }

    .empty {
        color: #888;
        text-align: center !important;
        padding: 20px !important;
    }

    .empty-chart {
        color: #888;
        text-align: center;
        padding: 25px;
        font-size: 14px;
    }

    @media (max-width: 1100px) {
        .summary-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .summary-card:last-child {
            grid-column: span 2;
        }
    }

    @media (max-width: 800px) {
        .summary-cards {
            grid-template-columns: 1fr;
        }

        .summary-card:last-child {
            grid-column: auto;
        }
    }

    @media (max-width: 500px) {
        .chart-row {
            gap: 7px;
        }

        .chart-date {
            width: 40px;
            font-size: 11px;
        }

        .chart-value {
            width: 90px;
            font-size: 10px;
        }
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Laporan Penjualan</h1>
    <p>Informasi transaksi dan pendapatan BrowTwins.</p>
</div>

<div class="summary-cards">

    <div class="summary-card">
        <p>Total Transaksi Berhasil</p>
        <h2>{{ $totalTransaksi }}</h2>
    </div>

    <div class="summary-card">
        <p>Total Pendapatan</p>
        <h2>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
    </div>

    <div class="summary-card">
        <p>Rata-rata Penjualan</p>
        <h2>Rp {{ number_format($rataRataPenjualan, 0, ',', '.') }}</h2>
    </div>

</div>

<div class="section">
    <h3>Grafik Penjualan 7 Hari Terakhir</h3>

    @php
        $maksimalPenjualan = max($grafikPenjualan->max('total'), 1);
    @endphp

    @forelse ($grafikPenjualan as $data)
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
    @empty
        <div class="empty-chart">
            Belum ada data penjualan dalam 7 hari terakhir.
        </div>
    @endforelse
</div>

<div class="section">
    <h3>Riwayat Penjualan</h3>

    <div class="table-wrapper">
        <table class="sales-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Pesanan</th>
                    <th>Nama Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total Pembayaran</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($riwayatPenjualan as $index => $pesanan)
                    <tr>
                        <td>{{ $index + 1 }}</td>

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
                        <td colspan="5" class="empty">
                            Belum ada transaksi yang berhasil dibayar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
