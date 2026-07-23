<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HistorialEstado extends Model
{
    use HasFactory;

    protected $table = 'historial_estados';
    protected $fillable = ['solicitud_id', 'user_id', 'estado_anterior', 'estado_nuevo', 'comentario'];

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
