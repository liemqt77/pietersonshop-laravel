<?php

namespace App\Http\Controllers;

use App\Models\ShopEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    private array $modules = [
        'sales-orders' => [
            'title' => 'Sales Order / SO', 'icon' => '🧾', 'description' => 'Kelola pesanan penjualan sebelum dibuat invoice.',
            'fields' => ['Nomor SO', 'Tanggal', 'Customer', 'Status', 'Total'],
        ],
        'invoices' => [
            'title' => 'Invoice', 'icon' => '💳', 'description' => 'Kelola tagihan customer berdasarkan SO atau transaksi langsung.',
            'fields' => ['Nomor Invoice', 'Tanggal', 'Customer', 'Jatuh Tempo', 'Status Pembayaran', 'Total'],
        ],
        'products' => [
            'title' => 'Produk', 'icon' => '📦', 'description' => 'Master barang/jasa yang dijual di shop.',
            'fields' => ['Kode SKU', 'Nama Produk', 'Kategori', 'Harga Jual', 'Stok'],
        ],
        'customers' => [
            'title' => 'Customer', 'icon' => '👥', 'description' => 'Data pelanggan untuk SO dan invoice.',
            'fields' => ['Nama Customer', 'Telepon', 'Email', 'Alamat'],
        ],
        'suppliers' => [
            'title' => 'Supplier', 'icon' => '🚚', 'description' => 'Data pemasok untuk kebutuhan pembelian dan stok.',
            'fields' => ['Nama Supplier', 'Telepon', 'Email', 'Alamat'],
        ],
        'payments' => [
            'title' => 'Pembayaran', 'icon' => '💰', 'description' => 'Pencatatan pembayaran invoice/customer.',
            'fields' => ['Nomor Pembayaran', 'Invoice', 'Tanggal Bayar', 'Metode', 'Nominal'],
        ],
        'stocks' => [
            'title' => 'Stok Barang', 'icon' => '🏷️', 'description' => 'Pantau stok masuk, stok keluar, dan sisa inventory.',
            'fields' => ['Produk', 'Stok Awal', 'Masuk', 'Keluar', 'Stok Akhir'],
        ],
        'reports' => [
            'title' => 'Laporan', 'icon' => '📊', 'description' => 'Ringkasan penjualan, invoice, pembayaran, dan stok.',
            'fields' => ['Periode', 'Total SO', 'Total Invoice', 'Pembayaran Masuk', 'Piutang'],
        ],
    ];

    public function index(string $module)
    {
        abort_unless(isset($this->modules[$module]), 404);

        $entries = ShopEntry::with('user')
            ->where('module', $module)
            ->latest()
            ->paginate(15);

        return view('shop.index', [
            'moduleKey' => $module,
            'module' => $this->modules[$module],
            'entries' => $entries,
        ]);
    }

    public function create(string $module)
    {
        abort_unless(isset($this->modules[$module]), 404);

        return view('shop.create', [
            'moduleKey' => $module,
            'module' => $this->modules[$module],
        ]);
    }

    public function store(Request $request, string $module)
    {
        abort_unless(isset($this->modules[$module]), 404);

        $payload = [];
        foreach ($this->modules[$module]['fields'] as $field) {
            $key = Str::slug($field, '_');
            $payload[$key] = $request->input($key);
        }
        $payload['catatan'] = $request->input('catatan');

        ShopEntry::create([
            'module' => $module,
            'payload' => $payload,
            'status' => $payload['status'] ?? 'draft',
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('shop.module.index', $module)
            ->with('success', 'Data '.$this->modules[$module]['title'].' berhasil disimpan.');
    }
}
