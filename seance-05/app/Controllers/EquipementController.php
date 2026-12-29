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

        afficher(
            'equipements/liste',
            [
                'equipements' => $equipements,
                'recherche' => $recherche,
            ],
            'Liste des équipements'
        );
    }

    public function detail(string $id): void
    {
        $id = (int)$id;

        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            erreur(404, 'Équipement introuvable.');
        }

        $prets = Pret::deEquipement($id);

        afficher('equipements/detail', [
            'equipement' => $equipement,
            'prets' => $prets,
        ], 'Détail de l’équipement');
    }

    public function apiListe(): void
    {
        $equipements = Equipement::tous();

        Flight::json([
            'equipements' => $equipements,
        ]);
    }

    public function apiDetail(string $id): void
    {
        $equipement = Equipement::trouver((int) $id);

        if (!$equipement) {
            Flight::json([
                'erreur' => 'Équipement introuvable.',
            ], 404);

            return;
        }

        Flight::json([
            'equipement' => $equipement,
        ]);
    }
}
