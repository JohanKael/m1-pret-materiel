<?php

namespace App\Controllers;

use App\Models\Equipement;

class AccueilController
{
    public function index(): void
    {
        $statistiques = Equipement::decompte();

        vue('accueil', [
            'statistiques' => $statistiques,
        ], 'Accueil');
    }
}