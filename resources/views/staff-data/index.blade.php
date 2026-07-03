@extends('layouts.app')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px;">
        <div>
            <h1 style="margin-top:0;">Data Staff</h1>
            <p class="muted">Staff hanya melihat data miliknya sendiri. Admin dan super admin melihat semua data.</p>
        </div>
        <a class="btn" href="{{ route('staff-data.create') }}">Input Data</a>
    </div>

    @if ($items->isEmpty())
        <p class="muted">Belum ada data.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Keterangan</th>
                    <th>Diinput Oleh</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->jabatan ?? '-' }}</td>
                        <td>{{ $item->telepon ?? '-' }}</td>
                        <td>{{ $item->alamat ?? '-' }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                        <td>{{ $item->user?->name ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top:16px;">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection
