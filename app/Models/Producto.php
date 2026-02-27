<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Producto extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tipo_id',
        'nombre',
        'descripcion',
        'stock',
        'precio',
    ];

    public function tipo()
    {
        return $this->belongsTo(Tipo::class);
    }

    protected $casts = [
        'precio' => 'decimal:2',
        'stock'  => 'integer',
    ];
}
