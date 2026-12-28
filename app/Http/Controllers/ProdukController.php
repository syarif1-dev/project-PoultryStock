<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\RiwayatAktivitas;

class ProdukController extends Controller
{
    // =========================
    // MENAMPILKAN DATA PRODUK
    // =========================

    public function index()
    {
        $items = Produk::with('stokProduk')
            ->latest()
            ->paginate(12);

        return view('produk.index', compact('items'));
    }

    // =========================
    // TAMBAH PRODUK
    // KHUSUS ADMIN
    // =========================

    public function create()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('produk.create');
    }

    // =========================
    // SIMPAN PRODUK
    // KHUSUS ADMIN
    // =========================

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $data = $request->validate([
            'nama_produk' => 'required|string|max:100',
            'kategori' => 'nullable|string|max:50',
            'satuan' => 'required|string|max:20',
            'harga_jual' => 'required|numeric|min:0',
            'batas_minimum_kg' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $produk = Produk::create($data);

        RiwayatAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Menambahkan produk ' . $produk->nama_produk,
        ]);

        return redirect()->route('produk.index')
            ->with('success', 'Data produk berhasil ditambahkan.');
    }

    // =========================
    // EDIT PRODUK
    // KHUSUS ADMIN
    // =========================

    public function edit(Produk $item)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('produk.edit', compact('item'));
    }

    // =========================
    // UPDATE PRODUK
    // KHUSUS ADMIN
    // =========================

    public function update(Request $request, Produk $item)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $data = $request->validate([
            'nama_produk' => 'required|string|max:100',
            'kategori' => 'nullable|string|max:50',
            'satuan' => 'required|string|max:20',
            'harga_jual' => 'required|numeric|min:0',
            'batas_minimum_kg' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $item->update($data);

        RiwayatAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Mengubah produk ' . $item->nama_produk,
        ]);

        return redirect()->route('produk.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    // =========================
    // HAPUS PRODUK
    // KHUSUS ADMIN
    // =========================

    public function destroy(Produk $item)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        if (
            $item->detailPenjualan()->exists() ||
            $item->stokProduk()->exists() ||
            $item->hasilProduksi()->exists() ||
            $item->kondisiProduk()->exists()
        ) {
            return back()->with(
                'error',
                'Produk tidak dapat dihapus karena sudah memiliki riwayat stok, produksi, atau transaksi.'
            );
        }

        $namaProduk = $item->nama_produk;

        $item->delete();

        RiwayatAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Menghapus produk ' . $namaProduk,
        ]);

        return redirect()->route('produk.index')
            ->with('success', 'Data produk berhasil dihapus.');
    }
}
