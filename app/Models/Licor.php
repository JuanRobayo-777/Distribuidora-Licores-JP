<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Licor extends Model
{
    protected $table = 'licores';

    protected $fillable = [
        'nombre',
        'marca',
        'presentacion',
        'precio_cop',
        'stock',
        'activo',
    ];

    protected $casts = [
        'precio_cop' => 'decimal:2',
        'stock' => 'integer',
        'activo' => 'boolean',
    ];
}
