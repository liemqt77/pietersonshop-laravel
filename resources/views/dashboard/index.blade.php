@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 style="margin-bottom:6px;">Menu Aplikasi</h1>
        <p class="muted" style="margin-top:0;">Pilih menu seperti launcher Android agar pencarian halaman lebih mudah.</p>
    </div>
    <a class="btn" href="{{ route('staff-data.create') }}">+ Input Cepat</a>
</div>

<div class="grid">
    <div class="stat"><h3>Total User</h3><strong>{{ $totalUsers }}</strong></div>
    <div class="stat"><h3>Total Staff</h3><strong>{{ $totalStaff }}</strong></div>
    <div class="stat"><h3>Total Data Masuk</h3><strong>{{ $totalInputData }}</strong></div>
</div>

<input class="app-search" data-app-search placeholder="Cari menu: SO, Invoice, Produk, Customer, Staff...">

<div class="app-grid">
    @php
        $menus = [
            ['Dashboard', 'Ringkasan toko', '🏠', route('dashboard')],
            ['Sales Order / SO', 'Pesanan penjualan', '🧾', route('shop.sales-orders.index')],
            ['Invoice', 'Tagihan customer', '💳', route('shop.invoices.index')],
            ['Produk', 'Master barang', '📦', route('shop.products.index')],
            ['Customer', 'Data pelanggan', '👥', route('shop.customers.index')],
            ['Supplier', 'Data pemasok', '🚚', route('shop.suppliers.index')],
            ['Pembayaran', 'Payment masuk', '💰', route('shop.payments.index')],
            ['Stok Barang', 'Inventory toko', '🏷️', route('shop.stocks.index')],
            ['Laporan', 'Rekap penjualan', '📊', route('shop.reports.index')],
            ['Input Staff', 'Form data staff', '📝', route('staff-data.create')],
            ['Data Staff', 'List input staff', '👤', route('staff-data.index')],
        ];
    @endphp

    @foreach ($menus as [$name, $desc, $icon, $url])
        <a class="app-icon" href="{{ $url }}" data-app-item="{{ $name }} {{ $desc }}">
            <span class="emoji">{{ $icon }}</span>
            <strong>{{ $name }}</strong>
            <small>{{ $desc }}</small>
        </a>
    @endforeach
</div>

<div class="card" style="margin-top:20px;">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px;">
        <h2 style="margin-top:0;">Data Terbaru</h2>
        <a class="btn" href="{{ route('staff-data.create') }}">Input Data</a>
    </div>

    @if ($latestStaffData->isEmpty())
        <p class="muted">Belum ada data yang diinput.</p>
    @else
        <table>
            <thead><tr><th>Nama</th><th>Jabatan</th><th>Diinput Oleh</th><th>Tanggal</th></tr></thead>
            <tbody>
                @foreach ($latestStaffData as $item)
                    <tr>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->jabatan ?? '-' }}</td>
                        <td>{{ $item->user?->name ?? '-' }}</td>
                        <td>{{ $item->created_at?->format('d M Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
