
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - PoultryStock</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #F5F8F5;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #263B32;
        }

        .login-wrapper {
            width: 100%;
            max-width: 430px;
        }

        .login-panel {
            background: #FFFFFF;
            padding: 38px;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(30, 70, 52, 0.10);
            border: 1px solid #E6EEE8;
        }

        .brand {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-icon {
            width: 58px;
            height: 58px;
            background: #28664F;
            color: white;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 27px;
            font-weight: bold;
        }

        h1 {
            margin: 0;
            color: #28664F;
            font-size: 27px;
        }

        .subtitle {
            color: #7A8980;
            font-size: 13px;
            line-height: 1.6;
            margin-top: 9px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 20px;
            margin: 0 0 7px;
            color: #263B32;
        }

        .welcome p {
            font-size: 13px;
            color: #7A8980;
            margin: 0;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #34483D;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #DCE6DE;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus {
            border-color: #39765F;
            box-shadow: 0 0 0 3px rgba(57, 118, 95, 0.10);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #66756B;
            margin-top: 4px;
        }

        .remember input {
            accent-color: #28664F;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            margin-top: 23px;
            background: #28664F;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #1F513F;
        }

        .error-box {
            background: #FFF1F0;
            border: 1px solid #FECACA;
            color: #B42318;
            padding: 12px 14px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .field-error {
            color: #B42318;
            font-size: 12px;
            margin-top: 7px;
        }

        .input-error {
            border-color: #D92D20 !important;
        }

        .footer {
            text-align: center;
            margin-top: 24px;
            font-size: 11px;
            color: #98A69D;
        }

        @media (max-width: 480px) {
            .login-panel {
                padding: 28px 23px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-panel">

        <div class="brand">
            <div class="brand-icon">P</div>
            <h1>PoultryStock</h1>
            <div class="subtitle">
                Sistem Manajemen Persediaan dan Produksi
            </div>
        </div>

        <div class="welcome">
            <h2>Selamat Datang!</h2>
            <p>Silakan masuk menggunakan akun Anda.</p>
        </div>

        {{-- Pesan kesalahan login --}}
        @if(session('error'))
            <div class="error-box">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error-box">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    class="{{ $errors->has('username') ? 'input-error' : '' }}"
                    required
                    autofocus
                >

                @error('username')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    class="{{ $errors->has('password') ? 'input-error' : '' }}"
                    required
                >
<div style="text-align:right; margin-top:10px;">
    <a href="{{ route('password.request') }}"
       style="color:#28664f; text-decoration:none; font-size:13px;">
        Lupa Password?
    </a>
</div>
                @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Ingat saya
            </label>

            <button type="submit" class="login-button">
                Masuk ke Akun
            </button>
        </form>

        <div class="footer">
            © {{ date('Y') }} PoultryStock. All rights reserved.
        </div>

    </div>

</div>

</body>
</html>
