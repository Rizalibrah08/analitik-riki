<?php

namespace App\Services;

use App\Models\Penjualan;
use Illuminate\Support\Facades\DB;

class DataCleaningService
{
    public function clean(): array
    {
        // 1. Hapus record yang tanggal NULL
        $deleted = Penjualan::where('is_cleaned', false)
            ->whereNull('tanggal')
            ->delete();

        // 2. Imputasi produk NULL → 'Tidak Diketahui'
        DB::table('penjualans')
            ->where('is_cleaned', false)
            ->where(function ($q) {
                $q->whereNull('produk')->orWhere('produk', '');
            })
            ->update(['produk' => 'Tidak Diketahui']);

        // 3. Imputasi kategori NULL → 'Tidak Diketahui'
        DB::table('penjualans')
            ->where('is_cleaned', false)
            ->where(function ($q) {
                $q->whereNull('kategori')->orWhere('kategori', '');
            })
            ->update(['kategori' => 'Tidak Diketahui']);

        // 4. Standardisasi teks - Title Case (MySQL: CONCAT(UPPER(LEFT), LOWER(REST)) per kata)
        // Untuk simplicity, gunakan LOWER dulu lalu capitalize di PHP batch kecil
        // Atau langsung pakai query MySQL yang men-Title Case:
        DB::statement("
            UPDATE penjualans
            SET produk = CONCAT(UPPER(SUBSTRING(LOWER(TRIM(produk)),1,1)), SUBSTRING(LOWER(TRIM(produk)),2))
            WHERE is_cleaned = 0
        ");

        DB::statement("
            UPDATE penjualans
            SET kategori = CONCAT(UPPER(SUBSTRING(LOWER(TRIM(kategori)),1,1)), SUBSTRING(LOWER(TRIM(kategori)),2))
            WHERE is_cleaned = 0
        ");

        // 5. Recalculate total = jumlah * harga
        $fixed = DB::table('penjualans')
            ->where('is_cleaned', false)
            ->whereNotNull('jumlah')
            ->whereNotNull('harga')
            ->whereRaw('total != jumlah * harga OR total IS NULL')
            ->update(['total' => DB::raw('jumlah * harga')]);

        // 6. Tandai semua sebagai cleaned
        $totalProcessed = DB::table('penjualans')
            ->where('is_cleaned', false)
            ->update(['is_cleaned' => true]);

        return [
            'deleted' => $deleted,
            'fixed' => $fixed,
            'total_processed' => $totalProcessed + $deleted,
        ];
    }
}
