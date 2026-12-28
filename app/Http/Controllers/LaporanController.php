<?php
namespace App\Http\Controllers;
use App\Models\Produksi;
use App\Models\StokProduk;
use App\Models\BahanBaku;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProduksiExport;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $produksi = $this->produksiQuery($request)
            ->paginate(15, ['*'], 'produksi_page')
            ->withQueryString();

        // Mengambil stok produk tanpa pemisahan kualitas
        $stok = StokProduk::with('produk')
            ->orderBy('produk_id')
            ->get();

        // Mengambil seluruh bahan baku
        $bahan = BahanBaku::all();

        // Total stok ayam hidup
        $totalStokEkor = BahanBaku::where('jenis_bahan', 'ayam_hidup')
            ->sum('stok_ekor');

        // Total seluruh stok produk jadi
        $totalStokProduk = StokProduk::sum('jumlah_kg');

        // Jumlah produksi bulan ini
        $totalProduksiBulanIni = Produksi::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->count();

        return view('laporan.index', compact(
            'produksi',
            'stok',
            'bahan',
            'totalStokEkor',
            'totalStokProduk',
            'totalProduksiBulanIni'
        ));
    }

    // Query produksi berdasarkan filter tanggal
    private function produksiQuery(Request $request)
    {
        $query = Produksi::query();

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        return $query->latest();
    }

    // Export PDF
    public function exportPdf(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $produksi = $this->produksiQuery($request)->get();

        $pdf = Pdf::loadView('laporan.produksi-pdf', compact('produksi'));

        return $pdf->download('laporan-produksi.pdf');
    }

    // Export Excel
    public function exportExcel(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $produksi = $this->produksiQuery($request)->get();

        return Excel::download(
            new ProduksiExport($produksi),
            'laporan-produksi.xlsx'
        );
    }
}