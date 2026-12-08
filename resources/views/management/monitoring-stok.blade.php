
@extends('layouts.management')

@section('title', 'Monitoring Stok - BrowTwins')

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
        font-size: 25px;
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

    .stock-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .stock-table th,
    .stock-table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
        font-size: 14px;
    }

    .stock-table th {
        color: #795548;
        background: #f8f3f0;
        font-weight: 600;
    }

    .stock-table tbody tr:hover {
        background: #fcf9f7;
    }

    .status-habis,
    .status-menipis,
    .status-tersedia {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-habis {
        background: #ffe5e5;
        color: #c62828;
    }

    .status-menipis {
        background: #fff2d6;
        color: #a66b00;
    }

    .status-tersedia {
        background: #e1f5e8;
        color: #258047;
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
    <h1>Monitoring Stok</h1>
    <p>Pantau ketersediaan stok produk BrowTwins.</p>
</div>

<div class="summary-cards">

    <div class="summary-card">
        <p>Total Produk</p>
        <h2>{{ $totalProduk }}</h2>
    </div>

    <div class="summary-card">
        <p>Stok Menipis</p>
        <h2>{{ $jumlahStokMenipis }}</h2>
    </div>

    <div class="summary-card">
        <p>Stok Habis</p>
        <h2>{{ $stokHabis }}</h2>
    </div>

</div>

<div class="section">
    <h3>Daftar Stok Produk</h3>

    <div class="table-wrapper">
        <table class="stock-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($produkStok as $index => $produk)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>{{ $produk->nama_produk }}</td>

                        <td>
                            Rp {{ number_format($produk->harga, 0, ',', '.') }}
                        </td>

                        <td>{{ $produk->stok }}</td>

                        <td>
                            @if ($produk->stok <= 0)
                                <span class="status-habis">Habis</span>
                            @elseif ($produk->stok <= 5)
                                <span class="status-menipis">Stok Menipis</span>
                            @else
                                <span class="status-tersedia">Tersedia</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada produk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
