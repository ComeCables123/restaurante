<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Opinion;

class OpinionController extends Controller
{
    public function guardarOpinion(Request $_REQUEST){
        $datos = $request->input();
        dd($datos);
    }
}
