@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 430px; margin: 50px auto;">
    <h1 style="margin-top:0;">Login</h1>
    <p class="muted">Masuk sebagai super admin, admin, atau staff.</p>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div class="form-group">
            <label style="font-weight:400;">
                <input type="checkbox" name="remember" value="1" style="width:auto;"> Ingat saya
            </label>
        </div>
        <button class="btn" type="submit">Login</button>
    </form>

    <hr style="margin: 22px 0; border:0; border-top:1px solid #e5e7eb;">
    <p class="muted" style="font-size: 13px; line-height: 1.5;">
        Akun demo setelah menjalankan seeder:<br>
        superadmin@example.com / password123<br>
        admin@example.com / password123<br>
        staff@example.com / password123
    </p>
</div>
@endsection
