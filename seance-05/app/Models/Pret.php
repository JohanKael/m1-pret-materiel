<?php

namespace App\Models;

use App\Core\Database;
use DateTimeImmutable;

class Pret
{
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT *
             FROM prets
             WHERE equipement_id = :id
             ORDER BY date_sortie DESC, id DESC'
        );

        $stmt->execute([':id' => $id]);

        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        $emprunteur = trim($valeurs['emprunteur'] ?? '');
        $email = trim($valeurs['email'] ?? '');

        $idEquipement = filter_var(
            $valeurs['equipement'] ?? null,
            FILTER_VALIDATE_INT
        );

        $dateSortie = $valeurs['date_sortie'] ?? '';
        $dateRetour = $valeurs['date_retour'] ?? '';

        // Validation de l'emprunteur
        if ($emprunteur === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }

        // Validation de l'adresse e-mail
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail est invalide.";
        }

        // Validation des dates
        $dateSortieObj = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $dateSortie
        );

        $dateRetourObj = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $dateRetour
        );

        $dateSortieValide = $dateSortieObj !== false
            && $dateSortieObj->format('Y-m-d') === $dateSortie;

        $dateRetourValide = $dateRetourObj !== false
            && $dateRetourObj->format('Y-m-d') === $dateRetour;

        if (!$dateSortieValide) {
            $erreurs[] = "La date de sortie est obligatoire et doit être valide.";
        }

        if (!$dateRetourValide) {
            $erreurs[] = "La date de retour est obligatoire et doit être valide.";
        }

        if (
            $dateSortieValide
            && $dateRetourValide
            && $dateRetourObj < $dateSortieObj
        ) {
            $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
        }

        if (
            $dateSortieValide
            && $dateRetourValide
            && $dateSortieObj->diff($dateRetourObj)->days > 14
        ) {
            $erreurs[] = "La durée du prêt ne peut pas dépasser 14 jours.";
        }

        // Validation de l'équipement
        if (
            $idEquipement === false
            || $idEquipement === null
            || $idEquipement <= 0
        ) {
            $erreurs[] = "Veuillez sélectionner un équipement valide.";
        } else {
            $stmt = Database::connexion()->prepare("
            SELECT etat
            FROM equipements
            WHERE id = :id
        ");

            $stmt->execute([':id' => $idEquipement]);

            $etat = $stmt->fetchColumn();

            if ($etat !== 'Disponible') {
                $erreurs[] = "Cet équipement n'existe pas ou n'est pas disponible.";
            }
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): int|false
    {
        $pdo = Database::connexion();

        try {
            $pdo->beginTransaction();

            // Vérifier la disponibilité et marquer l'équipement comme prêté.
            $stmt = $pdo->prepare(
                "UPDATE equipements
             SET etat = 'Prêté'
             WHERE id = :id AND etat = 'Disponible'"
            );

            $stmt->execute([
                ':id' => (int) $valeurs['equipement'],
            ]);

            if ($stmt->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            // Enregistrer le prêt.
            $stmt = $pdo->prepare(
                'INSERT INTO prets (
                equipement_id,
                emprunteur,
                email,
                date_sortie,
                date_retour_prevue,
                remarques
            ) VALUES (
                :equipement_id,
                :emprunteur,
                :email,
                :date_sortie,
                :date_retour_prevue,
                :remarques
            )'
            );

            $stmt->execute([
                ':equipement_id' => (int) $valeurs['equipement'],
                ':emprunteur' => $valeurs['emprunteur'],
                ':email' => $valeurs['email'],
                ':date_sortie' => $valeurs['date_sortie'],
                ':date_retour_prevue' => $valeurs['date_retour'],
                ':remarques' => $valeurs['remarques'] !== ''
                    ? $valeurs['remarques']
                    : null,
            ]);

            $pdo->commit();

            // Retourner l'identifiant de l'équipement.
            return (int) $valeurs['equipement'];
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    public static function rendre(int $id): int|string
    {
        $pdo = Database::connexion();

        try {
            $pdo->beginTransaction();

            // Vérifier si le prêt existe.
            $stmt = $pdo->prepare("
            SELECT equipement_id
            FROM prets
            WHERE id = :id
        ");

            $stmt->execute([':id' => $id]);

            $pret = $stmt->fetch();

            if (!$pret) {
                $pdo->rollBack();
                return 'introuvable';
            }

            // Confirmer le retour du prêt.
            $stmt = $pdo->prepare("
            UPDATE prets
            SET date_retour_effective = :date_retour
            WHERE id = :id
            AND date_retour_effective IS NULL
        ");

            $stmt->execute([
                ':id' => $id,
                ':date_retour' => date('Y-m-d'),
            ]);

            if ($stmt->rowCount() !== 1) {
                $pdo->rollBack();
                return 'deja_retourne';
            }

            // Rendre l'équipement disponible.
            $stmt = $pdo->prepare("
            UPDATE equipements
            SET etat = 'Disponible'
            WHERE id = :id
            AND etat = 'Prêté'
        ");

            $stmt->execute([
                ':id' => $pret['equipement_id'],
            ]);

            if ($stmt->rowCount() !== 1) {
                $pdo->rollBack();
                return 'erreur_etat';
            }

            $pdo->commit();

            return (int) $pret['equipement_id'];
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    public static function enRetard(): array
    {
        $pdo = Database::connexion();

        $stmt = $pdo->prepare("
        SELECT
            prets.*,
            equipements.reference,
            equipements.designation
        FROM prets
        INNER JOIN equipements
            ON equipements.id = prets.equipement_id
        WHERE prets.date_retour_effective IS NULL
          AND prets.date_retour_prevue < :aujourdhui
        ORDER BY prets.date_retour_prevue ASC
    ");

        $stmt->execute([
            ':aujourdhui' => date('Y-m-d'),
        ]);

        return $stmt->fetchAll();
    }
}
