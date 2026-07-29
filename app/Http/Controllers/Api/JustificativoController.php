<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Justificativo;
use App\Http\Resources\JustificativoResource;

class JustificativoController extends Controller
{
    public function index()
    {
        return JustificativoResource::collection(Justificativo::paginate(15));
    }
}