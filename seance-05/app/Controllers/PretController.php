<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;

use Flight;

class PretController
{
    public function formulaire(): void
    {
        $equipements = Equipement::disponibles();

        $idEquipement = filter_var(
            Flight::request()->query->equipement ?? null,
            FILTER_VALIDATE_INT
        );

        vue('prets/formulaire', [
            'equipements' => $equipements,
            'erreurs' => [],
            'valeurs' => [
                'equipement' => $idEquipement !== false && $idEquipement > 0
                    ? $idEquipement
                    : null,
            ],
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        // Récupération des données du formulaire.

        $donnees = Flight::request()->data;

        $idEquipement = filter_var(
            $donnees->equipement ?? null,
            FILTER_VALIDATE_INT
        );

        $valeurs = [
            'emprunteur' => $donnees->emprunteur ?? null,
            'email' => $donnees->email ?? null,
            'equipement' => $idEquipement !== false ? $idEquipement : null,
            'date_sortie' => $donnees->date_sortie ?? null,
            'date_retour' => $donnees->date_retour ?? null,
            'remarques' => $donnees->remarques ?? null,
        ];

        // Validation des données.

        $erreurs = Pret::valider($valeurs);

        if (!empty($erreurs)) {
            $equipements = Equipement::disponibles();

            vue('prets/formulaire', [
                'equipements' => $equipements,
                'valeurs' => $valeurs,
                'erreurs' => $erreurs,
            ], 'Nouveau prêt');

            return;
        }

        try {
            $idEquipement = Pret::enregistrer($valeurs);

            if ($idEquipement === false) {
                $equipements = Equipement::disponibles();

                $erreurs[] = "Cet équipement n'existe pas ou n'est plus disponible.";

                vue('prets/formulaire', [
                    'equipements' => $equipements,
                    'valeurs' => $valeurs,
                    'erreurs' => $erreurs,
                ], 'Nouveau prêt');

                return;
            }

            definir_message('Prêt enregistré avec succès.');

            rediriger('/equipements/' . $idEquipement);

        } catch (\PDOException $e) {
            erreur(
                500,
                "Une erreur est survenue lors de l'enregistrement du prêt."
            );
        }
    }

    public function retour(int $id): void
    {
        try {
            $resultat = Pret::rendre($id);

            if ($resultat === 'introuvable') {
                erreur(404, "Le prêt demandé est introuvable.");
                return;
            }

            if ($resultat === 'deja_retourne') {
                erreur(409, "Ce prêt a déjà été retourné.");
                return;
            }

            if ($resultat === 'erreur_etat') {
                erreur(
                    409,
                    "Impossible de mettre à jour l'état de cet équipement."
                );
                return;
            }

            definir_message('Retour enregistré avec succès.');

            rediriger('/equipements/' . $resultat);

        } catch (\PDOException $e) {
            erreur(
                500,
                "Une erreur est survenue lors du retour de l'équipement."
            );
        }
    }

    public function retards(): void
    {
        $prets = Pret::enRetard();

        vue('prets/retards', [
            'prets' => $prets,
        ], 'Prêts en retard');
    }
}