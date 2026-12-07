<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión · SIWAR</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background: #F1F3F6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            border-top: 8px solid transparent;
            border-image: linear-gradient(90deg, #00A3D9 0 25%, #E4007C 25% 50%, #FFD400 50% 75%, #151B2B 75% 100%) 1;
        }
        .login-card { width: 100%; max-width: 410px; border: none; border-radius: 8px; }
        .marca { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: 2.2rem; color: #151B2B; line-height: 1; }
    </style>
</head>
<body>
    <div class="card login-card shadow-sm p-4">
        <div class="text-center mb-4">
            <div class="marca">SIWAR</div>
            <small class="text-muted">Copias e impresiones · Control interno</small>
        </div>

        @if(session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Correo electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" required autofocus>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label small" for="remember">Mantener sesión iniciada</label>
            </div>

            <button type="submit" class="btn btn-dark w-100 fw-semibold py-2">Ingresar al sistema</button>
        </form>
    </div>
</body>
</html>