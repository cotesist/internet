<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Reserva extends Model
{
    use HasFactory;

    protected $table = 'w_reserva';

    const CREATED_AT = 'fecha_registro';
    const UPDATED_AT = 'fecha_update';

    protected $fillable = [
        'idCliente',
        'idServicio',
        'idEquipo',
        'idPlanr',
        'idPlanw',
        'idPlant',
        'estado',
        'serie',
        'fibra',
        'tv',
        'tel',
        'mora',
        'fecha_anulacion',
        'idUser'
    ];

    protected $casts = [
        'fecha_registro'  => 'datetime',
        'fecha_update'    => 'datetime',
        'fecha_anulacion' => 'datetime',
    ];

    // --- RELACIONES ---

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'idCliente');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'idServicio');
    }

    public function equipo()
    {
        return $this->belongsTo(Equipo::class, 'idEquipo');
    }

    public function planR()
    {
        return $this->belongsTo(PlanR::class, 'idPlanr');
    }

    public function planW()
    {
        return $this->belongsTo(PlanW::class, 'idPlanw');
    }

    public function planT()
    {
        return $this->belongsTo(PlanT::class, 'idPlant');
    }

    public function observaciones()
    {
        return $this->hasMany(Observacion::class, 'idReserva');
    }

    public function lineas()
    {
        return $this->hasMany(Linea::class, 'idReserva');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'idUser');
    }

    public function puerto()
    {
        return $this->belongsTo(Puerto::class, 'idPuerto', 'id');
    }

    public function scopeBuscar(Builder $query, ?string $search): Builder
    {
        $search = trim((string) $search);

        if ($search === '') {
            return $query;
        }

        $like = "%{$search}%";

        return $query->whereHas('cliente', function ($q) use ($like) {
            $q->whereRaw('LOWER(nombre) LIKE ?', [$like])
            ->orWhereRaw('LOWER(telefono) LIKE ?', [$like]);
        });
    }
}