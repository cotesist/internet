<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Puerto extends Model
{
    use HasFactory;

    protected $table = 'w_puerto';
    public $timestamps = false;

    // Valores del enum "estado" en la BD olt
    public const ESTADOS = ['Libre', 'En_Uso', 'Sin_Fibra', 'Dañado'];

    protected $fillable = [
        'idEquipo',
        'pon',       
        'puerto',     
        'telefono',   
        'estado',     
    ];

    public function equipo()
    {
        return $this->belongsTo(Equipo::class, 'idEquipo');
    }

    public function reserva()
    {
        return $this->hasOne(Reserva::class, 'idPuerto');
    }
}