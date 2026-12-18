<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Ura;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index(Request $request)
    {
        // La relación se llama 'usuario' (antes 'user' chocaba con la columna w_equipo.user)
        $query = Equipo::with(['ura', 'servicio', 'usuario']);

        if ($request->filled('search')) {
            $search = '%' . mb_strtolower(trim($request->input('search')), 'UTF-8') . '%';

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nombre) LIKE ?', [$search])
                  ->orWhereRaw('LOWER(ip) LIKE ?', [$search])
                  ->orWhereRaw('LOWER(user) LIKE ?', [$search])
                  ->orWhereRaw('CAST(id AS CHAR) LIKE ?', [$search])
                  ->orWhereHas('ura', function ($qUra) use ($search) {
                      $qUra->whereRaw('LOWER(nombre) LIKE ?', [$search]);
                  })
                  ->orWhereHas('servicio', function ($qServ) use ($search) {
                      $qServ->whereRaw('LOWER(nombre) LIKE ?', [$search]);
                  })
                  // users no tiene columna "name": usa "nombre"
                  ->orWhereHas('usuario', function ($qUser) use ($search) {
                      $qUser->whereRaw('LOWER(nombre) LIKE ?', [$search]);
                  });
            });
        }

        $equipos = $query->latest('id')->paginate(10);

        return view('equipos.index', compact('equipos'));
    }

    public function create()
    {
        $uras = Ura::all();
        $servicios = Servicio::all();
        $users = User::all();

        return view('equipos.create', compact('uras', 'servicios', 'users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        // Si no se envía idUser, se asigna el usuario autenticado
        if (empty($data['idUser'])) {
            $data['idUser'] = auth()->id();
        }

        Equipo::create($data);

        return redirect()->route('equipos.index')->with('success', 'Equipo creado correctamente.');
    }

    public function edit(Equipo $equipo)
    {
        $uras = Ura::all();
        $servicios = Servicio::all();
        $users = User::all();

        return view('equipos.edit', compact('equipo', 'uras', 'servicios', 'users'));
    }

    public function update(Request $request, Equipo $equipo)
    {
        $equipo->update($request->validate($this->rules()));

        return redirect()->route('equipos.index')->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy(Equipo $equipo)
    {
        $equipo->delete();
        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado correctamente.');
    }

    private function rules(): array
    {
        return [
            'idUra'      => 'nullable|exists:w_ura,id',
            'idServicio' => 'nullable|exists:w_servicio,id',
            'idUser'     => 'nullable|exists:users,id',
            'ip'         => 'nullable|string|max:45',
            'nombre'     => 'nullable|string|max:255',
            // decimal(10,8) y decimal(11,8) en la BD olt
            'latitud'    => 'nullable|numeric|between:-90,90',
            'longitud'   => 'nullable|numeric|between:-180,180',
            'user'       => 'nullable|string|max:255',
            'passw'      => 'nullable|string|max:255',
        ];
    }
}