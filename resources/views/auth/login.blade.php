<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Operasional Laundry</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body class="login-page">
    <div class="login-card">
        <h2>Sistem Operasional Laundry</h2>
        <p>Silakan login untuk melanjutkan</p>

        @if($errors->any())
            <div class="login-error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn-primary login-button">Login</button>
        </form>
    </div>
</body>
</html>
