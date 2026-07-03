@extends('layouts.app')

@section('content')
<div class="card">
    <h1 style="margin-top:0;">Input Data Staff</h1>
    <p class="muted">Form ini dapat digunakan oleh staff. Admin dan super admin juga tetap bisa menginput data.</p>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('staff-data.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" name="nama" id="nama" value="{{ old('nama') }}" required>
        </div>
        <div class="form-group">
            <label for="jabatan">Jabatan</label>
            <input type="text" name="jabatan" id="jabatan" value="{{ old('jabatan') }}">
        </div>
        <div class="form-group">
            <label for="telepon">Telepon</label>
            <input type="text" name="telepon" id="telepon" value="{{ old('telepon') }}">
        </div>
        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea name="alamat" id="alamat">{{ old('alamat') }}</textarea>
        </div>
        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan">{{ old('keterangan') }}</textarea>
        </div>
        <button class="btn" type="submit">Simpan Data</button>
        <a class="btn btn-secondary" href="{{ route('staff-data.index') }}">Lihat Data</a>
    </form>
</div>
@endsection
