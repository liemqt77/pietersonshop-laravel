@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 style="margin-bottom:6px;">{{ $module['icon'] }} {{ $module['title'] }}</h1>
        <p class="muted" style="margin-top:0;">{{ $module['description'] }}</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a class="btn btn-light" href="{{ route('dashboard') }}">← Menu</a>
        @if ($moduleKey !== 'reports')
            <a class="btn" href="{{ route('shop.module.create', $moduleKey) }}">+ Tambah</a>
        @endif
    </div>
</div>

<div class="card">
    @if ($entries->isEmpty())
        <p class="muted">Belum ada data {{ strtolower($module['title']) }}. Klik tombol tambah untuk membuat data pertama.</p>
    @else
        <table>
            <thead>
                <tr>
                    @foreach ($module['fields'] as $field)
                        <th>{{ $field }}</th>
                    @endforeach
                    <th>Input Oleh</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($entries as $entry)
                    <tr>
                        @foreach ($module['fields'] as $field)
                            @php $key = \Illuminate\Support\Str::slug($field, '_'); @endphp
                            <td>{{ $entry->payload[$key] ?? '-' }}</td>
                        @endforeach
                        <td>{{ $entry->user?->name ?? '-' }}</td>
                        <td>{{ $entry->created_at?->format('d M Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top:16px;">{{ $entries->links() }}</div>
    @endif
</div>

<div class="card">
    <h2 style="margin-top:0;">Catatan Pengembangan</h2>
    <p class="muted">Data modul ini sudah disimpan di tabel umum <code>shop_entries</code>. Untuk tahap produksi, tabel ini bisa dipecah menjadi tabel khusus seperti <code>sales_orders</code>, <code>sales_order_items</code>, <code>invoices</code>, <code>invoice_items</code>, <code>products</code>, dan <code>payments</code>.</p>
</div>
@endsection
