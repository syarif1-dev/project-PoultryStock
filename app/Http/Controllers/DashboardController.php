<?php
namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\StokProduk;
use App\Models\Produksi;
use App\Models\KondisiProduk;
use App\Models\Penerimaan;
use App\Models\Supplier;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\PengeluaranOperasional;
use App\Models\RiwayatAktivitas;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;

        // DASHBOARD ADMIN
        if ($role === 'admin') {
            $data = [
                'totalBahanBaku' => BahanBaku::sum('stok_kg'),

                'totalEkor' => BahanBaku::where('jenis_bahan', 'ayam_hidup')
                    ->sum('stok_ekor'),

                'totalProdukJadi' => StokProduk::sum('jumlah_kg'),

                'totalSupplier' => Supplier::count(),

                'totalPelangganAktif' => Pelanggan::where('is_active', true)
                    ->count(),

                'totalPenerimaan' => Penerimaan::count(),

                'totalPenjualan' => Penjualan::count(),

                'aktivitas' => RiwayatAktivitas::with('user')
                    ->latest('tanggal_aktivitas')
                    ->take(8)
                    ->get(),
            ];

            $view = 'admin.dashboard';
        }

        // DASHBOARD STAFF PRODUKSI
        elseif ($role === 'produksi') {
            $data = [
                'totalBahanBaku' => BahanBaku::sum('stok_kg'),
                'totalEkor' => BahanBaku::sum('stok_ekor'),
                'totalProdukJadi' => StokProduk::sum('jumlah_kg'),
                'totalProduksi' => Produksi::count(),

                'totalProdukBermasalah' => KondisiProduk::whereIn(
                    'status_penanganan',
                    ['menunggu', 'diolah_ulang']
                )->count(),

                'aktivitas' => RiwayatAktivitas::with('user')
                    ->latest('tanggal_aktivitas')
                    ->take(8)
                    ->get(),
            ];

            $view = 'produksi.dashboard';
        }

        // DASHBOARD OWNER
        elseif ($role === 'owner') {
            $bulan = now()->month;
            $tahun = now()->year;

            $stokAyamMenipis = BahanBaku::where('jenis_bahan', 'ayam_hidup')
                ->where('batas_minimum_ekor', '>', 0)
                ->whereColumn('stok_ekor', '<=', 'batas_minimum_ekor')
                ->get();

            $stokProdukMenipis = Produk::withSum(
                'stokProduk as total_stok_kg',
                'jumlah_kg'
            )->get()->filter(function ($produk) {
                return $produk->batas_minimum_kg > 0 &&
                    ($produk->total_stok_kg ?? 0) <= $produk->batas_minimum_kg;
            });

            $data = [
                'totalPenjualanBulanIni' => Penjualan::whereMonth('tanggal', $bulan)
                    ->whereYear('tanggal', $tahun)
                    ->sum('total_harga'),

                'totalPengeluaranBulanIni' => PengeluaranOperasional::whereMonth('tanggal', $bulan)
                    ->whereYear('tanggal', $tahun)
                    ->sum('jumlah'),

                'stokAyamMenipis' => $stokAyamMenipis,
                'stokProdukMenipis' => $stokProdukMenipis,
                'totalBahanBaku' => BahanBaku::sum('stok_kg'),
                'totalEkor' => BahanBaku::sum('stok_ekor'),
                'totalProdukJadi' => StokProduk::sum('jumlah_kg'),
                'totalProduksi' => Produksi::count(),

                'totalProdukBermasalah' => KondisiProduk::whereIn(
                    'status_penanganan',
                    ['menunggu', 'diolah_ulang']
                )->count(),

                'aktivitas' => RiwayatAktivitas::with('user')
                    ->latest('tanggal_aktivitas')
                    ->take(8)
                    ->get(),
            ];

            $view = 'owner.dashboard';
        }

        else {
            abort(403);
        }

        return view($view, $data);
    }
}