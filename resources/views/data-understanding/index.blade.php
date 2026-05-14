@extends('layouts.app')

@section('title', 'Data Understanding')

@section('content')
<h1 class="text-2xl font-bold mb-6">Data Understanding</h1>

<!-- Overview -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Total Record</p>
        <p class="text-2xl font-bold">{{ $totalRecords }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Sudah Dibersihkan</p>
        <p class="text-2xl font-bold text-green-600">{{ $cleanedRecords }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-gray-500">Belum Dibersihkan</p>
        <p class="text-2xl font-bold text-red-600">{{ $dirtyRecords }}</p>
    </div>
</div>

<!-- Statistik -->
@if($stats['produk_unik'] > 0)
<div class="bg-blue-50 border border-blue-200 rounded-lg p-5 mb-6">
    <h3 class="font-semibold text-blue-800 mb-2">📈 Statistik Data (Setelah Cleaning)</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
        <div><span class="text-gray-600">Produk Unik:</span> <strong>{{ $stats['produk_unik'] }}</strong></div>
        <div><span class="text-gray-600">Kategori Unik:</span> <strong>{{ $stats['kategori_unik'] }}</strong></div>
        <div><span class="text-gray-600">Tanggal Awal:</span> <strong>{{ $stats['min_tanggal'] }}</strong></div>
        <div><span class="text-gray-600">Tanggal Akhir:</span> <strong>{{ $stats['max_tanggal'] }}</strong></div>
    </div>
</div>
@endif

<!-- Struktur Kolom -->
<div class="bg-white rounded-lg shadow p-5 mb-6">
    <h3 class="font-semibold mb-3">Struktur Dataset</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Kolom</th>
                    <th class="px-4 py-2 text-left">Tipe Data</th>
                    <th class="px-4 py-2 text-left">Deskripsi</th>
                    <th class="px-4 py-2 text-left">Missing Values</th>
                </tr>
            </thead>
            <tbody>
                @foreach($columns as $col)
                <tr class="border-t">
                    <td class="px-4 py-2 font-mono">{{ $col['name'] }}</td>
                    <td class="px-4 py-2">{{ $col['type'] }}</td>
                    <td class="px-4 py-2">{{ $col['desc'] }}</td>
                    <td class="px-4 py-2">
                        @if(isset($nullStats[$col['name']]))
                            <span class="{{ $nullStats[$col['name']] > 0 ? 'text-red-600 font-semibold' : 'text-green-600' }}">
                                {{ $nullStats[$col['name']] }}
                            </span>
                        @else
                            <span class="text-green-600">0</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Proses Cleaning -->
<div class="bg-white rounded-lg shadow p-5 mb-6">
    <h3 class="font-semibold mb-3">Proses Data Cleaning</h3>
    <ol class="list-decimal list-inside space-y-2 text-sm text-gray-700">
        <li><strong>Handling NULL (tanggal):</strong> Record dengan tanggal NULL atau format tidak valid dihapus.</li>
        <li><strong>Imputasi:</strong> Kolom produk/kategori yang NULL diisi dengan "Tidak Diketahui".</li>
        <li><strong>Standardisasi Teks:</strong> Kolom produk dan kategori diubah ke format Title Case.</li>
        <li><strong>Validasi Kalkulasi:</strong> Kolom total dihitung ulang (jumlah × harga) untuk memastikan konsistensi.</li>
    </ol>
</div>

<!-- Sample Data -->
@if($samples->count() > 0)
<div class="bg-white rounded-lg shadow p-5">
    <h3 class="font-semibold mb-3">Sample Data (10 Record Terakhir)</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-left">ID</th>
                    <th class="px-3 py-2 text-left">Tanggal</th>
                    <th class="px-3 py-2 text-left">Produk</th>
                    <th class="px-3 py-2 text-left">Kategori</th>
                    <th class="px-3 py-2 text-right">Jumlah</th>
                    <th class="px-3 py-2 text-right">Harga</th>
                    <th class="px-3 py-2 text-right">Total</th>
                    <th class="px-3 py-2 text-center">Clean</th>
                </tr>
            </thead>
            <tbody>
                @foreach($samples as $row)
                <tr class="border-t">
                    <td class="px-3 py-2">{{ $row->id }}</td>
                    <td class="px-3 py-2">{{ $row->tanggal?->format('Y-m-d') ?? '-' }}</td>
                    <td class="px-3 py-2">{{ $row->produk ?? '-' }}</td>
                    <td class="px-3 py-2">{{ $row->kategori ?? '-' }}</td>
                    <td class="px-3 py-2 text-right">{{ $row->jumlah ?? '-' }}</td>
                    <td class="px-3 py-2 text-right">{{ $row->harga ? number_format($row->harga, 0, ',', '.') : '-' }}</td>
                    <td class="px-3 py-2 text-right">{{ $row->total ? number_format($row->total, 0, ',', '.') : '-' }}</td>
                    <td class="px-3 py-2 text-center">{!! $row->is_cleaned ? '✅' : '❌' !!}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
