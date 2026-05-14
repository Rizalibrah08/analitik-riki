<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Support\Facades\DB;

class DataUnderstandingController extends Controller
{
    public function index()
    {
        $totalRecords = Penjualan::count();
        $cleanedRecords = Penjualan::where('is_cleaned', true)->count();
        $dirtyRecords = Penjualan::where('is_cleaned', false)->count();

        // Missing values (before cleaning - from uncleaned records)
        $nullStats = [
            'tanggal' => Penjualan::whereNull('tanggal')->count(),
            'produk' => Penjualan::whereNull('produk')->orWhere('produk', '')->count(),
            'kategori' => Penjualan::whereNull('kategori')->orWhere('kategori', '')->count(),
            'jumlah' => Penjualan::whereNull('jumlah')->count(),
            'harga' => Penjualan::whereNull('harga')->count(),
            'total' => Penjualan::whereNull('total')->count(),
        ];

        // Struktur kolom
        $columns = [
            ['name' => 'id', 'type' => 'Integer (Auto Increment)', 'desc' => 'Identifier unik transaksi'],
            ['name' => 'tanggal', 'type' => 'Date', 'desc' => 'Tanggal transaksi penjualan'],
            ['name' => 'produk', 'type' => 'String (VARCHAR)', 'desc' => 'Nama produk yang terjual'],
            ['name' => 'kategori', 'type' => 'String (VARCHAR)', 'desc' => 'Kategori produk'],
            ['name' => 'jumlah', 'type' => 'Integer', 'desc' => 'Kuantitas barang terjual'],
            ['name' => 'harga', 'type' => 'Integer', 'desc' => 'Harga satuan produk (Rp)'],
            ['name' => 'total', 'type' => 'Decimal(15,2)', 'desc' => 'Total pendapatan (jumlah × harga)'],
        ];

        // Sample data
        $samples = Penjualan::latest()->take(10)->get();

        // Statistik deskriptif
        $stats = [
            'produk_unik' => Penjualan::where('is_cleaned', true)->distinct('produk')->count('produk'),
            'kategori_unik' => Penjualan::where('is_cleaned', true)->distinct('kategori')->count('kategori'),
            'min_tanggal' => Penjualan::where('is_cleaned', true)->min('tanggal'),
            'max_tanggal' => Penjualan::where('is_cleaned', true)->max('tanggal'),
        ];

        return view('data-understanding.index', compact(
            'totalRecords', 'cleanedRecords', 'dirtyRecords', 'nullStats', 'columns', 'samples', 'stats'
        ));
    }
}
