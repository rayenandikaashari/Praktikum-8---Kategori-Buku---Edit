<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <main>
        <div class="auth-container">
            <h1>Register</h1>

            @if ($errors->any())
                <div style="color: red; text-align:center; margin-bottom: 10px;">
                    <ul style="list-style:none; padding:0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div>
                    <label for="name">Nama</label>
                    <input id="name" type="text" name="name" required autofocus>
                </div>

                <div>
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" required>
                </div>

                <div>
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required>
                </div>

                <div>
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required>
                </div>

                <button type="submit">Daftar</button>
            </form>

            <p>Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
        </div>
    </main>
</body>
</html>
