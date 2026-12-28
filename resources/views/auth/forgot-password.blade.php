
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password - PoultryStock</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: #f1f5f2;
            font-family: Arial, sans-serif;
            color: #26372f;
        }

        .container {
            width: 420px;
            max-width: 100%;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .08);
        }

        .logo {
            color: #28664f;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        h1 {
            color: #28664f;
            margin: 0 0 10px;
            font-size: 27px;
        }

        .description {
            color: #68766f;
            line-height: 1.6;
            font-size: 14px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #d5ded8;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #28664f;
            box-shadow: 0 0 0 3px rgba(40, 102, 79, .1);
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 20px;
            border: none;
            border-radius: 8px;
            background: #28664f;
            color: white;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            transition: .2s;
        }

        button:hover {
            background: #1e503d;
        }

        .message {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.6;
        }

        .success {
            background: #e8f5ed;
            color: #236442;
            border: 1px solid #c8e6d2;
        }

        .error {
            background: #fdecec;
            color: #b42318;
            border: 1px solid #f5caca;
        }

        .reset-link {
            display: inline-block;
            margin-top: 8px;
            color: #28664f;
            font-weight: bold;
            text-decoration: underline;
            word-break: break-word;
        }

        .reset-link:hover {
            color: #1e503d;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 23px;
            color: #28664f;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .back:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .container {
                padding: 27px 22px;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="logo">
            PoultryStock
        </div>

        <h1>Lupa Password?</h1>

        <p class="description">
            Masukkan email yang terdaftar pada akun PoultryStock.
            Sistem akan membuat tautan untuk mengatur ulang password kamu.
        </p>

        {{-- Pesan berhasil --}}
        @if (session('status'))
            <div class="message success">
                {{ session('status') }}
            </div>
        @endif

        {{-- Pesan error --}}
        @if ($errors->any())
            <div class="message error">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Tautan reset password lokal --}}
        @if (session('reset_link'))
            <div class="message success">
                <strong>Tautan reset password berhasil dibuat!</strong>

                <p>
                    Klik tautan di bawah untuk membuat password baru.
                </p>

                <a href="{{ session('reset_link') }}" class="reset-link">
                    Reset Password Sekarang →
                </a>
            </div>
        @endif

        {{-- Form email --}}
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <label for="email">
                Email Terdaftar
            </label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email akun kamu"
                autocomplete="email"
                required
            >

            <button type="submit">
                Buat Link Reset Password
            </button>
        </form>

        <a href="{{ route('login') }}" class="back">
            ← Kembali ke Login
        </a>

    </div>

</body>
</html>
