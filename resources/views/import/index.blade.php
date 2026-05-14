@extends('layouts.app')

@section('title', 'Import Data')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Import Data Penjualan</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-gray-600 mb-4">Upload file <strong>Data Penjualan.xlsx</strong> untuk mengimpor data ke database.</p>
        <p class="text-sm text-gray-500 mb-4">Data saat ini: <strong>{{ $count }}</strong> baris</p>

        <form action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih File Excel (.xlsx)</label>
                <input type="file" name="file" accept=".xlsx,.xls" required
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Import Data
            </button>
        </form>
    </div>

    @if($count > 0)
    <div class="bg-white rounded-lg shadow p-6 mt-6">
        <h2 class="text-lg font-semibold mb-2">Data Cleaning</h2>
        <p class="text-gray-600 mb-4">Jalankan proses cleaning untuk membersihkan data yang sudah diimpor.</p>
        <form action="{{ route('import.clean') }}" method="POST">
            @csrf
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                Proses Cleaning
            </button>
        </form>
    </div>
    @endif
</div>
@endsection
