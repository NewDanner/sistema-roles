@extends('layouts.app')

@section('title', 'Gestión de Usuarios — Admin')

@section('styles')
<style>
    .page-header {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;
    }
    .page-title {
        font-size: 1.5rem; font-weight: 800; color: #111827;
        display: flex; align-items: center; gap: .5rem;
    }
    .page-subtitle { font-size: .875rem; color: #6b7280; margin-top: .15rem; }

    .stats-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 1rem; margin-bottom: 1.75rem;
    }
    .stat-card {
        background: #fff; border-radius: .75rem;
        padding: 1.1rem 1.25rem;
        box-shadow: 0 1px 3px rgba(0,0,0,.08);
        display: flex; align-items: center; gap: .85rem;
    }
    .stat-icon {
        width: 2.75rem; height: 2.75rem; border-radius: .5rem;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem; flex-shrink: 0;
    }
    .stat-icon-blue   { background: #e0e7ff; }
    .stat-icon-green  { background: #d1fae5; }
    .stat-icon-purple { background: #ede9fe; }
    .stat-value { font-size: 1.5rem; font-weight: 800; color: #111827; line-height: 1; }
    .stat-label { font-size: .78rem; color: #6b7280; margin-top: .2rem; }

    .search-bar {
        display: flex; gap: .75rem; margin-bottom: 1.25rem; flex-wrap: wrap;
    }
    .search-input {
        flex: 1; min-width: 220px; padding: .6rem .85rem .6rem 2.5rem;
        border: 1.5px solid #e5e7eb; border-radius: .5rem;
        font-size: .875rem; color: #111827;
        background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.3-4.3'/%3E%3C/svg%3E") .75rem center/1rem no-repeat;
        transition: border-color .2s;
    }
    .search-input:focus { outline: none; border-color: #4f46e5; }

    .actions-cell { display: flex; gap: .4rem; flex-wrap: wrap; }

    .avatar {
        width: 2rem; height: 2rem; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: .8rem; color: #fff;
        flex-shrink: 0;
    }
    .avatar-admin  { background: #4f46e5; }
    .avatar-user   { background: #059669; }

    .user-cell { display: flex; align-items: center; gap: .65rem; }
    .user-name { font-weight: 600; color: #111827; font-size: .875rem; }
    .user-uname { font-size: .78rem; color: #6b7280; }

    .badge {
        font-size: .7rem; font-weight: 700; padding: .2rem .55rem;
        border-radius: 999px; letter-spacing: .03em;
    }
    .badge-admin { background: #e0e7ff; color: #4f46e5; }
    .badge-user  { background: #d1fae5; color: #065f46; }

    .empty-state {
        text-align: center; padding: 3rem 1rem; color: #9ca3af;
    }
    .empty-state .icon { font-size: 3rem; margin-bottom: .75rem; }

    /* Confirmación delete */
    .modal-overlay {
        display: none; position: fixed; inset: 0;
        background: rgba(0,0,0,.5); z-index: 200;
        align-items: center; justify-content: center;
    }
    .modal-overlay.active { display: flex; }
    .modal-box {
        background: #fff; border-radius: 1rem; padding: 2rem;
        width: 90%; max-width: 400px; text-align: center;
        box-shadow: 0 20px 60px rgba(0,0,0,.3);
    }
    .modal-icon { font-size: 3rem; margin-bottom: .75rem; }
    .modal-title { font-size: 1.1rem; font-weight: 700; color: #111827; }
    .modal-desc  { font-size: .875rem; color: #6b7280; margin: .5rem 0 1.5rem; }
    .modal-btns  { display: flex; gap: .75rem; justify-content: center; }
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">👥 Gestión de Usuarios</div>
        <div class="page-subtitle">Administra todos los usuarios del sistema</div>
    </div>
    <a href="{{ route('admin.create') }}" class="btn btn-primary">
        ➕ Nuevo Usuario
    </a>
</div>

{{-- Estadísticas --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon stat-icon-blue">👥</div>
        <div>
            <div class="stat-value">{{ \App\Models\User::count() }}</div>
            <div class="stat-label">Total usuarios</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-purple">🛡</div>
        <div>
            <div class="stat-value">{{ \App\Models\User::where('role','admin')->count() }}</div>
            <div class="stat-label">Administradores</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-green">👤</div>
        <div>
            <div class="stat-value">{{ \App\Models\User::where('role','user')->count() }}</div>
            <div class="stat-label">Usuarios regulares</div>
        </div>
    </div>
</div>

{{-- Búsqueda --}}
<form method="GET" action="{{ route('admin.users') }}" class="search-bar">
    <input
        type="text"
        name="search"
        class="search-input"
        placeholder="Buscar por nombre o usuario..."
        value="{{ $search }}"
    >
    <button type="submit" class="btn btn-primary">🔍 Buscar</button>
    @if($search)
        <a href="{{ route('admin.users') }}" class="btn btn-secondary">✕ Limpiar</a>
    @endif
</form>

{{-- Tabla --}}
<div class="card">
    <div class="table-wrapper">
        @if($users->count())
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Usuario</th>
                    <th>Nombre de usuario</th>
                    <th>Rol</th>
                    <th>Registrado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td style="color:#9ca3af;font-size:.8rem;">{{ $loop->iteration }}</td>
                    <td>
                        <div class="user-cell">
                            <div class="avatar avatar-{{ $user->role }}">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="user-name">{{ $user->name }}</div>
                                <div class="user-uname">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <code style="background:#f3f4f6;padding:.2rem .5rem;border-radius:.3rem;font-size:.82rem;">
                            {{ $user->username }}
                        </code>
                    </td>
                    <td>
                        <span class="badge badge-{{ $user->role }}">
                            {{ $user->isAdmin() ? '🛡 Admin' : '👤 Usuario' }}
                        </span>
                    </td>
                    <td style="color:#6b7280;font-size:.82rem;">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>
                    <td>
                        <div class="actions-cell">
                            <a href="{{ route('admin.edit', $user) }}" class="btn btn-warning btn-sm">
                                ✏️ Editar
                            </a>
                            @if($user->id !== auth()->id())
                            <button
                                type="button"
                                class="btn btn-danger btn-sm"
                                onclick="confirmDelete({{ $user->id }}, '{{ addslashes($user->name) }}')"
                            >
                                🗑 Eliminar
                            </button>
                            @else
                            <span style="font-size:.75rem;color:#9ca3af;padding:.35rem .5rem;">(tú)</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Paginación --}}
        <div style="padding: 1rem;">
            {{ $users->appends(['search' => $search])->links() }}
        </div>

        @else
        <div class="empty-state">
            <div class="icon">🔍</div>
            <div style="font-weight:600;color:#374151;">No se encontraron usuarios</div>
            @if($search)
            <div style="margin-top:.5rem;">No hay resultados para "<strong>{{ $search }}</strong>"</div>
            @endif
        </div>
        @endif
    </div>
</div>

{{-- Modal confirmación eliminar --}}
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-icon">⚠️</div>
        <div class="modal-title">¿Eliminar usuario?</div>
        <div class="modal-desc" id="deleteDesc">Esta acción no se puede deshacer.</div>
        <div class="modal-btns">
            <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancelar</button>
            <form id="deleteForm" method="POST" style="margin:0">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">🗑 Sí, eliminar</button>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function confirmDelete(id, name) {
    document.getElementById('deleteDesc').textContent = `¿Seguro que deseas eliminar a "${name}"? Esta acción no se puede deshacer.`;
    document.getElementById('deleteForm').action = `/admin/users/${id}`;
    document.getElementById('deleteModal').classList.add('active');
}
function closeModal() {
    document.getElementById('deleteModal').classList.remove('active');
}
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>
@endsection
