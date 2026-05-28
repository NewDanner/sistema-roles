<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — Sistema de Roles</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary:    #4f46e5;
            --primary-dk: #3730a3;
            --primary-lt: #e0e7ff;
            --danger:     #dc2626;
            --danger-lt:  #fee2e2;
            --success:    #16a34a;
            --success-lt: #dcfce7;
            --gray-100:   #f3f4f6;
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
            padding: 1rem;
        }

        .login-wrapper {
            width: 100%; max-width: 430px;
        }

        /* Tarjeta de presentación del estudiante */
        .student-card {
            background: rgba(255,255,255,.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,.3);
            border-radius: .75rem;
            padding: 1rem 1.5rem;
            text-align: center;
            margin-bottom: 1rem;
            color: #fff;
        }
        .student-card .label {
            font-size: .72rem; font-weight: 600; text-transform: uppercase;
            letter-spacing: .08em; opacity: .8; margin-bottom: .25rem;
        }
        .student-card .name {
            font-size: 1.05rem; font-weight: 700;
        }
        .student-card .subtitle {
            font-size: .78rem; opacity: .75; margin-top: .15rem;
        }

        /* Formulario */
        .login-card {
            background: var(--white);
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, var(--primary) 0%, #6d28d9 100%);
            padding: 2rem 2rem 1.5rem;
            text-align: center; color: #fff;
        }
        .login-header .icon-wrap {
            width: 3.5rem; height: 3.5rem;
            background: rgba(255,255,255,.2);
            border-radius: 50%; display: flex;
            align-items: center; justify-content: center;
            font-size: 1.6rem; margin: 0 auto .75rem;
        }
        .login-header h1 { font-size: 1.4rem; font-weight: 700; }
        .login-header p  { font-size: .85rem; opacity: .85; margin-top: .25rem; }

        .login-body { padding: 2rem; }

        .form-group { margin-bottom: 1.2rem; }
        .form-label {
            display: block; font-size: .85rem; font-weight: 600;
            color: var(--gray-700); margin-bottom: .4rem;
        }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: .85rem; top: 50%;
            transform: translateY(-50%); font-size: 1rem;
            pointer-events: none;
        }
        .form-control {
            width: 100%; padding: .65rem .85rem .65rem 2.5rem;
            border: 1.5px solid var(--gray-300); border-radius: .5rem;
            font-size: .9rem; color: var(--gray-900);
            transition: border-color .2s, box-shadow .2s;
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

        .btn-login {
            width: 100%; padding: .75rem;
            background: linear-gradient(135deg, var(--primary) 0%, #6d28d9 100%);
            color: #fff; border: none; border-radius: .5rem;
            font-size: 1rem; font-weight: 700; cursor: pointer;
            transition: opacity .2s, transform .1s;
            margin-top: .5rem;
        }
        .btn-login:hover  { opacity: .9; }
        .btn-login:active { transform: scale(.98); }

        .divider {
            text-align: center; margin: 1.25rem 0;
            position: relative; color: var(--gray-500); font-size: .85rem;
        }
        .divider::before {
            content: ''; position: absolute; top: 50%; left: 0; right: 0;
            height: 1px; background: var(--gray-200);
        }
        .divider span {
            background: var(--white); padding: 0 .75rem; position: relative;
        }

        .link-register {
            display: block; text-align: center; font-size: .875rem;
            color: var(--primary); font-weight: 600; text-decoration: none;
            padding: .6rem; border: 1.5px solid var(--primary-lt);
            border-radius: .5rem; transition: all .2s;
        }
        .link-register:hover {
            background: var(--primary-lt);
        }

        .flash-error {
            background: var(--danger-lt); color: var(--danger);
            border: 1px solid #fecaca; border-radius: .5rem;
            padding: .7rem 1rem; font-size: .85rem;
            margin-bottom: 1.2rem; display: flex; align-items: center; gap: .5rem;
        }
        .flash-success {
            background: var(--success-lt); color: var(--success);
            border: 1px solid #bbf7d0; border-radius: .5rem;
            padding: .7rem 1rem; font-size: .85rem;
            margin-bottom: 1.2rem; display: flex; align-items: center; gap: .5rem;
        }
    </style>
</head>
<body>

<div class="login-wrapper">

    {{-- Tarjeta del estudiante --}}
    <div class="student-card">
        <div class="label">Desarrollado por</div>
        <div class="name">Danner Suxo Quispe</div>
        <div class="subtitle">2026</div>
    </div>

    {{-- Formulario de Login --}}
    <div class="login-card">
        <div class="login-header">
            <div class="icon-wrap">🔐</div>
            <h1>Iniciar Sesión</h1>
            <p>Sistema de Gestión de Usuarios</p>
        </div>
        <div class="login-body">

            @if(session('success'))
                <div class="flash-success">✅ {{ session('success') }}</div>
            @endif

            @if($errors->has('username'))
                <div class="flash-error">❌ {{ $errors->first('username') }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="username">Usuario</label>
                    <div class="input-wrap">
                        <span class="input-icon">👤</span>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="form-control {{ $errors->has('username') ? 'is-invalid' : '' }}"
                            placeholder="Ingrese su usuario"
                            value="{{ old('username') }}"
                            autocomplete="username"
                        >
                    </div>
                    @error('username')
                        <div class="invalid-feedback">⚠ {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Contraseña</label>
                    <div class="input-wrap">
                        <span class="input-icon">🔑</span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="Ingrese su contraseña"
                            autocomplete="current-password"
                        >
                    </div>
                    @error('password')
                        <div class="invalid-feedback">⚠ {{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-login">
                    Ingresar al Sistema
                </button>
            </form>

            <div class="divider"><span>¿No tienes cuenta?</span></div>

            <a href="{{ route('register') }}" class="link-register">
                Crear nueva cuenta
            </a>

        </div>
    </div>
</div>

</body>
</html>