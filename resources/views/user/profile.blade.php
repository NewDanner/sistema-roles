@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('styles')
<style>
    .profile-wrapper { max-width: 640px; margin: 0 auto; }

    .profile-hero {
        background: linear-gradient(135deg, #059669 0%, #0d9488 100%);
        border-radius: 1rem; padding: 2.5rem 2rem;
        text-align: center; color: #fff; margin-bottom: 1.5rem;
        position: relative; overflow: hidden;
        box-shadow: 0 10px 30px rgba(5,150,105,.35);
    }
    .profile-hero::before {
        content: '';
        position: absolute; top: -50%; right: -30%;
        width: 300px; height: 300px;
        background: rgba(255,255,255,.07);
        border-radius: 50%;
    }
    .avatar-big {
        width: 5rem; height: 5rem; border-radius: 50%;
        background: rgba(255,255,255,.25);
        display: flex; align-items: center; justify-content: center;
        font-size: 2.2rem; font-weight: 800; color: #fff;
        margin: 0 auto 1rem;
        border: 3px solid rgba(255,255,255,.5);
    }
    .profile-hero h2 { font-size: 1.5rem; font-weight: 800; margin-bottom: .25rem; }
    .profile-hero .username { font-size: .95rem; opacity: .85; margin-bottom: .75rem; }
    .profile-hero .badge-hero {
        display: inline-flex; align-items: center; gap: .35rem;
        background: rgba(255,255,255,.2); padding: .35rem .9rem;
        border-radius: 999px; font-size: .82rem; font-weight: 700;
        border: 1px solid rgba(255,255,255,.3);
    }

    .info-grid {
        display: grid; grid-template-columns: 1fr 1fr;
        gap: 1rem; margin-bottom: 1.5rem;
    }
    @media (max-width: 480px) { .info-grid { grid-template-columns: 1fr; } }

    .info-card {
        background: #fff; border-radius: .75rem;
        padding: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,.08);
        display: flex; align-items: center; gap: .85rem;
    }
    .info-icon {
        width: 2.75rem; height: 2.75rem; border-radius: .5rem;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem; flex-shrink: 0;
    }
    .icon-green  { background: #d1fae5; }
    .icon-blue   { background: #e0e7ff; }
    .icon-purple { background: #ede9fe; }
    .icon-orange { background: #ffedd5; }
    .info-value { font-size: 1rem; font-weight: 700; color: #111827; }
    .info-label { font-size: .75rem; color: #6b7280; margin-top: .1rem; }

    .tips-card {
        background: #fffbeb; border: 1px solid #fde68a;
        border-radius: .75rem; padding: 1.25rem;
    }
    .tips-title {
        font-size: .9rem; font-weight: 700; color: #92400e;
        display: flex; align-items: center; gap: .4rem; margin-bottom: .75rem;
    }
    .tip-item {
        display: flex; align-items: flex-start; gap: .5rem;
        font-size: .82rem; color: #78350f; margin-bottom: .5rem;
    }
    .tip-item:last-child { margin-bottom: 0; }
</style>
@endsection

@section('content')

<div class="profile-wrapper">

    {{-- Hero de perfil --}}
    <div class="profile-hero">
        <div class="avatar-big">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <h2>{{ $user->name }}</h2>
        <div class="username">@ {{ $user->username }} </div>
        <div class="badge-hero">
            👤 Usuario Regular
        </div>
    </div>

    {{-- Información del perfil --}}
    <div class="info-grid">
        <div class="info-card">
            <div class="info-icon icon-green">👤</div>
            <div>
                <div class="info-value">{{ $user->name }}</div>
                <div class="info-label">Nombre completo</div>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon icon-blue">🏷</div>
            <div>
                <div class="info-value">{{ $user->username }}</div>
                <div class="info-label">Nombre de usuario</div>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon icon-purple">📧</div>
            <div>
                <div class="info-value" style="font-size:.85rem;">{{ $user->email }}</div>
                <div class="info-label">Correo electrónico</div>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon icon-orange">📅</div>
            <div>
                <div class="info-value">{{ $user->created_at->format('d/m/Y') }}</div>
                <div class="info-label">Miembro desde</div>
            </div>
        </div>
    </div>

    {{-- Información del rol --}}
    <div class="card" style="margin-bottom:1.5rem;">
        <div class="card-title">Acceso y Permisos</div>

        <div style="display:flex;align-items:center;gap:1rem;padding:.75rem;background:#f0fdf4;border-radius:.5rem;border:1px solid #bbf7d0;">
            <div style="font-size:2rem;"></div>
            <div>
                <div style="font-weight:700;color:#166534;font-size:.95rem;">Acceso de Usuario Regular</div>
                <div style="font-size:.82rem;color:#15803d;margin-top:.2rem;">
                    Puedes visualizar tu perfil y la información de tu cuenta.
                </div>
            </div>
        </div>

        <div style="margin-top:1rem;padding:.75rem;background:#fef2f2;border-radius:.5rem;border:1px solid #fecaca;">
            <div style="font-size:.82rem;color:#991b1b;">
                <strong>Acceso restringido:</strong> No tienes permisos para gestionar otros usuarios.
                Si necesitas permisos adicionales, contacta al administrador.
            </div>
        </div>
    </div>

    {{-- Consejos --}}
    <div class="tips-card">
        <div class="tips-title">Información del sistema</div>
        <div class="tip-item">
            <span></span>
            <span>Mantén tu contraseña segura y no la compartas con nadie.</span>
        </div>
        <div class="tip-item">
            <span></span>
            <span>Cierra sesión cuando termines de usar el sistema desde dispositivos compartidos.</span>
        </div>
        <div class="tip-item">
            <span></span>
            <span>Contacta al administrador si necesitas actualizar tus datos o cambiar tu contraseña.</span>
        </div>
    </div>

</div>

@endsection
