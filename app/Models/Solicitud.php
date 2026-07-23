<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Solicitud extends Model
{
    use HasFactory;

    protected $table = 'solicitudes';
    
    protected $fillable = [
        'user_id', 'tipo_licencia_id', 'revisor_id', 'estado',
        'fecha_solicitud', 'fecha_resolucion', 'motivo_rechazo',
    ];

    public function estudiante()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function revisor()
    {
        return $this->belongsTo(User::class, 'revisor_id');
    }

    public function tipoLicencia()
    {
        return $this->belongsTo(TipoLicencia::class);
    }

    public function justificativos()
    {
        return $this->hasMany(Justificativo::class);
    }

    public function historial()
    {
        return $this->hasMany(HistorialEstado::class);
    }
}
