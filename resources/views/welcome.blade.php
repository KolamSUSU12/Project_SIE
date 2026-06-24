<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Redirecting...</title>
    <meta http-equiv="refresh" content="1;url={{ route('login') }}">
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f4f6;
            color: #111827;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }

        .box {
            background: #fff;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            text-align: center;
            max-width: 420px;
        }

        .title {
            font-size: 1.5rem;
            margin-bottom: 12px;
        }

        .text {
            color: #4b5563;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="box">
        <div class="title">Mengalihkan ke halaman login...</div>
        <p class="text">
            Halaman ini sekarang hanya sebagai halaman sementara.<br>
            Kamu akan diarahkan ke <a href="{{ route('login') }}">login</a> dalam beberapa detik.
        </p>
        <p class="text">Jika tidak otomatis berpindah, klik tautan di atas.</p>
    </div>
</body>
</html>
