<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Los atributos que se pueden llenar (Mass Assignment).
     */
    protected $fillable = [
        'name',
        'last_name',
        'nickname',
        'age',
        'matricula',
        'carrera',
        'email',
        'password',
        'role',
    ];

    /**
     * Los atributos que deben estar ocultos.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Función para verificar si el usuario es administrador.
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}