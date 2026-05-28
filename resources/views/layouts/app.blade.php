<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistema de Roles')</title>
    <style>
        /* ── Reset & Base ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary:    #4f46e5;
            --primary-dk: #3730a3;
            --primary-lt: #e0e7ff;
            --danger:     #dc2626;
            --danger-lt:  #fee2e2;
            --success:    #16a34a;
            --success-lt: #dcfce7;
            --warning:    #d97706;
            --warning-lt: #fef3c7;
            --gray-50:    #f9fafb;
            --gray-100:   #f3f4f6;
            --gray-200:   #e5e7eb;
            --gray-300:   #d1d5db;
            --gray-400:   #9ca3af;
            --gray-500:   #6b7280;
            --gray-700:   #374151;
            --gray-900:   #111827;
            --white:      #ffffff;
            --shadow:     0 1px 3px rgba(0,0,0,.10), 0 1px 2px rgba(0,0,0,.06);
            --shadow-md:  0 4px 6px rgba(0,0,0,.07), 0 2px 4px rgba(0,0,0,.06);
            --shadow-lg:  0 10px 15px rgba(0,0,0,.10), 0 4px 6px rgba(0,0,0,.05);
            --radius:     .5rem;
            --radius-lg:  .75rem;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--gray-50);
            color: var(--gray-900);
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .navbar {
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            box-shadow: var(--shadow);
            position: sticky; top: 0; z-index: 100;
        }
        .navbar-inner {
            max-width: 1200px; margin: 0 auto;
            padding: .75rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
        }
        .navbar-brand {
            display: flex; align-items: center; gap: .6rem;
            font-weight: 700; font-size: 1.1rem; color: var(--primary);
            text-decoration: none;
        }
        .navbar-brand .icon {
            width: 2rem; height: 2rem; background: var(--primary);
            border-radius: .4rem; display: flex; align-items: center;
            justify-content: center; color: #fff; font-size: 1rem;
        }
        .navbar-right {
            display: flex; align-items: center; gap: 1rem;
        }
        .badge-role {
            font-size: .72rem; font-weight: 600; padding: .25rem .65rem;
            border-radius: 999px; letter-spacing: .03em;
        }
        .badge-admin { background: var(--primary-lt); color: var(--primary); }
        .badge-user  { background: #d1fae5; color: #065f46; }

        .user-info { font-size: .9rem; color: var(--gray-700); font-weight: 500; }

        .btn-logout {
            background: var(--danger); color: #fff;
            border: none; padding: .45rem 1rem;
            border-radius: var(--radius); font-size: .85rem;
            font-weight: 600; cursor: pointer;
            transition: background .2s, transform .1s;
            display: flex; align-items: center; gap: .35rem;
        }
        .btn-logout:hover { background: #b91c1c; }
        .btn-logout:active { transform: scale(.97); }

        /* ── Main wrapper ── */
        .main-wrapper {
            max-width: 1200px; margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        /* ── Alerts ── */
        .alert {
            padding: .85rem 1.1rem; border-radius: var(--radius);
            margin-bottom: 1.5rem; font-size: .9rem; font-weight: 500;
            display: flex; align-items: center; gap: .6rem;
        }
        .alert-success { background: var(--success-lt); color: var(--success); border: 1px solid #bbf7d0; }
        .alert-error   { background: var(--danger-lt);  color: var(--danger);  border: 1px solid #fecaca; }

        /* ── Cards ── */
        .card {
            background: var(--white); border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md); padding: 1.75rem;
        }
        .card-title {
            font-size: 1.3rem; font-weight: 700; color: var(--gray-900);
            margin-bottom: 1.25rem; display: flex; align-items: center; gap: .5rem;
        }

        /* ── Buttons ── */
        .btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .5rem 1.1rem; border-radius: var(--radius);
            font-size: .875rem; font-weight: 600; cursor: pointer;
            border: none; transition: all .2s; text-decoration: none;
        }
        .btn:active { transform: scale(.97); }
        .btn-primary   { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dk); }
        .btn-success   { background: var(--success); color: #fff; }
        .btn-success:hover { background: #15803d; }
        .btn-warning   { background: var(--warning); color: #fff; }
        .btn-warning:hover { background: #b45309; }
        .btn-danger    { background: var(--danger); color: #fff; }
        .btn-danger:hover  { background: #b91c1c; }
        .btn-secondary { background: var(--gray-200); color: var(--gray-700); }
        .btn-secondary:hover { background: var(--gray-300); }
        .btn-sm { padding: .35rem .75rem; font-size: .8rem; }

        /* ── Forms ── */
        .form-group { margin-bottom: 1.1rem; }
        .form-label {
            display: block; font-size: .875rem; font-weight: 600;
            color: var(--gray-700); margin-bottom: .35rem;
        }
        .form-control {
            width: 100%; padding: .6rem .85rem;
            border: 1.5px solid var(--gray-300); border-radius: var(--radius);
            font-size: .9rem; color: var(--gray-900);
            transition: border-color .2s, box-shadow .2s;
            background: var(--white);
        }
        .form-control:focus {
            outline: none; border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,.15);
        }
        .form-control.is-invalid { border-color: var(--danger); }
        .invalid-feedback {
            font-size: .8rem; color: var(--danger); margin-top: .3rem;
            display: flex; align-items: center; gap: .3rem;
        }

        /* ── Table ── */
        .table-wrapper { overflow-x: auto; border-radius: var(--radius); }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            background: var(--gray-50); padding: .75rem 1rem;
            text-align: left; font-size: .8rem; font-weight: 700;
            color: var(--gray-500); text-transform: uppercase;
            letter-spacing: .05em; border-bottom: 1px solid var(--gray-200);
        }
        tbody tr { border-bottom: 1px solid var(--gray-100); transition: background .15s; }
        tbody tr:hover { background: var(--gray-50); }
        tbody td { padding: .8rem 1rem; font-size: .9rem; }
        tbody tr:last-child { border-bottom: none; }

        /* ── Pagination ── */
        .pagination { display: flex; gap: .35rem; margin-top: 1.25rem; justify-content: center; flex-wrap: wrap; }
        .pagination a, .pagination span {
            padding: .4rem .8rem; border-radius: var(--radius);
            font-size: .85rem; text-decoration: none; font-weight: 500;
            border: 1px solid var(--gray-200); color: var(--gray-700);
            transition: all .15s;
        }
        .pagination a:hover { background: var(--primary-lt); border-color: var(--primary); color: var(--primary); }
        .pagination .active span {
            background: var(--primary); color: #fff; border-color: var(--primary);
        }

        /* ── Misc ── */
        .text-right { text-align: right; }
        .mt-1 { margin-top: .5rem; }
        .mt-2 { margin-top: 1rem; }
        .mt-3 { margin-top: 1.5rem; }
        .flex { display: flex; }
        .gap-2 { gap: .5rem; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
    </style>
    @yield('styles')
</head>
<body>

{{-- Navbar --}}
@auth
<nav class="navbar">
    <div class="navbar-inner">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.users') : route('user.profile') }}" class="navbar-brand">
            <div class="icon">🛡</div>
            Sistema de Roles
        </a>
        <div class="navbar-right">
            <span class="user-info">{{ auth()->user()->name }}</span>
            <span class="badge-role {{ auth()->user()->isAdmin() ? 'badge-admin' : 'badge-user' }}">
                {{ auth()->user()->isAdmin() ? 'Administrador' : 'Usuario' }}
            </span>
            <form method="POST" action="{{ route('logout') }}" style="margin:0">
                @csrf
                <button type="submit" class="btn-logout">
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </div>
</nav>
@endauth

<div class="{{ auth()->check() ? 'main-wrapper' : '' }}">
    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">❌ {{ session('error') }}</div>
    @endif

    @yield('content')
</div>

@yield('scripts')
</body>
</html>