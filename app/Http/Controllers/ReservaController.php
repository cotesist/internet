<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Cliente;
use App\Models\Puerto;
use App\Models\PlanR;
use App\Models\PlanW;
use App\Models\PlanT;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function index(Request $request)
    {
        $reservas = Reserva::with(['cliente', 'puerto', 'planR', 'planW', 'planT', 'user'])
            ->buscar($request->input('search'))
            ->latest('fecha_registro')
            ->paginate(10);

        return view('reserva.index', compact('reservas'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        $planesR  = PlanR::all();
        $planesW  = PlanW::all();
        $planesT  = PlanT::all();

        return view('reserva.create', compact('clientes', 'planesR', 'planesW', 'planesT'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idCliente' => 'required|integer|exists:w_cliente,id',
            'idPlant'   => 'nullable|integer|exists:w_plan_t,id',
            'idPuerto'  => [
                'nullable',
                'integer',
                'min:0',
                function ($attribute, $value, $fail) {
                    if (!empty($value) && (int) $value > 0 && !Puerto::whereKey((int) $value)->exists()) {
                        $fail('El ID de puerto ingresado no existe.');
                    }
                },
            ],
            'idPlanr'   => 'nullable|integer|exists:w_plan_r,id',
            'idPlanw'   => 'nullable|integer|exists:w_plan_w,id',
            'estado'    => 'nullable|integer|in:0,1',
            'serie'     => 'nullable|string|max:50',
            'fibra'     => 'nullable|string|max:250',
            'tv'        => 'nullable|integer|in:0,1',
            'tel'       => 'nullable|integer|in:0,1',
            'mora'      => 'nullable|integer|in:0,1',
        ]);

        $now = now()->format('Y-m-d H:i:s');

        $data = [
            'idCliente'       => (int) $validated['idCliente'],
            'idPlant'         => !empty($validated['idPlant']) ? (int) $validated['idPlant'] : 0,
            'idPuerto'        => !empty($validated['idPuerto']) ? (int) $validated['idPuerto'] : 0,
            'idPlanr'         => !empty($validated['idPlanr']) ? (int) $validated['idPlanr'] : 0,
            'idPlanw'         => !empty($validated['idPlanw']) ? (int) $validated['idPlanw'] : 0,
            'estado'          => isset($validated['estado']) ? (int) $validated['estado'] : 1,
            'serie'           => $validated['serie'] ?? '',
            'fibra'           => $validated['fibra'] ?? '',
            'tv'              => isset($validated['tv']) ? (int) $validated['tv'] : 0,
            'tel'             => isset($validated['tel']) ? (int) $validated['tel'] : 0,
            'mora'            => isset($validated['mora']) ? (int) $validated['mora'] : 0,
            'fecha_registro'  => $now,
            'fecha_update'    => $now,
            'fecha_anulacion' => '1970-01-01 00:00:00',
            'idUser'          => auth()->id() ?? 0,
        ];

        Reserva::create($data);

        return redirect()->route('reservas.index')->with('success', 'Reserva registrada exitosamente.');
    }

    public function show(Reserva $reserva)
{
    $reserva->load(['cliente', 'puerto', 'planR', 'planW', 'planT', 'user']);

    return view('reserva.show', compact('reserva'));
}

    public function edit(Reserva $reserva)
    {
        $clientes = Cliente::all();
        $planesR  = PlanR::all();
        $planesW  = PlanW::all();
        $planesT  = PlanT::all();

        return view('reserva.edit', compact('reserva', 'clientes', 'planesR', 'planesW', 'planesT'));
    }

    public function update(Request $request, Reserva $reserva)
    {
        $validated = $request->validate([
            'idCliente' => 'required|integer|exists:w_cliente,id',
            'idPlant'   => 'nullable|integer|exists:w_plan_t,id',
            'idPuerto'  => [
                'nullable',
                'integer',
                'min:0',
                function ($attribute, $value, $fail) {
                    if (!empty($value) && (int) $value > 0 && !Puerto::whereKey((int) $value)->exists()) {
                        $fail('El ID de puerto ingresado no existe.');
                    }
                },
            ],
            'idPlanr'   => 'nullable|integer|exists:w_plan_r,id',
            'idPlanw'   => 'nullable|integer|exists:w_plan_w,id',
            'estado'    => 'nullable|integer|in:0,1',
            'serie'     => 'nullable|string|max:50',
            'fibra'     => 'nullable|string|max:250',
            'tv'        => 'nullable|integer|in:0,1',
            'tel'       => 'nullable|integer|in:0,1',
            'mora'      => 'nullable|integer|in:0,1',
        ]);

        $data = [
            'idCliente'    => (int) $validated['idCliente'],
            'idPlant'      => array_key_exists('idPlant', $validated) ? (int) ($validated['idPlant'] ?? 0) : (int) $reserva->idPlant,
            'idPuerto'     => array_key_exists('idPuerto', $validated) ? (int) ($validated['idPuerto'] ?? 0) : (int) $reserva->idPuerto,
            'idPlanr'      => array_key_exists('idPlanr', $validated) ? (int) ($validated['idPlanr'] ?? 0) : (int) $reserva->idPlanr,
            'idPlanw'      => array_key_exists('idPlanw', $validated) ? (int) ($validated['idPlanw'] ?? 0) : (int) $reserva->idPlanw,
            'estado'       => isset($validated['estado']) ? (int) $validated['estado'] : (int) $reserva->estado,
            'serie'        => array_key_exists('serie', $validated) ? ($validated['serie'] ?? '') : $reserva->serie,
            'fibra'        => array_key_exists('fibra', $validated) ? ($validated['fibra'] ?? '') : $reserva->fibra,
            'tv'           => isset($validated['tv']) ? (int) $validated['tv'] : (int) $reserva->tv,
            'tel'          => isset($validated['tel']) ? (int) $validated['tel'] : (int) $reserva->tel,
            'mora'         => isset($validated['mora']) ? (int) $validated['mora'] : (int) $reserva->mora,
            'fecha_update' => now()->format('Y-m-d H:i:s'),
            'idUser'       => auth()->id() ?? (int) $reserva->idUser,
        ];

        $reserva->update($data);

        return redirect()->route('reservas.index')->with('success', 'Reserva actualizada exitosamente.');
    }

    public function destroy(Reserva $reserva)
    {
        $reserva->delete();

        return redirect()->route('reservas.index')->with('success', 'Reserva eliminada exitosamente.');
    }

    public function buscarPuertos(Request $request)
    {
        $term = trim((string) $request->query('q'));

        if ($term === '' || !ctype_digit($term)) {
            return response()->json([]);
        }

        return response()->json(
            Puerto::where('id', 'like', $term . '%')
                ->orderBy('id')
                ->limit(10)
                ->pluck('id')
        );
    }

}
