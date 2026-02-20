<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Colis;

class ColisController extends Controller
{
    public function index()
    {
        $colis = Colis::latest()->get();
        return view('colis.index', compact('colis'));
    }

    public function create()
    {
        return view('colis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'expediteur' => 'required',
            'destinataire' => 'required',
            'telephone' => 'required',
            'adresse_depart' => 'required',
            'adresse_arrivee' => 'required'
        ]);

        Colis::create([
            'numero_suivi' => 'COL' . time(),
            'expediteur' => $request->expediteur,
            'destinataire' => $request->destinataire,
            'telephone' => $request->telephone,
            'adresse_depart' => $request->adresse_depart,
            'adresse_arrivee' => $request->adresse_arrivee,
            'statut' => 'Enregistré',
            'date_envoi' => now()
        ]);

        return redirect()->route('colis.index')
                         ->with('success', 'Colis enregistré avec succès');
    }

    public function show(Colis $colis)
    {
        return view('colis.show', compact('colis'));
    }

    public function edit(Colis $colis)
    {
        return view('colis.edit', compact('colis'));
    }

    public function update(Request $request, Colis $colis)
    {
        $request->validate([
            'statut' => 'required'
        ]);

        $colis->update($request->all());

        return redirect()->route('colis.index')
                         ->with('success', 'Colis mis à jour');
    }

    public function destroy(Colis $colis)
    {
        $colis->delete();

        return redirect()->route('colis.index')
                         ->with('success', 'Colis supprimé');
    }
}