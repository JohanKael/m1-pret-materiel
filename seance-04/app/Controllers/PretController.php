<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $equipements = Equipement::disponibles();

        $idEquipement = filter_var(
            $this->request->get('equipement'),
            FILTER_VALIDATE_INT
        );

        $this->vue('prets/formulaire', [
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

        $idEquipement = filter_var(
            $this->request->post('equipement'),
            FILTER_VALIDATE_INT
        );

        $valeurs = [
            'emprunteur' => $this->request->post('emprunteur'),
            'email' => $this->request->post('email'),
            'equipement' => $idEquipement !== false ? $idEquipement : null,
            'date_sortie' => $this->request->post('date_sortie'),
            'date_retour' => $this->request->post('date_retour'),
            'remarques' => $this->request->post('remarques'),
        ];

        // Validation des données.

        $erreurs = Pret::valider($valeurs);

        if (!empty($erreurs)) {
            $equipements = Equipement::disponibles();

            $this->vue('prets/formulaire', [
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

                $this->vue('prets/formulaire', [
                    'equipements' => $equipements,
                    'valeurs' => $valeurs,
                    'erreurs' => $erreurs,
                ], 'Nouveau prêt');

                return;
            }

            definir_message('Prêt enregistré avec succès.');

            $this->rediriger('/equipements/' . $idEquipement);
        } catch (\PDOException $e) {
            $this->erreur(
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
                $this->erreur(404, "Le prêt demandé est introuvable.");
                return;
            }

            if ($resultat === 'deja_retourne') {
                $this->erreur(409, "Ce prêt a déjà été retourné.");
                return;
            }

            if ($resultat === 'erreur_etat') {
                $this->erreur(
                    409,
                    "Impossible de mettre à jour l'état de cet équipement."
                );
                return;
            }

            definir_message('Retour enregistré avec succès.');

            $this->rediriger('/equipements/' . $resultat);
        } catch (\PDOException $e) {
            $this->erreur(
                500,
                "Une erreur est survenue lors du retour de l'équipement."
            );
        }
    }

    public function retards(): void
    {
        $prets = Pret::enRetard();

        $this->vue('prets/retards', [
            'prets' => $prets,
            'Prêts en retard'
        ]);
    }

}
