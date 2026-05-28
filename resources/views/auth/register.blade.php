<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse — Sistema de Roles</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary:    #4f46e5;
            --primary-dk: #3730a3;
            --primary-lt: #e0e7ff;
            --danger:     #dc2626;
            --gray-200:   #e5e7eb;
            --gray-300:   #d1d5db;
            --gray-500:   #6b7280;
            --gray-700:   #374151;
            --gray-900:   #111827;
            --white:      #ffffff;
        }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 1.5rem;
        }
        .register-wrapper { width: 100%; max-width: 460px; }

        .register-card {
            background: var(--white); border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0,0,0,.25); overflow: hidden;
        }
        .register-header {
            background: linear-gradient(135deg, #059669 0%, #0d9488 100%);
            padding: 1.75rem 2rem; text-align: center; color: #fff;
        }
        .register-header .icon-wrap {
            width: 3rem; height: 3rem; background: rgba(255,255,255,.2);
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; font-size: 1.4rem; margin: 0 auto .6rem;
        }
        .register-header h1 { font-size: 1.3rem; font-weight: 700; }
        .register-header p  { font-size: .82rem; opacity: .85; margin-top: .2rem; }

        .register-body { padding: 2rem; }

        .form-group { margin-bottom: 1.1rem; }
        .form-label {
            display: block; font-size: .85rem; font-weight: 600;
            color: var(--gray-700); margin-bottom: .35rem;
        }
        .form-hint {
            font-size: .75rem; color: var(--gray-500); margin-top: .2rem;
        }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: .85rem; top: 50%;
            transform: translateY(-50%); font-size: .95rem;
            pointer-events: none;
        }
        .form-control {
            width: 100%; padding: .65rem .85rem .65rem 2.5rem;
            border: 1.5px solid var(--gray-300); border-radius: .5rem;
            font-size: .9rem; transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus {
            outline: none; border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,.15);
        }
        .form-control.is-invalid { border-color: var(--danger); }
        .invalid-feedback {
            font-size: .78rem; color: var(--danger);
            margin-top: .3rem; display: flex; align-items: center; gap: .3rem;
        }

        .btn-register {
            width: 100%; padding: .75rem;
            background: linear-gradient(135deg, #059669 0%, #0d9488 100%);
            color: #fff; border: none; border-radius: .5rem;
            font-size: 1rem; font-weight: 700; cursor: pointer;
            transition: opacity .2s, transform .1s; margin-top: .5rem;
        }
        .btn-register:hover  { opacity: .9; }
        .btn-register:active { transform: scale(.98); }

        .divider {
            text-align: center; margin: 1.1rem 0;
            position: relative; color: var(--gray-500); font-size: .85rem;
        }
        .divider::before {
            content: ''; position: absolute; top: 50%; left: 0; right: 0;
            height: 1px; background: var(--gray-200);
        }
        .divider span { background: var(--white); padding: 0 .75rem; position: relative; }

        .link-login {
            display: block; text-align: center; font-size: .875rem;
            color: var(--primary); font-weight: 600; text-decoration: none;
            padding: .6rem; border: 1.5px solid var(--primary-lt);
            border-radius: .5rem; transition: all .2s;
        }
        .link-login:hover { background: var(--primary-lt); }

        /* Indicador de fuerza de contraseña */
        .password-strength { margin-top: .4rem; }
        .strength-bar {
            height: 4px; border-radius: 2px; background: var(--gray-200);
            overflow: hidden; margin-bottom: .3rem;
        }
        .strength-fill {
            height: 100%; width: 0%; transition: width .3s, background .3s;
            border-radius: 2px;
        }
        .strength-label { font-size: .75rem; color: var(--gray-500); }
    </style>
</head>
<body>

<div class="register-wrapper">
    <div class="register-card">
        <div class="register-header">
            <div class="icon-wrap">✨</div>
            <h1>Crear Cuenta</h1>
            <p>Completa los datos para registrarte</p>
        </div>
        <div class="register-body">

            <form method="POST" action="{{ route('register.post') }}" id="registerForm">
                @csrf

                {{-- Nombre --}}
                <div class="form-group">
                    <label class="form-label" for="name">Nombre Completo</label>
                    <div class="input-wrap">
                        <span class="input-icon">👤</span>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                            placeholder="Ej: María García López"
                            value="{{ old('name') }}"
                            autocomplete="name"
                        >
                    </div>
                    <div class="form-hint">Solo se permiten letras y espacios.</div>
                    @error('name')
                        <div class="invalid-feedback">⚠ {{ $message }}</div>
                    @enderror
                </div>

                {{-- Usuario --}}
                <div class="form-group">
                    <label class="form-label" for="username">Nombre de Usuario</label>
                    <div class="input-wrap">
                        <span class="input-icon">🏷</span>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="form-control {{ $errors->has('username') ? 'is-invalid' : '' }}"
                            placeholder="Ej: mariagarcia"
                            value="{{ old('username') }}"
                            autocomplete="username"
                        >
                    </div>
                    <div class="form-hint">Solo letras, sin números ni símbolos.</div>
                    @error('username')
                        <div class="invalid-feedback">⚠ {{ $message }}</div>
                    @enderror
                </div>

                {{-- Contraseña --}}
                <div class="form-group">
                    <label class="form-label" for="password">Contraseña</label>
                    <div class="input-wrap">
                        <span class="input-icon">🔒</span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="Mínimo 6 caracteres"
                            autocomplete="new-password"
                        >
                    </div>
                    <div class="password-strength">
                        <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                        <div class="strength-label" id="strengthLabel"></div>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">⚠ {{ $message }}</div>
                    @enderror
                </div>

                {{-- Confirmar Contraseña --}}
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirmar Contraseña</label>
                    <div class="input-wrap">
                        <span class="input-icon">🔒</span>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control {{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}"
                            placeholder="Repite tu contraseña"
                            autocomplete="new-password"
                        >
                    </div>
                    @error('password_confirmation')
                        <div class="invalid-feedback">⚠ {{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-register">
                    Crear Cuenta
                </button>
            </form>

            <div class="divider"><span>¿Ya tienes cuenta?</span></div>
            <a href="{{ route('login') }}" class="link-login">← Volver al inicio de sesión</a>

        </div>
    </div>
</div>

<script>
    // Validación en tiempo real: solo letras en nombre
    document.getElementById('name').addEventListener('input', function () {
        this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
    });

    // Validación en tiempo real: solo letras en usuario
    document.getElementById('username').addEventListener('input', function () {
        this.value = this.value.replace(/[^a-zA-Z]/g, '');
    });

    // Indicador fuerza contraseña
    document.getElementById('password').addEventListener('input', function () {
        const val = this.value;
        const fill  = document.getElementById('strengthFill');
        const label = document.getElementById('strengthLabel');
        let score = 0;
        if (val.length >= 6)  score++;
        if (val.length >= 10) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^a-zA-Z0-9]/.test(val)) score++;

        const levels = [
            { pct: '0%',   color: '#e5e7eb', text: '' },
            { pct: '25%',  color: '#dc2626', text: '🔴 Muy débil' },
            { pct: '50%',  color: '#d97706', text: '🟡 Débil' },
            { pct: '70%',  color: '#2563eb', text: '🔵 Media' },
            { pct: '90%',  color: '#059669', text: '🟢 Fuerte' },
            { pct: '100%', color: '#065f46', text: '💚 Muy fuerte' },
        ];
        const lv = val.length === 0 ? levels[0] : levels[Math.max(1, score)];
        fill.style.width      = lv.pct;
        fill.style.background = lv.color;
        label.textContent     = lv.text;
    });
</script>
</body>
</html>
