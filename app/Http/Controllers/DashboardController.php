<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $data = Penjualan::where('is_cleaned', true);

        // Summary cards
        $totalRevenue = (clone $data)->sum('total');
        $totalTransaksi = (clone $data)->count();
        $avgPerTransaksi = $totalTransaksi > 0 ? $totalRevenue / $totalTransaksi : 0;
        $produkTerlaris = (clone $data)->select('produk', DB::raw('SUM(total) as revenue'))
            ->groupBy('produk')->orderByDesc('revenue')->first();

        // Bar Chart 1: Total penjualan per produk
        $perProduk = (clone $data)->select('produk', DB::raw('SUM(total) as total'))
            ->groupBy('produk')->orderByDesc('total')->get();

        // Line Chart: Tren penjualan mingguan (SUM jumlah per minggu)
        $trenMingguan = (clone $data)->select(
                DB::raw('YEAR(tanggal) as tahun'),
                DB::raw('WEEK(tanggal) as minggu'),
                DB::raw('MIN(tanggal) as label'),
                DB::raw('SUM(jumlah) as total_qty')
            )->groupBy('tahun', 'minggu')->orderBy('tahun')->orderBy('minggu')->get();

        // Bar Chart 2: Penjualan per kategori per bulan
        $perKategoriBulan = (clone $data)->select(
                'kategori',
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw('SUM(total) as total')
            )->groupBy('kategori', 'bulan')->orderBy('bulan')->get();

        // Pie Chart: Proporsi revenue per kategori
        $perKategori = (clone $data)->select('kategori', DB::raw('SUM(total) as total'))
            ->groupBy('kategori')->get();

        // Insights
        $insights = $this->generateInsights($totalRevenue, $totalTransaksi, $produkTerlaris, $perKategori);

        return view('dashboard.index', compact(
            'totalRevenue', 'totalTransaksi', 'avgPerTransaksi', 'produkTerlaris',
            'perProduk', 'trenMingguan', 'perKategoriBulan', 'perKategori', 'insights'
        ));
    }

    private function generateInsights($totalRevenue, $totalTransaksi, $produkTerlaris, $perKategori): array
    {
        $insights = [];

        if ($produkTerlaris) {
            $persen = $totalRevenue > 0 ? round(($produkTerlaris->revenue / $totalRevenue) * 100, 1) : 0;
            $insights[] = "🏆 Produk terlaris: <strong>{$produkTerlaris->produk}</strong> menyumbang {$persen}% dari total revenue (Rp " . number_format($produkTerlaris->revenue, 0, ',', '.') . ")";
        }

        if ($perKategori->count() > 0) {
            $topKategori = $perKategori->sortByDesc('total')->first();
            $insights[] = "📦 Kategori unggulan: <strong>{$topKategori->kategori}</strong> dengan total Rp " . number_format($topKategori->total, 0, ',', '.');
        }

        $insights[] = "📊 Rata-rata pendapatan per transaksi: <strong>Rp " . number_format($totalRevenue / max($totalTransaksi, 1), 0, ',', '.') . "</strong>";

        return $insights;
    }
}
