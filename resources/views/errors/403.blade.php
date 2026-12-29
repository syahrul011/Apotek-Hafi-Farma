<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Dibatasi | Apotek Hafi Farma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            color: #0F172A;
        }
        .error-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 20px;
            padding: 3rem 2.5rem;
            max-width: 520px;
            width: 100%;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        }
        .badge-code {
            display: inline-block;
            background: #FEE2E2;
            color: #DC2626;
            font-size: 0.875rem;
            font-weight: 800;
            padding: 0.35rem 1rem;
            border-radius: 999px;
            margin-bottom: 1.25rem;
            letter-spacing: 0.05em;
        }
        .error-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0F172A;
            margin-bottom: 0.75rem;
            letter-spacing: -0.02em;
        }
        .error-desc {
            font-size: 0.9375rem;
            color: #64748B;
            line-height: 1.6;
            margin-bottom: 2rem;
        }
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
        }
        .btn-primary {
            background: #1A1F6E;
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(26,31,110,0.25);
        }
        .btn-primary:hover { background: #131754; }
        .btn-outline {
            background: transparent;
            color: #475569;
            border: 1.5px solid #CBD5E1;
        }
        .btn-outline:hover { background: #F1F5F9; color: #0F172A; }
    </style>
</head>
<body>

    <div class="error-card">
        <span class="badge-code">403 FORBIDDEN</span>
        
        <h1 class="error-title">Akses Panel Dibatasi</h1>
        
        <p class="error-desc">
            {{ $exception->getMessage() ?: 'Akun Anda saat ini terdeteksi sebagai Pelanggan Toko dan tidak memiliki izin untuk mengelola panel Administrator apotek.' }}
        </p>

        <div class="btn-group">
            <a href="{{ route('admin.login') }}" class="btn btn-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                Masuk ke Akun Administrator
            </a>

            <a href="{{ route('beranda') }}" class="btn btn-outline">
                ← Kembali ke Beranda Apotek
            </a>
        </div>
    </div>

</body>
</html>

