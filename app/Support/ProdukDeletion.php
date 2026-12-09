<?php

namespace App\Support;

use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class ProdukDeletion
{
    /**
     * Hapus produk beserta seluruh transaksi pembelian dan penjualannya.
     */
    public function delete(Produk $produk): void
    {
        DB::transaction(function () use ($produk): void {
            $lockedProduk = Produk::query()
                ->whereKey($produk->id)
                ->lockForUpdate()
                ->first();

            if (! $lockedProduk) {
                return;
            }

            Penjualan::query()->where('produk_id', $lockedProduk->id)->delete();
            Pembelian::query()->where('produk_id', $lockedProduk->id)->delete();
            $lockedProduk->delete();
        });
    }
}
