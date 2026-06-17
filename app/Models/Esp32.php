<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Esp32 extends Model
{
    protected $table = 'esp32';

    protected $primaryKey = 'id_esp32';

    public $timestamps = false;

    protected $fillable = [
        'nombre_dispositivo',
        'direccion_ip',
        'estado',
        'id_usuario'
    ];

    // RELACION
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    public function acciones()
    {
        return $this->hasMany(Acciones::class, 'id_esp32');
    }
}