<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acciones extends Model
{
    protected $table = 'acciones';

    protected $primaryKey = 'id_accion';

    public $timestamps = false;

    protected $fillable = [
        'tipo_accion',
        'fecha_hora',
        'estado_accion',
        'id_esp32'
    ];

    // RELACION
    public function esp32()
    {
        return $this->belongsTo(Esp32::class, 'id_esp32');
    }
}