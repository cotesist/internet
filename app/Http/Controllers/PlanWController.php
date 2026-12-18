<?php

namespace App\Http\Controllers;

use App\Models\PlanW;
use Illuminate\Http\Request;

class PlanWController extends Controller
{
    public function index(Request $request)
    {
        $query = PlanW::query();

        if ($request->filled('search')) {
            $search = '%' . mb_strtolower(trim($request->input('search')), 'UTF-8') . '%';

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nombre) LIKE ?', [$search])
                  ->orWhereRaw('LOWER(profile) LIKE ?', [$search])
                  ->orWhereRaw('LOWER(filtro) LIKE ?', [$search])
                  ->orWhereRaw('CAST(id AS CHAR) LIKE ?', [$search]);
            });
        }

        $planesW = $query->latest('id')->paginate(10);

        return view('plan_w.index', compact('planesW'));
    }

    public function create()
    {
        return view('plan_w.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['filtro'] = $data['filtro'] ?? 'todos';

        PlanW::create($data);

        return redirect()->route('planes_w.index')->with('success', 'Plan W creado exitosamente.');
    }

    public function edit(PlanW $planW)
    {
        return view('plan_w.edit', compact('planW'));
    }

    public function update(Request $request, PlanW $planW)
    {
        $data = $request->validate($this->rules());
        $data['filtro'] = $data['filtro'] ?? 'todos';

        $planW->update($data);

        return redirect()->route('planes_w.index')->with('success', 'Plan W actualizado exitosamente.');
    }

    public function destroy(PlanW $planW)
    {
        $planW->delete();
        return redirect()->route('planes_w.index')->with('success', 'Plan W eliminado correctamente.');
    }

    private function rules(): array
    {
        return [
            'nombre'  => 'required|string|max:255',
            'profile' => 'required|string|max:255',
            'estado'  => 'required|integer|in:0,1',
            'filtro'  => 'nullable|string|max:50',
        ];
    }
}