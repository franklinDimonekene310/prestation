<?php

namespace App\Http\Controllers;


use Carbon\Carbon;
use App\Models\Employe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrestationController extends Controller
{
    //
    public function prestation() {
       // Charge l'employé
        $employe = Employe::with('pointages')->find(2);
       // dd($employe);
      
       // return view('prestation', compact('employe'));
       // return view('brouillonPrestation');
       return view('prestation2', compact('employe'));
    }
}
