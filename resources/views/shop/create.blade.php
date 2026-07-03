@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 style="margin-bottom:6px;">Tambah {{ $module['title'] }}</h1>
        <p class="muted" style="margin-top:0;">Isi data awal untuk modul {{ strtolower($module['title']) }}.</p>
    </div>
    <a class="btn btn-light" href="{{ route('shop.module.index', $moduleKey) }}">← Kembali</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('shop.module.store', $moduleKey) }}">
        @csrf
        @foreach ($module['fields'] as $field)
            <div class="form-group">
                <label>{{ $field }}</label>
                <input type="text" name="{{ \Illuminate\Support\Str::slug($field, '_') }}" placeholder="Masukkan {{ strtolower($field) }}">
            </div>
        @endforeach
        <div class="form-group">
            <label>Catatan</label>
            <textarea name="catatan" placeholder="Catatan tambahan"></textarea>
        </div>
        <button class="btn" type="submit">Simpan</button>
    </form>
</div>
@endsection
