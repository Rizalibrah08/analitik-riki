<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Services\DataCleaningService;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ImportController extends Controller
{
    public function index()
    {
        $count = Penjualan::count();
        return view('import.index', compact('count'));
    }

    public function store(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls']);

        $spreadsheet = IOFactory::load($request->file('file')->getPathname());
        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $header = array_shift($rows); // remove header row
        $imported = 0;

        Penjualan::truncate();

        foreach ($rows as $row) {
            $tanggal = $this->parseDate($row['B'] ?? null);
            Penjualan::create([
                'tanggal' => $tanggal,
                'produk' => $row['C'] ?? null,
                'kategori' => $row['D'] ?? null,
                'jumlah' => is_numeric($row['E'] ?? null) ? (int) $row['E'] : null,
                'harga' => is_numeric($row['F'] ?? null) ? (int) $row['F'] : null,
                'total' => is_numeric($row['G'] ?? null) ? (float) $row['G'] : null,
                'is_cleaned' => false,
            ]);
            $imported++;
        }

        return redirect()->route('import.index')->with('success', "Berhasil mengimpor {$imported} baris data.");
    }

    private function parseDate($value): ?string
    {
        if (empty($value)) return null;

        // Excel serial date number
        if (is_numeric($value)) {
            try {
                return Date::excelToDateTimeObject((int) $value)->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }

        // Try common date formats
        $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y', 'm/d/Y', 'Y/m/d'];
        foreach ($formats as $format) {
            $date = \DateTime::createFromFormat($format, $value);
            if ($date && $date->format($format) === $value) {
                return $date->format('Y-m-d');
            }
        }

        // Try strtotime as fallback
        $timestamp = strtotime($value);
        if ($timestamp) return date('Y-m-d', $timestamp);

        return null;
    }

    public function clean(DataCleaningService $service)
    {
        $result = $service->clean();
        return redirect()->route('import.index')->with('success',
            "Cleaning selesai: {$result['total_processed']} diproses, {$result['fixed']} diperbaiki, {$result['deleted']} dihapus.");
    }
}
