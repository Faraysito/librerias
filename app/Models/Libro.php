<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;

    protected $fillable = ['titulo', 'autor', 'precio', 'estado', 'id_libreria'];

    public function libreria()
    {
        return $this->belongsTo(Libreria::class, 'id_libreria');
    }
}
