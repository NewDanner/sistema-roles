<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminController extends Controller
{
    // Listar usuarios (con búsqueda)
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $users = User::when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('username', 'like', "%{$search}%");
            })
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.users', compact('users', 'search'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('admin.create');
    }

    // Guardar nuevo usuario
    public function store(Request $request)
    {
        $request->validate([
            'name'                  => ['required', 'string', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', 'max:100'],
            'username'              => ['required', 'string', 'regex:/^[a-zA-Z]+$/', 'max:50', 'unique:users,username'],
            'password'              => ['required', 'string', 'min:6', 'confirmed'],
            'password_confirmation' => ['required'],
            'role'                  => ['required', 'in:admin,user'],
        ], [
            'name.required'         => 'El nombre es obligatorio.',
            'name.regex'            => 'El nombre solo puede contener letras y espacios.',
            'username.required'     => 'El usuario es obligatorio.',
            'username.regex'        => 'El usuario solo puede contener letras.',
            'username.unique'       => 'Ese nombre de usuario ya está en uso.',
            'password.required'     => 'La contraseña es obligatoria.',
            'password.min'          => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed'    => 'Las contraseñas no coinciden.',
            'role.required'         => 'El rol es obligatorio.',
        ]);

        User::create([
            'name'     => $request->name,
            'username' => strtolower($request->username),
            'email'    => strtolower($request->username) . '@sistema.com',
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->route('admin.users')->with('success', 'Usuario creado exitosamente.');
    }

    // Mostrar formulario de edición
    public function edit(User $user)
    {
        return view('admin.edit', compact('user'));
    }

    // Actualizar usuario
    public function update(Request $request, User $user)
    {
        $rules = [
            'name'     => ['required', 'string', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', 'max:100'],
            'username' => ['required', 'string', 'regex:/^[a-zA-Z]+$/', 'max:50', 'unique:users,username,' . $user->id],
            'role'     => ['required', 'in:admin,user'],
        ];

        $messages = [
            'name.required'     => 'El nombre es obligatorio.',
            'name.regex'        => 'El nombre solo puede contener letras y espacios.',
            'username.required' => 'El usuario es obligatorio.',
            'username.regex'    => 'El usuario solo puede contener letras.',
            'username.unique'   => 'Ese nombre de usuario ya está en uso.',
            'role.required'     => 'El rol es obligatorio.',
        ];

        if ($request->filled('password')) {
            $rules['password']              = ['string', 'min:6', 'confirmed'];
            $rules['password_confirmation'] = ['required'];
            $messages['password.min']       = 'La contraseña debe tener al menos 6 caracteres.';
            $messages['password.confirmed'] = 'Las contraseñas no coinciden.';
        }

        $request->validate($rules, $messages);

        $data = [
            'name'     => $request->name,
            'username' => strtolower($request->username),
            'role'     => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users')->with('success', 'Usuario actualizado correctamente.');
    }

    // Eliminar usuario
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users')->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'Usuario eliminado correctamente.');
    }
}