<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuario';

    protected $primaryKey = 'id_usuario';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'correo',
        'contraseña',
        'telefono'
    ];

    // 🔴 FIX IMPORTANTE: agregar esto para evitar problemas de relación/keys
    protected $keyType = 'int';
    public $incrementing = true;

    public function esp32()
    {
        return $this->hasMany(Esp32::class, 'id_usuario');
    }
}