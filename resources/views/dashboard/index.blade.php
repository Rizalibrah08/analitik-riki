@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Total Revenue</p>
        <p class="text-2xl font-bold text-green-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Total Transaksi</p>
        <p class="text-2xl font-bold text-blue-600">{{ number_format($totalTransaksi) }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Rata-rata / Transaksi</p>
        <p class="text-2xl font-bold text-purple-600">Rp {{ number_format($avgPerTransaksi, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Produk Terlaris</p>
        <p class="text-2xl font-bold text-orange-600">{{ $produkTerlaris->produk ?? '-' }}</p>
    </div>
</div>

<!-- Insights -->
<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-5 mb-6">
    <h3 class="font-semibold text-yellow-800 mb-2">💡 Insight & Kesimpulan</h3>
    <ul class="space-y-1 text-sm text-yellow-900">
        @foreach($insights as $insight)
            <li>{!! $insight !!}</li>
        @endforeach
    </ul>
</div>

<!-- Charts Row 1 -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Bar Chart: Total Penjualan per Produk -->
    <div class="bg-white rounded-lg shadow p-5">
        <h3 class="font-semibold mb-3">Total Penjualan per Produk</h3>
        <canvas id="chartPerProduk"></canvas>
    </div>

    <!-- Line Chart: Tren Penjualan Mingguan -->
    <div class="bg-white rounded-lg shadow p-5">
        <h3 class="font-semibold mb-3">Tren Penjualan (Mingguan)</h3>
        <canvas id="chartTren"></canvas>
    </div>
</div>

<!-- Charts Row 2 -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Bar Chart: Penjualan per Kategori per Bulan -->
    <div class="bg-white rounded-lg shadow p-5">
        <h3 class="font-semibold mb-3">Penjualan per Kategori (Bulanan)</h3>
        <canvas id="chartKategoriBulan"></canvas>
    </div>

    <!-- Pie Chart: Proporsi per Kategori -->
    <div class="bg-white rounded-lg shadow p-5">
        <h3 class="font-semibold mb-3">Proporsi Revenue per Kategori</h3>
        <canvas id="chartPie"></canvas>
    </div>
</div>

<script>
const colors = ['#3b82f6','#ef4444','#10b981','#f59e0b','#8b5cf6','#ec4899','#06b6d4','#84cc16'];

// Bar Chart 1: Per Produk
new Chart(document.getElementById('chartPerProduk'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($perProduk->pluck('produk')) !!},
        datasets: [{
            label: 'Total Penjualan (Rp)',
            data: {!! json_encode($perProduk->pluck('total')) !!},
            backgroundColor: colors
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});

// Line Chart: Tren Mingguan
new Chart(document.getElementById('chartTren'), {
    type: 'line',
    data: {
        labels: {!! json_encode($trenMingguan->pluck('label')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'))) !!},
        datasets: [{
            label: 'Jumlah Terjual',
            data: {!! json_encode($trenMingguan->pluck('total_qty')) !!},
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59,130,246,0.1)',
            fill: true,
            tension: 0.3
        }]
    },
    options: { responsive: true }
});

// Bar Chart 2: Kategori per Bulan
const kategoriBulanData = @json($perKategoriBulan);
const bulanLabels = [...new Set(kategoriBulanData.map(d => d.bulan))].sort((a,b) => a-b);
const bulanNames = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
const kategoris = [...new Set(kategoriBulanData.map(d => d.kategori))];
new Chart(document.getElementById('chartKategoriBulan'), {
    type: 'bar',
    data: {
        labels: bulanLabels.map(b => bulanNames[b]),
        datasets: kategoris.map((kat, i) => ({
            label: kat,
            data: bulanLabels.map(b => {
                const found = kategoriBulanData.find(d => d.kategori === kat && d.bulan === b);
                return found ? found.total : 0;
            }),
            backgroundColor: colors[i % colors.length]
        }))
    },
    options: { responsive: true, scales: { x: { stacked: false }, y: { stacked: false } } }
});

// Pie Chart: Proporsi Kategori
new Chart(document.getElementById('chartPie'), {
    type: 'pie',
    data: {
        labels: {!! json_encode($perKategori->pluck('kategori')) !!},
        datasets: [{
            data: {!! json_encode($perKategori->pluck('total')) !!},
            backgroundColor: colors
        }]
    },
    options: { responsive: true }
});
</script>
@endsection
