<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Form Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container" style="max-width:400px;">
    <h1>Form Login</h1>

    {{-- Tampilkan error jika login gagal --}}
    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('loginProses') }}" method="post">
        @csrf
        <div class="form-group">
            <label for="">Email</label>
            <input type="email" name="email" placeholder="Masukkan email..." value="{{ old('email') }}">
        </div>
        <div class="form-group">
            <label for="">Password</label>
            <input type="password" name="password" placeholder="Masukkan password...">
        </div>
        <button type="submit" class="tombol">Login</button>
    </form>

    {{-- Tautan ke halaman registrasi --}}
    <p style="margin-top: 20px; text-align: center;">
        Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
    </p>
</div>
</body>
</html>