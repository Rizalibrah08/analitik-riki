<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportController extends Controller
{
    public function index()
    {
        return view('export.index');
    }

    public function excel()
    {
        $data = Penjualan::where('is_cleaned', true)->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->fromArray(['ID', 'Tanggal', 'Produk', 'Kategori', 'Jumlah', 'Harga', 'Total'], null, 'A1');

        // Data
        $row = 2;
        foreach ($data as $item) {
            $sheet->fromArray([
                $item->id,
                $item->tanggal?->format('Y-m-d'),
                $item->produk,
                $item->kategori,
                $item->jumlah,
                $item->harga,
                $item->total,
            ], null, "A{$row}");
            $row++;
        }

        $filename = 'laporan_penjualan_' . date('Ymd') . '.xlsx';
        $temp = storage_path("app/{$filename}");

        $writer = new Xlsx($spreadsheet);
        $writer->save($temp);

        return response()->download($temp, $filename)->deleteFileAfterSend();
    }

    public function pdf()
    {
        $data = Penjualan::where('is_cleaned', true)->get();
        $totalRevenue = $data->sum('total');
        $totalTransaksi = $data->count();

        $perProduk = Penjualan::where('is_cleaned', true)
            ->select('produk', DB::raw('SUM(total) as total'))
            ->groupBy('produk')->orderByDesc('total')->get();

        $pdf = Pdf::loadView('export.pdf', compact('data', 'totalRevenue', 'totalTransaksi', 'perProduk'));
        return $pdf->download('laporan_penjualan_' . date('Ymd') . '.pdf');
    }
}
