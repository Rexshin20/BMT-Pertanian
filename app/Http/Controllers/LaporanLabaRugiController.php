<?php

namespace App\Http\Controllers;

use App\Models\Pemilik;
use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Support\FinancialAmount;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class LaporanLabaRugiController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'tanggal_mulai' => ['nullable', 'date_format:Y-m-d'],
            'tanggal_selesai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:tanggal_mulai'],
            'pemilik' => ['nullable', 'string', 'exists:pemiliks,kode'],
        ]);

        $tanggalMulai = $filters['tanggal_mulai'] ?? Carbon::today()->startOfMonth()->toDateString();
        $tanggalSelesai = $filters['tanggal_selesai'] ?? Carbon::today()->toDateString();
        $query = Penjualan::query()
            ->with([
                'produk.pemilik',
                'produk.pembelians' => fn ($purchaseQuery) => $purchaseQuery
                    ->orderBy('tanggal')
                    ->orderBy('id'),
            ])
            ->whereDate('tanggal', '>=', $tanggalMulai)
            ->whereDate('tanggal', '<=', $tanggalSelesai);

        if (! empty($filters['pemilik'])) {
            $query->whereHas('produk.pemilik', fn ($ownerQuery) => $ownerQuery->where('kode', $filters['pemilik']));
        }

        $penjualanRows = $query
            ->latest('tanggal')
            ->latest('id')
            ->get()
            ->map(function (Penjualan $p): object {
                $purchase = $p->produk->pembelians
                    ->filter(fn (Pembelian $item) => $item->tanggal->lte($p->tanggal))
                    ->last();
                $hargaBeli = (string) ($purchase->harga_beli ?? $p->harga_beli_satuan);
                $totalBeli = FinancialAmount::multiply((string) $p->jumlah, $hargaBeli);
                $totalJual = FinancialAmount::multiply((string) $p->jumlah, (string) $p->harga_jual);

                return (object) [
                    'tanggal' => $p->tanggal,
                    'nama_barang' => trim($p->produk->nama),
                    'satuan' => trim($p->satuan ?: $p->produk->satuan),
                    'harga_beli' => $hargaBeli,
                    'harga_jual' => $p->harga_jual,
                    'jumlah' => $p->jumlah,
                    'total_harga_beli' => $totalBeli,
                    'total_harga_jual' => $totalJual,
                    'laba' => FinancialAmount::profit((string) $p->jumlah, (string) $p->harga_jual, $hargaBeli),
                    'ownerKode' => $p->produk->pemilik->kode ?? '',
                ];
            });

        $ringkasan = (object) [
            'total_hb' => $penjualanRows->sum(fn (object $p) => (float) $p->total_harga_beli),
            'total_hj' => $penjualanRows->sum(fn (object $p) => (float) $p->total_harga_jual),
            'total_laba' => $penjualanRows->sum(fn (object $p) => (float) $p->laba),
        ];

        $penjualans = $penjualanRows
            ->when(empty($filters['pemilik']), fn ($rows) => $rows
                // "Semua nama": penjualan yang tanggal, barang, satuan, dan harganya
                // sama digabung jadi satu baris (jumlah + laba dijumlah).
                ->groupBy(fn ($p) => $p->tanggal->format('Y-m-d')
                    .'|'.mb_strtolower($p->nama_barang)
                    .'|'.mb_strtolower($p->satuan)
                    .'|'.sprintf('%.4f', (float) $p->harga_beli)
                    .'|'.sprintf('%.4f', (float) $p->harga_jual))
                ->map(fn ($group) => $group->count() === 1
                    ? $group->first()
                    : (object) [
                        'tanggal' => $group->first()->tanggal,
                        'nama_barang' => $group->first()->nama_barang,
                        'satuan' => $group->first()->satuan,
                        'harga_beli' => $group->first()->harga_beli,
                        'harga_jual' => $group->first()->harga_jual,
                        'jumlah' => (string) $group->sum('jumlah'),
                        'laba' => (string) $group->sum('laba'),
                        'ownerKode' => '',
                    ])
                ->values());

        return view('keuangan.laporan.index', [
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'ringkasan' => $ringkasan,
            'pemiliks' => Pemilik::query()->orderByRaw('CAST(kode AS DECIMAL(20, 0))')->get(),
            'pemilikTerpilih' => $filters['pemilik'] ?? '',
            'pemilikTerpilihNama' => ! empty($filters['pemilik'])
                ? Pemilik::query()->where('kode', $filters['pemilik'])->value('nama')
                : null,
            'pemilikTerpilihObj' => ! empty($filters['pemilik'])
                ? Pemilik::query()->where('kode', $filters['pemilik'])->first()
                : null,
            'penjualans' => $penjualans,
        ]);
    }
}
