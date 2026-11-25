<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login</title>
</head>
<body>
    <h1>Login Praktikum</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('login.proses') }}">
        @csrf
        <p>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>
        </p>
        <p>
            <label for="password">Kata sandi</label>
            <input type="password" name="password" id="password" required>
        </p>
        <button type="submit">Masuk</button>
    </form>
</body>
</html>
