<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanW extends Model
{
    use HasFactory;

    protected $table = 'w_plan_w';
    public $timestamps = false;

    // Se quitaron velocidad_up y velocidad_down (ya no existen en olt)
    protected $fillable = [
        'nombre',
        'profile',
        'estado',   // nuevo
        'filtro',   // nuevo
    ];

    protected $casts = [
        'estado' => 'integer',
    ];

    // Un Plan W puede estar en muchas Reservas
    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'idPlanw');
    }
}