<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class producto extends Model
{
    /** @use HasFactory<\Database\Factories\ProductoFactory> */
    use HasFactory;

    protected $fillable = ['nombre', 'descripcion', 'idCategoria'];
    
    // Relación: Un Producto pertenece a una Categoria
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'idCategoria');
    }
}
