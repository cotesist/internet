<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Valores del enum tipo_usuario en la BD olt
    private const TIPOS = ['Root', 'Admin', 'Operador', 'Turno'];

    public function index()
    {
        $users = User::paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $tipos = self::TIPOS;
        return view('users.create', compact('tipos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'        => 'required|string|max:255',
            'usuario'       => 'required|string|max:255',
            'email'         => 'required|email|max:255|unique:users,email',
            'password_hash' => 'required|string|min:6',
            'tipo_usuario'  => ['required', Rule::in(self::TIPOS)],
            'isActive'      => 'required|boolean',
        ]);

        User::create($data);

        return redirect()->route('users.index')->with('success', 'Usuario registrado correctamente.');
    }

    public function edit(User $user)
    {
        $tipos = self::TIPOS;
        return view('users.edit', compact('user', 'tipos'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'nombre'        => 'required|string|max:255',
            'usuario'       => 'required|string|max:255',
            'email'         => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password_hash' => 'nullable|string|min:6',
            'tipo_usuario'  => ['required', Rule::in(self::TIPOS)],
            'isActive'      => 'required|boolean',
        ]);

        // Solo actualiza la contraseña si se envió
        if (empty($data['password_hash'])) {
            unset($data['password_hash']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $user)
    {
        // userDeleted es int en olt: guarda el ID de quien borra (antes guardaba el texto del usuario)
        $user->userDeleted = Auth::id();
        $user->save();

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
    }
}