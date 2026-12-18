<?php

namespace App\Http\Controllers;

use App\Models\Puerto;
use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PuertoController extends Controller
{
public function index(Request $request)
{
    $query = Puerto::with(['equipo', 'reserva.cliente']);

    $search = trim((string) $request->input('search'));

    if ($search !== '') {
        $like = "%{$search}%";

        $query->where(function ($q) use ($like) {
            $q->where('id', 'like', $like)
              ->orWhereHas('reserva.cliente', function ($c) use ($like) {
                  $c->where('nombre', 'like', $like);
              });
        });
    }

    $puertos = $query->latest('id')->paginate(10)->withQueryString();

    return view('puertos.index', compact('puertos'));
}

    public function create()
    {
        $equipos = Equipo::all();
        $estados = Puerto::ESTADOS;

        return view('puertos.create', compact('equipos', 'estados'));
    }

    public function store(Request $request)
    {
        Puerto::create($request->validate($this->rules()));

        return redirect()->route('puertos.index')->with('success', 'Puerto registrado correctamente.');
    }

    public function edit(Puerto $puerto)
    {
        $equipos = Equipo::all();
        $estados = Puerto::ESTADOS;

        return view('puertos.edit', compact('puerto', 'equipos', 'estados'));
    }

    public function update(Request $request, Puerto $puerto)
    {
        $puerto->update($request->validate($this->rules()));

        return redirect()->route('puertos.index')->with('success', 'Puerto actualizado correctamente.');
    }

    public function destroy(Puerto $puerto)
    {
        $puerto->delete();
        return redirect()->route('puertos.index')->with('success', 'Puerto eliminado correctamente.');
    }

    private function rules(): array
    {
        return [
            'idEquipo' => 'required|integer|exists:w_equipo,id',
            'pon'      => 'required|string|max:50',
            'puerto'   => 'required|string|max:50',
            'telefono' => 'nullable|string|max:50',
            'estado'   => ['required', Rule::in(Puerto::ESTADOS)],
        ];
    }
}