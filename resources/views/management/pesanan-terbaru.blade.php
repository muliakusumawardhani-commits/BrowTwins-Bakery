
@extends('layouts.management')

@section('title', 'Pesanan Terbaru - BrowTwins')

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

    .order-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .order-table th,
    .order-table td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #eee;
        font-size: 13px;
    }

    .order-table th {
        color: #795548;
        background: #f8f3f0;
        font-weight: 600;
    }

    .order-table tbody tr:hover {
        background: #fcf9f7;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #fff2d6;
        color: #a66b00;
    }

    .status-dibayar {
        background: #e1f5e8;
        color: #258047;
    }

    .status-lain {
        background: #eee;
        color: #555;
    }

    .empty {
        text-align: center !important;
        color: #888;
        padding: 20px !important;
    }

    .pagination {
        margin-top: 20px;
        overflow-x: auto;
    }

    .pagination nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .pagination nav div {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }

    .pagination a,
    .pagination span {
        display: inline-block;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        text-decoration: none;
        color: #4b302b;
        font-size: 13px;
    }

    .pagination span[aria-current="page"] span {
        background: #795548;
        color: white;
        border-color: #795548;
    }

    .pagination a:hover {
        background: #f8f3f0;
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
    <h1>Pesanan Terbaru</h1>
    <p>Pantau pesanan pelanggan BrowTwins berdasarkan tanggal terbaru.</p>
</div>

<div class="summary-cards">

    <div class="summary-card">
        <p>Total Pesanan</p>
        <h2>{{ $totalPesanan }}</h2>
    </div>

    <div class="summary-card">
        <p>Pesanan Menunggu Pembayaran</p>
        <h2>{{ $pesananMenunggu }}</h2>
    </div>

    <div class="summary-card">
        <p>Pesanan Dibayar</p>
        <h2>{{ $pesananDibayar }}</h2>
    </div>

</div>

<div class="section">
    <h3>Daftar Pesanan Terbaru</h3>

    <div class="table-wrapper">
        <table class="order-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Pesanan</th>
                    <th>Nama Pelanggan</th>
                    <th>Tanggal Pesanan</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pesananTerbaru as $index => $pesanan)
                    <tr>
                        <td>
                            {{ $pesananTerbaru->firstItem() + $index }}
                        </td>

                        <td>{{ $pesanan->kode_pesanan }}</td>

                        <td>
                            {{ $pesanan->nama_pelanggan
                                ?? optional($pesanan->user)->name
                                ?? optional($pesanan->user)->nama
                                ?? '-' }}
                        </td>

                        <td>
                            {{ $pesanan->tanggal_pesanan
                                ? $pesanan->tanggal_pesanan->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </td>

                        <td>
                            @if ($pesanan->status_pesanan == 'menunggu_pembayaran')
                                <span class="status status-menunggu">
                                    Menunggu Pembayaran
                                </span>
                            @elseif ($pesanan->status_pesanan == 'dibayar')
                                <span class="status status-dibayar">
                                    Dibayar
                                </span>
                            @else
                                <span class="status status-lain">
                                    {{ ucfirst(str_replace('_', ' ', $pesanan->status_pesanan)) }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada pesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $pesananTerbaru->links() }}
    </div>
</div>

@endsection
