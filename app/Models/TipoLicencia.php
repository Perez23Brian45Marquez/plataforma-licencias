<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TipoLicencia extends Model
{
    use HasFactory;

    protected $table = 'tipos_licencia';

    protected $fillable = ['nombre', 'descripcion', 'dias_estimados', 'activo'];

    public function solicitudes()
    {
        return $this->hasMany(Solicitud::class);
    }

    public function revisores()
    {
        return $this->belongsToMany(User::class, 'revisor_tipo_licencia');
    }
}
