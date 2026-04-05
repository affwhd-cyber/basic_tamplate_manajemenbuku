<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Form Registrasi</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container" style="max-width:400px;">
    <h1>Form Registrasi</h1>

    {{-- Tampilkan error validasi --}}
    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('registerProses') }}" method="post">
        @csrf
        <div class="form-group">
            <label for="">Nama Lengkap</label>
            <input type="text" name="name" placeholder="Masukkan nama lengkap..." value="{{ old('name') }}" required>
        </div>
        <div class="form-group">
            <label for="">Email</label>
            <input type="email" name="email" placeholder="Masukkan email..." value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label for="">Password</label>
            <input type="password" name="password" placeholder="Minimal 8 karakter" required>
        </div>
        <div class="form-group">
            <label for="">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
        </div>
        <button type="submit" class="tombol">Daftar</button>
    </form>

    <p style="margin-top: 20px; text-align: center;">
        Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
    </p>
</div>
</body>
</html>