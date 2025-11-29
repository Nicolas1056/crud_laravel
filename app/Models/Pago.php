<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $fillable = [
        'cc', 'pago_mensual', 'fecha_de_pago', 'direccion_ip_del_cliente',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cc', 'cc');
    }
}
