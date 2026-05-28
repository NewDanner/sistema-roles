@extends('layouts.app')

@section('title', 'Editar Usuario — Admin')

@section('styles')
<style>
    .form-card { max-width: 560px; margin: 0 auto; }
    .form-row   { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    @media (max-width: 520px) { .form-row { grid-template-columns: 1fr; } }
    .role-grid  { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; }
    .role-option { position: relative; }
    .role-option input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
    .role-label {
        display: flex; align-items: center; gap: .75rem;
        padding: .85rem 1rem; border: 2px solid #e5e7eb;
        border-radius: .5rem; cursor: pointer; transition: all .2s; background: #fff;
    }
    .role-option input:checked + .role-label { border-color: #4f46e5; background: #e0e7ff; }
    .role-label:hover { border-color: #a5b4fc; }
    .role-icon { font-size: 1.4rem; }
    .role-name  { font-weight: 600; font-size: .875rem; color: #111827; }
    .role-desc  { font-size: .75rem; color: #6b7280; }

    .current-user-badge {
        background: #fef3c7; border: 1px solid #fde68a;
        border-radius: .5rem; padding: .6rem .9rem;
        font-size: .82rem; color: #92400e;
        display: flex; align-items: center; gap: .5rem;
        margin-bottom: 1.25rem;
    }
    .password-hint {
        font-size: .75rem; color: #6b7280; margin-top: .2rem;
    }
</style>
@endsection

@section('content')

<div class="form-card">
    <div style="margin-bottom:1.5rem;">
        <a href="{{ route('admin.users') }}" class="btn btn-secondary btn-sm">← Volver a la lista</a>
    </div>

    <div class="card">
        <div class="card-title">✏️ Editar Usuario</div>

        @if($user->id === auth()->id())
        <div class="current-user-badge">
            ⚠️ Estás editando tu propia cuenta. Ten cuidado al cambiar el rol.
        </div>
        @endif

        <form method="POST" action="{{ route('admin.update', $user) }}" id="editForm">
            @csrf
            @method('PUT')

            <div class="form-row">
                {{-- Nombre --}}
                <div class="form-group">
                    <label class="form-label" for="name">Nombre Completo *</label>
                    <input
                        type="text" id="name" name="name"
                        class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                        value="{{ old('name', $user->name) }}"
                    >
                    @error('name')
                        <div class="invalid-feedback">⚠ {{ $message }}</div>
                    @enderror
                </div>

                {{-- Usuario --}}
                <div class="form-group">
                    <label class="form-label" for="username">Nombre de Usuario *</label>
                    <input
                        type="text" id="username" name="username"
                        class="form-control {{ $errors->has('username') ? 'is-invalid' : '' }}"
                        value="{{ old('username', $user->username) }}"
                    >
                    @error('username')
                        <div class="invalid-feedback">⚠ {{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                {{-- Contraseña --}}
                <div class="form-group">
                    <label class="form-label" for="password">Nueva Contraseña</label>
                    <input
                        type="password" id="password" name="password"
                        class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                        placeholder="Dejar vacío para no cambiar"
                    >
                    <div class="password-hint">Vacío = mantener contraseña actual.</div>
                    @error('password')
                        <div class="invalid-feedback">⚠ {{ $message }}</div>
                    @enderror
                </div>

                {{-- Confirmar --}}
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirmar Contraseña</label>
                    <input
                        type="password" id="password_confirmation" name="password_confirmation"
                        class="form-control"
                        placeholder="Confirma la nueva contraseña"
                    >
                </div>
            </div>

            {{-- Rol --}}
            <div class="form-group">
                <label class="form-label">Rol *</label>
                <div class="role-grid">
                    <div class="role-option">
                        <input type="radio" id="role_user" name="role" value="user"
                            {{ old('role', $user->role) === 'user' ? 'checked' : '' }}>
                        <label class="role-label" for="role_user">
                            <div class="role-icon">👤</div>
                            <div>
                                <div class="role-name">Usuario</div>
                                <div class="role-desc">Acceso básico</div>
                            </div>
                        </label>
                    </div>
                    <div class="role-option">
                        <input type="radio" id="role_admin" name="role" value="admin"
                            {{ old('role', $user->role) === 'admin' ? 'checked' : '' }}>
                        <label class="role-label" for="role_admin">
                            <div class="role-icon">🛡</div>
                            <div>
                                <div class="role-name">Administrador</div>
                                <div class="role-desc">Gestión total</div>
                            </div>
                        </label>
                    </div>
                </div>
                @error('role')
                    <div class="invalid-feedback">⚠ {{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex;gap:.75rem;justify-content:flex-end;margin-top:1.5rem;">
                <a href="{{ route('admin.users') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">💾 Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.getElementById('name').addEventListener('input', function () {
        this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
    });
    document.getElementById('username').addEventListener('input', function () {
        this.value = this.value.replace(/[^a-zA-Z]/g, '');
    });
</script>
@endsection
