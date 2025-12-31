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
        $employe = Employe::with('pointages')->findOrFail(2);
       // dd($employe);

       // Création des jours fériés
       $joursFeries = [
                '01-01', // Nouvel an
                '04-01', // Martyr de l'indépendance
                '16-01', 
                '17-01',
                '06-04', // Combat de Kimbangu
                '01-05', // Fete du Travail
                '16-05', 
                '30-06', // Fete de l'indépendance
                '01-08', // Fete des Parents
                '25-12', // Noel
        ];
      
        // Chargement des rubriques
        $rubriques = DB::table('rubriques')->select('libelle')->get();
        
       // return view('prestation', compact('employe'));
       // return view('brouillonPrestation');
       return view('prestation2', compact('employe', 'joursFeries', 'rubriques'));
    }
}
