<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RENI (Rental Iphone)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(59, 130, 246, 0.22), transparent 28%),
                linear-gradient(135deg, #0f172a 0%, #111827 50%, #1f2937 100%);
        }

        .auth-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 2rem 0;
        }

        .auth-card {
            border: 0;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.32);
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);
        }

        .auth-visual {
            min-height: 100%;
            background:
                linear-gradient(160deg, rgba(37, 99, 235, 0.88), rgba(17, 24, 39, 0.82)),
                url('https://images.unsplash.com/photo-1592286927505-1def25115558?auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: #fff;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            padding: .45rem .9rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            width: fit-content;
        }

        .auth-form {
            padding: 3rem;
        }

        .form-control {
            border-radius: 14px;
            padding: .85rem 1rem;
        }

        .btn-auth {
            border-radius: 14px;
            padding: .85rem 1rem;
            font-weight: 700;
        }

        .helper-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        .helper-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 991.98px) {
            .auth-visual {
                min-height: 260px;
                padding: 2rem;
            }

            .auth-form {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-10">
                    <div class="auth-card">
                        <div class="row g-0">
                            <div class="col-lg-5">
                                <div class="auth-visual h-100">
                                    <div>
                                        <div class="brand-pill mb-4">
                                            <span class="fw-bold">RENI</span>
                                            <span class="opacity-75">Rental Iphone</span>
                                        </div>
                                        <h1 class="display-6 fw-bold mb-3">Masuk untuk lanjut sewa iPhone.</h1>
                                        <p class="lead mb-0 text-white-75">
                                            Akses catalog, booking aktif, pembayaran lokal, dan riwayat transaksi dari satu akun.
                                        </p>
                                    </div>

                                </div>
                            </div>

                            <div class="col-lg-7">
                                <div class="auth-form">
                                    <div class="mb-4">
                                        <h2 class="fw-bold mb-2">Login</h2>
                                        <p class="text-muted mb-0">Gunakan email dan password yang sudah terdaftar.</p>
                                    </div>

                                    @if (session('status'))
                                        <div class="alert alert-success">
                                            {{ session('status') }}
                                        </div>
                                    @endif

                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul class="mb-0 ps-3">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <form method="POST" action="{{ route('login') }}">
                                        @csrf

                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input
                                                id="email"
                                                type="email"
                                                name="email"
                                                value="{{ old('email') }}"
                                                class="form-control"
                                                placeholder="nama@email.com"
                                                required
                                                autofocus
                                                autocomplete="username"
                                            >
                                        </div>

                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <input
                                                id="password"
                                                type="password"
                                                name="password"
                                                class="form-control"
                                                placeholder="Masukkan password"
                                                required
                                                autocomplete="current-password"
                                            >
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                                            <label class="form-check-label d-flex align-items-center gap-2">
                                                <input type="checkbox" name="remember" class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
                                                <span>Remember me</span>
                                            </label>

                                            <a href="{{ route('register') }}" class="helper-link">Belum punya akun?</a>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-auth w-100">
                                            Login
                                        </button>
                                    </form>

                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 pt-2">
                                        <a href="/" class="helper-link">Kembali ke home</a>
                                        <a href="/catalog" class="helper-link">Lihat catalog</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
