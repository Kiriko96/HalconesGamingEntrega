<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resultado extends Model
{
    use HasFactory;

    // Nombre de la tabla en MySQL
    protected $table = 'resultados';

    // Datos que tú (el admin) podrás llenar para publicar quién ganó
   protected $fillable = ['torneo_nombre', 
   'juego', 
   'primero', 
   'segundo', 
   'tercero', 
   'premio'];
}