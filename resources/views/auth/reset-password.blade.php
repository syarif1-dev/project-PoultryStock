
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Password Baru - PoultryStock</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f1f5f2;
            font-family: Arial, sans-serif;
            color: #26372f;
        }

        .container {
            width: 420px;
            max-width: 92%;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
        }

        h1 {
            color: #28664f;
            margin: 0 0 10px;
            font-size: 27px;
        }

        p {
            color: #68766f;
            font-size: 14px;
            line-height: 1.6;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #d5ded8;
            border-radius: 8px;
            outline: none;
        }

        input:focus {
            border-color: #28664f;
            box-shadow: 0 0 0 3px rgba(40,102,79,.1);
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 24px;
            border: none;
            border-radius: 8px;
            background: #28664f;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1e503d;
        }

        .error {
            background: #fdecec;
            color: #b42318;
            padding: 12px;
            border-radius: 7px;
            margin-top: 15px;
            font-size: 13px;
        }

        .hint {
            font-size: 12px;
            color: #78857e;
            margin-top: 6px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Buat Password Baru</h1>

        <p>
            Silakan buat password baru untuk akun PoultryStock kamu.
        </p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <label>Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email', $email) }}"
                required
            >

            <label>Password Baru</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan password baru"
                minlength="8"
                required
            >
            <div class="hint">Minimal 8 karakter.</div>

            <label>Konfirmasi Password</label>
            <input
                type="password"
                name="password_confirmation"
                placeholder="Ulangi password baru"
                minlength="8"
                required
            >

            <button type="submit">
                Simpan Password Baru
            </button>
        </form>
    </div>
</body>
</html>
