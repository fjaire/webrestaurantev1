<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | Web Restaurante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root{--brand:#e56b35;--brand-dark:#bd4b20;--ink:#202b3c;--muted:#748094}
        body{min-height:100vh;background:#f3f5f9;color:var(--ink);font-family:system-ui,-apple-system,"Segoe UI",sans-serif}
        .login-shell{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:32px 14px}
        .login-card{width:min(100%,1000px);overflow:hidden;border:0;border-radius:24px;background:#fff;box-shadow:0 22px 65px rgba(28,39,60,.12)}
        .brand-panel{min-height:100%;padding:54px 42px;color:#fff;background:linear-gradient(145deg,rgba(28,38,54,.91),rgba(28,38,54,.76)),radial-gradient(circle at 20% 15%,#f49a58,transparent 48%),linear-gradient(135deg,#26364b,#111c2b);display:flex;flex-direction:column;justify-content:space-between}
        .brand-mark{width:58px;height:58px;display:grid;place-items:center;border-radius:18px;background:var(--brand);font-size:27px;box-shadow:0 10px 25px rgba(229,107,53,.3)}
        .brand-panel h1{max-width:350px;font-size:clamp(2rem,4vw,2.8rem);font-weight:750;line-height:1.12;letter-spacing:-.04em}
        .brand-panel p{color:rgba(255,255,255,.75);line-height:1.7}
        .feature-line{display:flex;align-items:center;gap:12px;margin-top:18px;color:rgba(255,255,255,.9);font-size:.95rem}
        .feature-line i{color:#ffb17e;font-size:1.1rem}
        .form-panel{padding:55px clamp(24px,5vw,68px)}
        .eyebrow{color:var(--brand-dark);font-size:.76rem;font-weight:750;letter-spacing:.13em;text-transform:uppercase}
        .form-title{margin:8px 0;font-size:2rem;font-weight:750;letter-spacing:-.04em}
        .form-subtitle,.login-note{color:var(--muted)}
        .form-label{margin-bottom:8px;font-size:.9rem;font-weight:650}
        .input-group-text,.form-control{min-height:50px;border-color:#e1e6ee;background:#fbfcfe}
        .input-group-text{color:#8792a3;border-right:0}
        .input-group .form-control{border-left:0}
        .input-group:focus-within .input-group-text,.input-group:focus-within .form-control{border-color:#efad8b;background:#fff}
        .input-group .form-control:focus{box-shadow:none}
        .form-check-input:checked{background-color:var(--brand);border-color:var(--brand)}
        .btn-login{min-height:50px;border:0;border-radius:10px;color:#fff;background:var(--brand);font-weight:700;transition:.2s ease}
        .btn-login:hover,.btn-login:focus{color:#fff;background:var(--brand-dark);transform:translateY(-1px);box-shadow:0 9px 20px rgba(229,107,53,.2)}
        .login-note{font-size:.92rem}
        .login-note a{color:var(--brand-dark);font-weight:700;text-decoration:none}
        .login-note a:hover{text-decoration:underline}
        @media(max-width:767.98px){.brand-panel{min-height:250px;padding:30px}.brand-panel h1{font-size:2rem}.brand-features{display:none}.form-panel{padding:36px 25px}}
    </style>
</head>
<body>
<main class="login-shell">
    <div class="login-card">
        <div class="row g-0">
            <aside class="col-md-5">
                <section class="brand-panel">
                    <div>
                        <div class="brand-mark mb-4"><i class="bi bi-cup-hot-fill"></i></div>
                        <div class="small text-uppercase fw-bold mb-3" style="letter-spacing:.15em;color:#ffb17e">Web Restaurante</div>
                        <h1>Qué bueno tenerte de vuelta.</h1>
                        <p class="mt-3 mb-0">Accede a tu cuenta para continuar disfrutando de nuestra plataforma.</p>
                    </div>
                    <div class="brand-features">
                        <div class="feature-line"><i class="bi bi-shield-check"></i> Acceso protegido</div>
                        <div class="feature-line"><i class="bi bi-person-check"></i> Tu cuenta personal</div>
                        <div class="feature-line"><i class="bi bi-stars"></i> Una experiencia sencilla</div>
                    </div>
                    <div class="small mt-4" style="color:rgba(255,255,255,.55)">© {{ date('Y') }} Web Restaurante. Todos los derechos reservados.</div>
                </section>
            </aside>
            <section class="col-md-7">
                <div class="form-panel">
                    <div class="mb-4">
                        <div class="eyebrow">Bienvenido nuevamente</div>
                        <h2 class="form-title">Iniciar sesión</h2>
                        <p class="form-subtitle mb-0">Ingresa tus credenciales para acceder.</p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                            Revisa el correo electrónico y la contraseña e inténtalo nuevamente.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input id="email" name="email" type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="nombre@correo.com" value="{{ old('email') }}"
                                    maxlength="255" autocomplete="username" required autofocus>
                            </div>
                            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input id="password" name="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Escribe tu contraseña" autocomplete="current-password" required>
                                <button class="btn btn-outline-secondary" type="button"
                                    data-toggle-password="password" aria-label="Mostrar contraseña">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                            <label class="form-check-label small" for="remember">Recordarme</label>
                        </div>

                        <button type="submit" class="btn btn-login w-100">
                            Ingresar <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </form>

                    <p class="login-note text-center mt-4 mb-0">
                        ¿Todavía no tienes una cuenta? <a href="{{ route('registro') }}">Regístrate aquí</a>
                    </p>
                </div>
            </section>
        </div>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.togglePassword);
        const icon = button.querySelector('i');
        const visible = input.type === 'text';
        input.type = visible ? 'password' : 'text';
        icon.classList.toggle('bi-eye', visible);
        icon.classList.toggle('bi-eye-slash', !visible);
        button.setAttribute('aria-label', visible ? 'Mostrar contraseña' : 'Ocultar contraseña');
    });
});
</script>
</body>
</html>
