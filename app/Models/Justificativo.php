<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Justificativo extends Model
{
    use HasFactory;

    protected $table = 'justificativos';
    protected $fillable = ['solicitud_id', 'nombre_archivo', 'ruta', 'mime_type', 'tamano'];

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }
}
