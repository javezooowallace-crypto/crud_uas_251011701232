<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - RumahKu Perabot</title>
    @include('partials.theme-init')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #312e81 0%, #4f46e5 50%, #818cf8 100%);
            font-family: 'Segoe UI', sans-serif;
        }

        [data-bs-theme="dark"] body {
            background: linear-gradient(135deg, #0b0d1a 0%, #1c2046 55%, #2a2f6b 100%);
        }

        .theme-fixed {
            position: fixed;
            top: 16px;
            right: 16px;
            z-index: 10;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border: 0;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .25);
        }

        .btn-brand {
            background: #4f46e5;
            border-color: #4f46e5;
            color: #fff;
        }

        .btn-brand:hover {
            background: #3730a3;
            border-color: #3730a3;
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="theme-fixed">@include('partials.theme-toggle')</div>
    <div class="container px-3">
        <div class="card login-card mx-auto">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <i class="bi bi-house-heart-fill fs-1" style="color:#4f46e5"></i>
                    <h4 class="fw-bold mt-2 mb-0">Login Admin</h4>
                    <small class="text-secondary">Rekayasa Web | SI UNPAM</small>
                </div>

                <form method="POST" action="{{ route('login.process') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" value="{{ old('username') }}" autofocus
                                class="form-control @error('username') is-invalid @enderror" placeholder="Masukkan username">
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" id="password"
                                class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password">
                            <button type="button" class="btn btn-outline-secondary" id="togglePw"><i class="bi bi-eye"></i></button>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <button class="btn btn-brand w-100 py-2">Login</button>
                </form>

                <div class="alert alert-info small mt-4 mb-2">
                    <strong>Akun demo:</strong><br>
                    admin: <code>javezoo / admin123</code> &nbsp;|&nbsp; user: <code>udinn / user123</code>
                </div>
                <div class="text-center"><a href="{{ route('home') }}" class="small text-decoration-none">&larr; Kembali ke beranda</a></div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('togglePw').addEventListener('click', function() {
            const i = document.getElementById('password');
            i.type = i.type === 'password' ? 'text' : 'password';
        });
    </script>
    @include('partials.theme-script')
</body>

</html>