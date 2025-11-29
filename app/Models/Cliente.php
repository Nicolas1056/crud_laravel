<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $primaryKey = 'cc';
    public $incrementing = false; // Importante para PKs que no son IDs

    protected $fillable = [
        'cc', 'correo', 'nombres', 'direccion', 'telefono',
    ];

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'cc', 'cc');
    }
}