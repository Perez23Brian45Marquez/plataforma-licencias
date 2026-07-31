<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'codigo_estudiante',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function solicitudes()
    {
        return $this->hasMany(Solicitud::class);
    }

    public function solicitudesRevisadas()
    {
        return $this->hasMany(Solicitud::class, 'revisor_id');
    }

    public function tiposLicenciaAsignados()
    {
        return $this->belongsToMany(TipoLicencia::class, 'revisor_tipo_licencia');
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
