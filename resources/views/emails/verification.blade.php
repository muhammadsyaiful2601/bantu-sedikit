<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Akun</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            background: #007bff;
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .content {
            padding: 30px;
            text-align: center;
        }

        .btn-verify {
            display: inline-block;
            background: #28a745;
            color: white !important;
            text-decoration: none;
            padding: 15px 40px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0;
        }

        .btn-verify:hover {
            background: #218838;
        }

        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #6c757d;
            font-size: 12px;
        }

        .warning {
            color: #dc3545;
            font-size: 13px;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Verifikasi Akun</h1>
        </div>
        <div class="content">
            <h2>Halo, {{ $name }}!</h2>
            <p>Admin telah mengirimkan permintaan verifikasi untuk akun Anda.</p>
            <p>Klik tombol di bawah ini untuk memverifikasi akun Anda:</p>
            <a href="{{ $verificationUrl }}" class="btn-verify">Verifikasi Akun</a>
            <p style="margin-top: 20px;">Atau salin link berikut ke browser Anda:</p>
            <p style="word-break: break-all; color: #007bff; font-size: 13px;">{{ $verificationUrl }}</p>
            <p>Link verifikasi ini berlaku selama <strong>1 hari</strong>.</p>
            <p class="warning">Jika Anda tidak melakukan pendaftaran, abaikan email ini.</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Perpustakaan. All rights reserved.</p>
        </div>
    </div>
</body>

</html>
