<?php

define('RACINE', dirname(__DIR__));

define('DB_FILE', sys_get_temp_dir() . '/pret_test.sqlite');

require_once RACINE . '/config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Models\Equipement;
use App\Models\Pret;
use App\Core\Database;

$reussites = 0;
$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $reussites, $echecs;

    if ($condition) {
        echo "OK : $message\n";
        $reussites++;
    } else {
        echo "ÉCHEC : $message\n";
        $echecs++;
    }
}

try {
    // Connexion à la base de test et création des tables.
    $pdo = Database::connexion();

    $pdo->exec(file_get_contents(RACINE . '/schema.sql'));

    // 1 - Equipement tous sans recherche

    $equipements = Equipement::tous('');

    $condition = count($equipements) === 4;

    $message = $condition
        ? "tous() retourne tous les équipements."
        : "4 équipements attendus, " . count($equipements) . " obtenus.";

    verifier($condition, $message);


    // 2 - Equipement tous avec recherche

    $equipements = Equipement::tous('Vidéoprojecteur');

    $condition = count($equipements) === 1;

    $message = $condition
        ? "tous() filtre les équipements avec une recherche."
        : "1 équipement attendu, " . count($equipements) . " obtenu.";

    verifier($condition, $message);


    // 3 - Equipement trouver un ID existant

    $equipement = Equipement::trouver(1);

    $condition = $equipement !== false && $equipement !== null;

    $message = $condition
        ? "trouver() retrouve un équipement existant."
        : "Aucun équipement retrouvé pour l'identifiant 1.";

    verifier($condition, $message);


    // 4 - Equipement trouver un ID inexistant

    $equipement = Equipement::trouver(9999);

    $condition = $equipement === false || $equipement === null;

    $message = $condition
        ? "trouver() ne retrouve pas un équipement inexistant."
        : "Un équipement a été retrouvé avec l'identifiant 9999.";

    verifier($condition, $message);


    // 5 - Equipements disponibles

    $equipements = Equipement::disponibles();

    $condition = count($equipements) === 2;

    $message = $condition
        ? "disponibles() retourne uniquement les équipements disponibles."
        : "2 équipements disponibles attendus, " . count($equipements) . " obtenus.";

    verifier($condition, $message);


    // 6 - Validation avec un prêt valide

    $valeurs = [
        'emprunteur' => 'Jean',
        'email' => 'jean@gmail.com',
        'equipement' => 1,
        'date_sortie' => date('Y-m-d'),
        'date_retour' => date('Y-m-d', strtotime('+7 days')),
        'remarques' => 'Test automatique',
    ];

    $erreurs = Pret::valider($valeurs);

    $condition = empty($erreurs);

    $message = $condition
        ? "valider() accepte des données valides."
        : "Erreurs inattendues : " . implode(' ', $erreurs);

    verifier($condition, $message);


    // 7 - Email invalide

    $valeursInvalides = $valeurs;
    $valeursInvalides['email'] = 'email-invalide';

    $erreurs = Pret::valider($valeursInvalides);

    $condition = !empty($erreurs);

    $message = $condition
        ? "valider() refuse un e-mail invalide."
        : "Aucune erreur retournée pour l'e-mail invalide.";

    verifier($condition, $message);


    // 8 - Equipement déjà prêté

    $valeursOccupees = $valeurs;
    $valeursOccupees['equipement'] = 2;

    $erreurs = Pret::valider($valeursOccupees);

    $condition = !empty($erreurs);

    $message = $condition
        ? "valider() refuse un équipement déjà prêté."
        : "Aucune erreur retournée pour l'équipement déjà prêté.";

    verifier($condition, $message);


    // 9 - Enregistrement

    $idEquipement = Pret::enregistrer($valeurs);

    $stmt = $pdo->prepare("
        SELECT etat
        FROM equipements
        WHERE id = :id
    ");

    $stmt->execute([':id' => 1]);

    $etat = $stmt->fetchColumn();

    $condition = $idEquipement === 1 && $etat === 'Prêté';

    $message = $condition
        ? "enregistrer() crée le prêt et change l'état en Prêté."
        : "ID retourné : " . var_export($idEquipement, true)
        . " ; état obtenu : " . var_export($etat, true);

    verifier($condition, $message);


    // 10 - Rendre

    $stmt = $pdo->prepare("
        SELECT id
        FROM prets
        WHERE equipement_id = :id
        ORDER BY id DESC
        LIMIT 1
    ");

    $stmt->execute([':id' => 1]);

    $idPret = (int) $stmt->fetchColumn();

    $resultat = Pret::rendre($idPret);

    $stmt = $pdo->prepare("
        SELECT etat
        FROM equipements
        WHERE id = :id
    ");

    $stmt->execute([':id' => 1]);

    $etat = $stmt->fetchColumn();

    $condition = $resultat === 1 && $etat === 'Disponible';

    $message = $condition
        ? "rendre() confirme le retour et remet l'équipement à Disponible."
        : "Résultat retourné : " . var_export($resultat, true)
        . " ; état obtenu : " . var_export($etat, true);

    verifier($condition, $message);

    // Test de prêt en retard

    $pretsEnRetard = Pret::enRetard();

    $condition = count($pretsEnRetard) === 1
        && $pretsEnRetard[0]['emprunteur'] === 'Hery'
        && $pretsEnRetard[0]['date_retour_effective'] === null;

    $message = $condition
        ? "enRetard() retourne uniquement les prêts non rendus dont la date est dépassée."
        : "enRetard() ne retourne pas les prêts attendus.";

    verifier($condition, $message);
    
} catch (Throwable $e) {
    echo "ERREUR : " . $e->getMessage() . "\n";
    $echecs++;
} finally {
    if (isset($pdo)) {
        $pdo = null;
    }

    if (file_exists(DB_FILE)) {
        unlink(DB_FILE);
    }
}

// Résultat final.

echo "-----------------------------\n";
echo "Résultats des tests\n";
echo "Réussites : $reussites\n";
echo "Échecs    : $echecs\n";
echo "-----------------------------\n";

exit($echecs > 0 ? 1 : 0);
