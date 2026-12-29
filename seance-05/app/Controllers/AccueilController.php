<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class AccueilController extends Controller
{
    public function index(): void
    {
        $statistiques = Equipement::decompte();

        $this->vue('accueil', [
            'statistiques' => $statistiques,
        ], 'Accueil');
    }
}