<?php

namespace App\Http\Controllers;

use App\Models\Colis;

class DashboardController extends Controller
{
    public function index()
    {
        // Compter le total des colis
        $total = Colis::count();

        // Compter les colis en transit
        $transit = Colis::where('statut', 'En transit')->count();

        // Compter les colis livrés
        $livre = Colis::where('statut', 'Livré')->count();

        // Envoyer ces variables à la vue dashboard
        return view('dashboard', compact('total', 'transit', 'livre'));
    }
}