
@extends('layouts.management')

@section('title', 'Produk Terlaris - BrowTwins')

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
        font-size: 18px;
        margin-bottom: 20px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .product-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .product-table th,
    .product-table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
        font-size: 14px;
    }

    .product-table th {
        background: #f8f3f0;
        color: #795548;
        font-weight: 600;
    }

    .product-table tbody tr:hover {
        background: #fcf9f7;
    }

    .rank {
        color: #795548;
        font-weight: bold;
    }

    .rank-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        background: #f3e8e2;
        color: #795548;
        border-radius: 50%;
    }

    .empty {
        text-align: center !important;
        color: #888;
        padding: 20px !important;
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
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Produk Terlaris</h1>
    <p>Lihat produk BrowTwins berdasarkan jumlah penjualan.</p>
</div>

<div class="summary-cards">

    <div class="summary-card">
        <p>Total Produk Terjual</p>
        <h2>{{ $totalProdukTerjual }}</h2>
    </div>

    <div class="summary-card">
        <p>Total Unit Terjual</p>
        <h2>{{ $totalUnitTerjual }}</h2>
    </div>

    <div class="summary-card">
        <p>Total Pendapatan Produk</p>
        <h2>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
    </div>

</div>

<div class="section">
    <h3>Daftar Produk Terlaris</h3>

    <div class="table-wrapper">
        <table class="product-table">
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Jumlah Terjual</th>
                    <th>Total Pendapatan</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($produkTerlaris as $index => $item)
                    <tr>
                        <td class="rank">
                            <span class="rank-number">
                                {{ $index + 1 }}
                            </span>
                        </td>

                        <td>
                            {{ $item->produk->nama_produk ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($item->produk->harga ?? 0, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $item->total_terjual }}
                        </td>

                        <td>
                            Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada data produk terlaris.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
