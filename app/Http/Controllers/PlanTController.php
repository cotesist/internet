<?php

namespace App\Http\Controllers;

use App\Models\PlanT;
use Illuminate\Http\Request;

class PlanTController extends Controller
{
    public function index(Request $request)
    {
        $query = PlanT::query();

        if ($request->filled('search')) {
            $search = '%' . mb_strtolower(trim($request->input('search')), 'UTF-8') . '%';

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nombre) LIKE ?', [$search])
                  ->orWhereRaw('LOWER(profile) LIKE ?', [$search])
                  ->orWhereRaw('LOWER(filtro) LIKE ?', [$search])
                  ->orWhereRaw('CAST(id AS CHAR) LIKE ?', [$search]);
            });
        }

        $planesT = $query->latest('id')->paginate(10);

        return view('plan_t.index', compact('planesT'));
    }

    public function create()
    {
        return view('plan_t.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['filtro'] = $data['filtro'] ?? 'todos';

        PlanT::create($data);

        return redirect()->route('planes_t.index')->with('success', 'Plan T creado exitosamente.');
    }

    public function edit(PlanT $planT)
    {
        return view('plan_t.edit', compact('planT'));
    }

    public function update(Request $request, PlanT $planT)
    {
        $data = $request->validate($this->rules());
        $data['filtro'] = $data['filtro'] ?? 'todos';

        $planT->update($data);

        return redirect()->route('planes_t.index')->with('success', 'Plan T actualizado exitosamente.');
    }

    public function destroy(PlanT $planT)
    {
        $planT->delete();
        return redirect()->route('planes_t.index')->with('success', 'Plan T eliminado correctamente.');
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