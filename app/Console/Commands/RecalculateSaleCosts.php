<?php

namespace App\Console\Commands;

use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Support\FinancialAmount;
use Illuminate\Console\Command;

class RecalculateSaleCosts extends Command
{
    protected $signature = 'bookkeeping:recalculate-sale-costs {--apply : Simpan koreksi; tanpa opsi ini hanya menampilkan ringkasan dry-run}';

    protected $description = 'Hitung ulang harga pokok, total beli, dan laba setiap penjualan berdasarkan pembelian yang masih ada pada tanggal penjualan.';

    public function handle(): int
    {
        $apply = (bool) $this->option('apply');
        $changed = 0;
        $unchanged = 0;

        Penjualan::query()
            ->with('produk.pembelians')
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get()
            ->each(function (Penjualan $sale) use (&$changed, &$unchanged, $apply): void {
                $purchase = $sale->produk->pembelians
                    ->sortBy(fn (Pembelian $item) => $item->tanggal->format('Y-m-d').'-'.str_pad((string) $item->id, 20, '0', STR_PAD_LEFT))
                    ->filter(fn (Pembelian $item) => $item->tanggal->lte($sale->tanggal))
                    ->last();

                if (! $purchase) {
                    $unchanged++;
                    return;
                }

                $cost = (string) $purchase->harga_beli;
                $quantity = (string) $sale->jumlah;
                $sellingPrice = (string) $sale->harga_jual;
                $totalCost = FinancialAmount::multiply($quantity, $cost);
                $profit = FinancialAmount::profit($quantity, $sellingPrice, $cost);

                $different = (string) $sale->harga_beli_satuan !== $cost
                    || (string) $sale->total_harga_beli !== $totalCost
                    || (string) $sale->laba !== $profit;

                if (! $different) {
                    $unchanged++;
                    return;
                }

                $changed++;

                if ($apply) {
                    $sale->update([
                        'harga_beli_satuan' => $cost,
                        'total_harga_beli' => $totalCost,
                        'laba' => $profit,
                    ]);
                }
            });

        $this->info(($apply ? 'Diterapkan: ' : 'Perubahan yang ditemukan: ').$changed.' penjualan');
        $this->line('Sudah sesuai: '.$unchanged.' penjualan');

        if (! $apply && $changed > 0) {
            $this->warn('Belum ada data yang diubah. Jalankan: php artisan bookkeeping:recalculate-sale-costs --apply');
        }

        return self::SUCCESS;
    }
}
