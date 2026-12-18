<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    protected $table = 'w_equipo';
    public $timestamps = false;

    protected $fillable = [
        'idUra',
        'idServicio',
        'ip',
        'nombre',
        'latitud',
        'longitud',
        'user',
        'passw',
        'idUser',
    ];

    // latitud/longitud ahora son decimal(10,8) y decimal(11,8) en la BD olt
    protected $casts = [
        'latitud'  => 'decimal:8',
        'longitud' => 'decimal:8',
    ];

    public function ura()
    {
        return $this->belongsTo(Ura::class, 'idUra');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'idServicio');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'idUser');
    }

    // Un equipo tiene muchos puertos
    public function puertos()
    {
        return $this->hasMany(Puerto::class, 'idEquipo');
    }
}