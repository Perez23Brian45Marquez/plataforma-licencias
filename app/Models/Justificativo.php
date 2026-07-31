<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Justificativo extends Model
{
    use HasFactory;

    protected $table = 'justificativos';
    protected $fillable = ['solicitud_id', 'nombre_archivo', 'ruta', 'mime_type', 'tamano'];
    protected $appends = ['url'];

    public function getUrlAttribute()
    {
        if (str_starts_with($this->ruta, 'http://') || str_starts_with($this->ruta, 'https://')) {
            return $this->ruta;
        }
        return asset('storage/' . ltrim($this->ruta, '/'));
    }

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }
}
