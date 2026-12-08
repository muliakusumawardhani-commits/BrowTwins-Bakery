
@extends('layouts.admin')

@section('title', 'Dashboard Admin - BrowTwins')

@section('content')

<style>
    .dashboard-header {
        margin-bottom: 25px;
    }

    .dashboard-header h1 {
        color: #4b302b;
        font-size: 28px;
        margin-bottom: 8px;
    }

    .dashboard-header p {
        color: #777;
        font-size: 14px;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin-top: 25px;
    }

    .dashboard-card {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border: 1px solid #eee;
    }

    .dashboard-card h3 {
        color: #777;
        font-size: 14px;
        font-weight: normal;
        margin-bottom: 15px;
    }

    .dashboard-card .number {
        color: #4b302b;
        font-size: 30px;
        font-weight: bold;
    }

    @media (max-width: 900px) {
        .dashboard-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .dashboard-cards {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-header">
    <h1>Dashboard Admin</h1>
    <p>Selamat datang di halaman Dashboard BrowTwins.</p>
</div>

<div class="dashboard-cards">

    <div class="dashboard-card">
        <h3>Total Produk</h3>
        <div class="number">{{ $totalProduk }}</div>
    </div>

    <div class="dashboard-card">
        <h3>Total Pengguna</h3>
        <div class="number">{{ $totalUser }}</div>
    </div>

    <div class="dashboard-card">
        <h3>Total Pesanan</h3>
        <div class="number">{{ $totalPesanan }}</div>
    </div>

</div>

@endsection
