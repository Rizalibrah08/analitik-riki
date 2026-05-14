@extends('layouts.app')

@section('title', 'Export Laporan')

@section('content')
<h1 class="text-2xl font-bold mb-6">Export Laporan</h1>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-2">📗 Export ke Excel</h2>
        <p class="text-gray-600 text-sm mb-4">Download data penjualan yang sudah dibersihkan dalam format Excel (.xlsx).</p>
        <a href="{{ route('export.excel') }}" class="inline-block bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
            Download Excel
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-2">📕 Export ke PDF</h2>
        <p class="text-gray-600 text-sm mb-4">Download laporan ringkasan penjualan dalam format PDF.</p>
        <a href="{{ route('export.pdf') }}" class="inline-block bg-red-600 text-white px-6 py-2 rounded hover:bg-red-700">
            Download PDF
        </a>
    </div>
</div>
@endsection
