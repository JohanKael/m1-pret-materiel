<?php

namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        $sql = 'SELECT * FROM equipements';

        if ($recherche !== '') {
            $sql .= ' WHERE designation LIKE :recherche';
        }

        $sql .= ' ORDER BY reference ASC';

        $stmt = Database::connexion()->prepare($sql);

        if ($recherche !== '') {
            $stmt->execute([':recherche' => '%' . $recherche . '%']);
        } else {
            $stmt->execute();
        }

        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE etat = :etat');
        $stmt->execute([':etat' => 'Disponible']);
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare('SELECT COUNT(*) FROM equipements WHERE id = :id AND etat = :etat');
        $stmt->execute([':id' => $id, ':etat' => 'Disponible']);
        return (bool) $stmt->fetchColumn();
    }

    public static function decompte(): array
    {
        $sql = "
            SELECT etat, COUNT(e.id) AS nombre_etat
            FROM (
                SELECT 'Disponible' AS etat
                UNION ALL
                SELECT 'Prêté'
                UNION ALL
                SELECT 'En panne'
            ) AS etats
            LEFT JOIN equipements e ON e.etat = etats.etat
            GROUP BY etats.etat
        ";
        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
