<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TypeSinistre;

class TypeSinistreController extends Controller
{
    // Liste de tous les types (public)
    public function index()
    {
        return response()->json(TypeSinistre::all());
    }
}