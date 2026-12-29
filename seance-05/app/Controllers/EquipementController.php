<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;

use Flight;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));

        $equipements = Equipement::tous($recherche);

        vue('equipements/liste', [
            'equipements' => $equipements,
            'recherche' => $recherche,
        ], 'Liste des équipements');
    }

    public function detail(int|string $id): void
    {
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            erreur(404, 'Équipement introuvable.');
        }

        $prets = Pret::deEquipement($id);

        vue('equipements/detail', [
            'equipement' => $equipement,
            'prets' => $prets,
        ], 'Détail de l’équipement');
    }
}