@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1> </h1>
@stop

@section('content')

{{-- GREETING --}}
<div class="card bg-gradient-primary text-white p-4 mb-3">
    <h3> {{ auth()->user()->name ?? 'Admin' }} 👋</h3>
    <p>Selamat bekerja </p>
</div>

{{-- STAT CARD --}}
<div class="row">

    {{-- TRANSAKSI --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalTransaksi ?? 0 }}</h3>
                <p>Total Transaksi</p>
            </div>
            <div class="icon">
                <i class="fas fa-receipt"></i>
            </div>
        </div>
    </div>

    {{-- CUSTOMER --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $totalCustomer ?? 0 }}</h3>
                <p>Total Customer</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    {{-- LAYANAN --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $totalLayanan ?? 0 }}</h3>
                <p>Total Layanan</p>
            </div>
            <div class="icon">
                <i class="fas fa-tshirt"></i>
            </div>
        </div>
    </div>

    {{-- PENDAPATAN --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>Rp {{ number_format($totalPendapatan ?? 0) }}</h3>
                <p>Pendapatan</p>
            </div>
            <div class="icon">
                <i class="fas fa-wallet"></i>
            </div>
        </div>
    </div>

</div>

{{-- GRAFIK --}}
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">Grafik Transaksi</h3>
    </div>

    <div class="card-body">
        <canvas id="chartTransaksi" height="100"></canvas>
    </div>
</div>

@stop

@section('js')

{{-- Chart.js CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('chartTransaksi');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($bulan ?? ['Jan','Feb','Mar','Apr']) !!},
        datasets: [{
            label: 'Transaksi',
            data: {!! json_encode($dataTransaksi ?? [0,0,0,0]) !!},
            borderWidth: 3,
            borderColor: '#007bff',
            backgroundColor: 'rgba(0,123,255,0.2)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: true }
        }
    }
});
</script>

@stop