<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Colis;

class SuiviController extends Controller
{
    public function index()
    {
        return view('suivi.index');
    }

    public function rechercher(Request $request)
    {
        $request->validate([
            'numero' => 'required'
        ]);

        $colis = Colis::where('numero_suivi', $request->numero)->first();

        if (!$colis) {
            return back()->with('error', 'Colis introuvable');
        }

        return view('suivi.resultat', compact('colis'));
    }
}