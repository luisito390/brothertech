<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Illuminate\Routing\Controller;

class UsuarioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDACIÓN
    |--------------------------------------------------------------------------
    */

    private function rules(?int $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('usuarios', 'email')->ignore($id), // ✅ tabla correcta
            ],
            'password' => [
                $id ? 'nullable' : 'required',
                'string',
                'min:6',
                'confirmed'
            ],
            'is_propietario' => ['boolean'],
            'is_clientes' => ['boolean'],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'email' => 'El campo :attribute debe ser un correo electrónico válido.',
            'max' => 'El campo :attribute no puede superar los :max caracteres.',
            'unique' => 'El :attribute ya está registrado.',
            'min' => 'El campo :attribute debe tener al menos :min caracteres.',
            'confirmed' => 'La confirmación de :attribute no coincide.',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | LISTAR
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $user = Auth::user();

        if (!$user || !$user->is_propietario) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        try {
            $usuarios = User::orderBy('id', 'desc')
                ->paginate(15)
                ->through(function ($u) {
                    $u->role_name = $this->getRoleName($u);
                    return $u;
                });

            return Inertia::render('Usuarios/Index', [
                'usuarios' => $usuarios,
            ]);
        } catch (\Throwable $e) {
            Log::error('Error al obtener usuarios', ['exception' => $e]);

            return back()->withErrors([
                'general' => 'Ocurrió un error al cargar la lista de usuarios.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | CREAR
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $user = Auth::user();

        if (!$user || !$user->is_propietario) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        return Inertia::render('Usuarios/Create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->is_propietario) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        $validated = $request->validate($this->rules(), $this->messages());

        try {
            $usuario = new User();
            $usuario->nombre = $validated['nombre'];
            $usuario->email = $validated['email'];
            $usuario->contrasena = $validated['password']; // mutator encripta
            $usuario->fecha_registro = now();

            // Solo 1 rol posible
            $isAdmin = $request->boolean('is_propietario');
            $usuario->is_propietario = $isAdmin;
            $usuario->is_clientes = !$isAdmin;

            $usuario->save();

            return redirect()
                ->route('usuarios.index')
                ->with('success', 'Usuario creado correctamente.');
        } catch (\Throwable $e) {
            Log::error('Error al crear usuario', ['exception' => $e]);

            return back()
                ->withInput()
                ->withErrors([
                    'general' => 'Ocurrió un error al crear el usuario.'
                ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | EDITAR
    |--------------------------------------------------------------------------
    */

    public function edit(User $usuario)
    {
        $user = Auth::user();

        if (!$user || !$user->is_propietario) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        return Inertia::render('Usuarios/Edit', [
            'usuario' => $usuario,
        ]);
    }

    public function update(Request $request, User $usuario)
    {
        $user = Auth::user();

        if (!$user || !$user->is_propietario) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        $validated = $request->validate(
            $this->rules($usuario->id),
            $this->messages()
        );

        try {
            $usuario->nombre = $validated['nombre'];
            $usuario->email = $validated['email'];

            if (!empty($validated['password'])) {
                $usuario->contrasena = $validated['password'];
            }

            // Solo 1 rol posible
            $isAdmin = $request->boolean('is_propietario');
            $usuario->is_propietario = $isAdmin;
            $usuario->is_clientes = !$isAdmin;

            $usuario->save();

            return redirect()
                ->route('usuarios.index')
                ->with('success', 'Usuario actualizado correctamente.');
        } catch (\Throwable $e) {
            Log::error('Error al actualizar usuario', ['exception' => $e]);

            return back()
                ->withInput()
                ->withErrors([
                    'general' => 'Ocurrió un error al actualizar el usuario.'
                ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ELIMINAR
    |--------------------------------------------------------------------------
    */

    public function destroy(User $usuario)
    {
        $user = Auth::user();

        if (!$user || !$user->is_propietario) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        try {
            $usuario->delete();

            return redirect()
                ->route('usuarios.index')
                ->with('success', 'Usuario eliminado correctamente.');
        } catch (\Throwable $e) {
            Log::error('Error al eliminar usuario', ['exception' => $e]);

            return back()->withErrors([
                'general' => 'Ocurrió un error al eliminar el usuario.'
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ROLE NAME
    |--------------------------------------------------------------------------
    */

    private function getRoleName($u): string
    {
        if ($u->is_propietario) return 'Admin';
        if ($u->is_clientes) return 'Cliente';
        return 'Sin rol';
    }
}