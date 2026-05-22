<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
{
    $busqueda = $request->busqueda;

    $users = User::with(['personal', 'roles'])
        ->where('eliminado', false)
        ->when($busqueda, function ($query) use ($busqueda) {
            $query->where(function ($q) use ($busqueda) {
                $q->where('username', 'ILIKE', "%{$busqueda}%")
                    ->orWhereHas('personal', function ($sub) use ($busqueda) {
                        $sub->where('apellido', 'ILIKE', "%{$busqueda}%")
                            ->orWhere('nombre', 'ILIKE', "%{$busqueda}%")
                            ->orWhere('dni', 'ILIKE', "%{$busqueda}%")
                            ->orWhere('correo', 'ILIKE', "%{$busqueda}%")
                            ->orWhere('telefono', 'ILIKE', "%{$busqueda}%");
                    });
            });
        })
        ->orderBy('username', 'asc')
        ->paginate(15)
        ->appends(['busqueda' => $busqueda]);

    return view('users.index', compact('users', 'busqueda'));
}

    public function create()
    {
       $roles = Role::orderBy('name')->get();
    $personals = Personal::where('eliminado', false)->get();

    return view('users.create', compact('roles', 'personals'));
    }

    public function store(Request $request)
{
    $request->validate([
        'id_personal' => ['nullable', 'exists:personals,id_personal'],
        'username' => ['required', 'string', 'max:50', 'unique:users,username'],
        'activo' => ['required', 'boolean'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
        'rol' => ['required', 'exists:roles,name'],
    ], [
        'rol.required' => 'Debe seleccionar un rol.',
        'rol.exists' => 'El rol seleccionado no es válido.',
    ]);

    $user = User::create([
        'id_personal' => $request->id_personal ?: null,
        'username' => $request->username,
        'activo' => $request->activo,
        'password' => Hash::make($request->password),
    ]);

    $user->syncRoles([$request->rol]);

    return redirect()
        ->route('users.index')
        ->with('success', 'Usuario creado correctamente.');
}

    public function show(User $user)
    {
        $user->load('roles');

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
       $roles = Role::orderBy('name')->get();
    $personals = Personal::where('eliminado', false)->get();

    $user->load('roles');

    return view('users.edit', compact('user', 'roles', 'personals'));
    }

    /* public function update(Request $request, User $user)
{
    $request->validate([
        'id_personal' => ['nullable', 'exists:personals,id_personal'],
        'username' => [
            'required',
            'string',
            'max:50',
            Rule::unique('users', 'username')->ignore($user->id),
        ],
        'activo' => ['required', 'boolean'],
        'rol' => ['required', 'exists:roles,name'],
    ], [
        'rol.required' => 'Debe seleccionar un rol.',
        'rol.exists' => 'El rol seleccionado no es válido.',
    ]);

    $user->update([
        'id_personal' => $request->id_personal ?: null,
        'username' => $request->username,
        'activo' => $request->activo,
    ]);

    $user->syncRoles([$request->rol]);

    return redirect()
        ->route('users.index')
        ->with('success', 'Usuario actualizado correctamente.');
} */
public function update(Request $request, User $user)
{
    $request->validate([
        'id_personal' => ['nullable', 'exists:personals,id_personal'],
        'username' => [
            'required',
            'string',
            'max:50',
            Rule::unique('users', 'username')->ignore($user->id),
        ],
        'activo' => ['required', 'boolean'],
        'rol' => ['required', 'exists:roles,name'],
    ], [
        'rol.required' => 'Debe seleccionar un rol.',
        'rol.exists' => 'El rol seleccionado no es válido.',
    ]);

    $estabaActivo = (bool) $user->activo;
    $nuevoEstadoActivo = (bool) $request->activo;

    $user->update([
        'id_personal' => $request->id_personal ?: null,
        'username' => $request->username,
        'activo' => $nuevoEstadoActivo,
    ]);

    $user->syncRoles([$request->rol]);

    // Si pasó de activo a inactivo, cerrar todas sus sesiones
    if ($estabaActivo && !$nuevoEstadoActivo) {
        DB::table('sessions')
            ->where('user_id', $user->id)
            ->delete();
    }

    return redirect()
        ->route('users.index')
        ->with('success', 'Usuario actualizado correctamente.');
}

    /* public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()
                ->route('users.index')
                ->with('error', 'No puede eliminar su propio usuario.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario eliminado correctamente.');
    } */
   public function destroy(User $user)
{
    if (auth()->id() === $user->id) {
        return redirect()
            ->route('users.index')
            ->with('error', 'No puede eliminar su propio usuario.');
    }

    DB::table('sessions')
        ->where('user_id', $user->id)
        ->delete();

    $user->delete();

    return redirect()
        ->route('users.index')
        ->with('success', 'Usuario eliminado correctamente.');
}

    public function editPasswordAdmin(User $user)
    {
        return view('users.admin-change-password', compact('user'));
    }

    public function updatePasswordAdmin(Request $request, User $user)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('users.show', $user->id)
            ->with('success', 'Contraseña actualizada correctamente.');
    }
}