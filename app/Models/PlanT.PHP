<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanT extends Model
{
    use HasFactory;

    protected $table = 'w_plan_t';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'profile',
        'estado',   // nuevo
        'filtro',   // nuevo
    ];

    protected $casts = [
        'estado' => 'integer',
    ];

    // Un Plan T tiene muchas Reservas
    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'idPlant');
    }
}