
<?php

/**
 * Affiche la page d'accueil.
 */
function action_accueil(): void
{
    $pdo = connecter();

    $stmt = $pdo->query("
        SELECT
            etat,
            COUNT(etat) AS nombre_par_etat
        FROM equipements
        GROUP BY etat
    ");

    $resultats = $stmt->fetchAll();

    vue('accueil', [
        'resultats' => $resultats,
    ], 'Accueil');
}


/**
 * Affiche la liste des équipements.
 */
function action_liste(): void
{
    $pdo = connecter();

    $q = trim($_GET['q'] ?? '');

    $sql = "SELECT * FROM equipements";

    if ($q !== '') {
        $sql .= " WHERE designation LIKE :q";
    }

    $sql .= " ORDER BY designation ASC";

    $stmt = $pdo->prepare($sql);

    if ($q !== '') {
        $stmt->execute(['q' => '%' . $q . '%']);
    } else {
        $stmt->execute();
    }

    $equipements = $stmt->fetchAll();

    vue('equipements/liste', [
        'equipements' => $equipements,
        'q' => $q,
    ], 'Liste des équipements');
}



/**
 * Affiche les détails d'un équipement et son historique de prêts.
 */
function action_detail(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare("
        SELECT *
        FROM equipements
        WHERE id = :id
    ");

    $stmt->execute([
        'id' => $id,
    ]);

    $equipement = $stmt->fetch();

    if (!$equipement) {
        erreur(404, "Équipement introuvable.");
        return;
    }

    $stmt = $pdo->prepare("
        SELECT *
        FROM prets
        WHERE equipement_id = :id
        ORDER BY date_sortie DESC, id DESC
    ");

    $stmt->execute([
        'id' => $id,
    ]);

    $prets = $stmt->fetchAll();

    vue('equipements/detail', [
        'equipement' => $equipement,
        'prets' => $prets,
    ], 'Détail de l\'équipement');
}



/**
 * Affiche le formulaire de nouveau prêt.
 */
function action_formulaire(): void
{
    $pdo = connecter();

    $equipements = $pdo->query("
        SELECT *
        FROM equipements
        WHERE etat = 'Disponible'
        ORDER BY reference
    ")->fetchAll();

    $idEquipement = filter_var(
        $_GET['equipement'] ?? null,
        FILTER_VALIDATE_INT
    );

    $valeurs = [
        'emprunteur' => '',
        'email' => '',
        'equipement' => $idEquipement !== false ? $idEquipement : null,
        'date_sortie' => '',
        'date_retour' => '',
        'remarques' => '',
    ];

    vue('prets/formulaire', [
        'equipements' => $equipements,
        'valeurs' => $valeurs,
        'erreurs' => [],
        'idSelection' => $valeurs['equipement'],
    ], 'Nouveau prêt');
}


/**
 * Valide et enregistre un nouveau prêt.
 */
function action_enregistrer(): void
{
    $pdo = connecter();

    // Récupération des données du formulaire.

    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $idEquipement = filter_var(
        $_POST['equipement'] ?? null,
        FILTER_VALIDATE_INT
    );
    $dateSortie = $_POST['date_sortie'] ?? '';
    $dateRetour = $_POST['date_retour'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');

    // Conservation des valeurs pour réafficher le formulaire.

    $valeurs = [
        'emprunteur' => $emprunteur,
        'email' => $email,
        'equipement' => $idEquipement !== false ? $idEquipement : null,
        'date_sortie' => $dateSortie,
        'date_retour' => $dateRetour,
        'remarques' => $remarques,
    ];

    $erreurs = [];

    // Validation de l'emprunteur.

    if ($emprunteur === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }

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
        $idEquipement === false
        || $idEquipement === null
        || $idEquipement <= 0
    ) {
        $erreurs[] = "Veuillez sélectionner un équipement valide.";
    }

    if (!empty($erreurs)) {
        $equipements = $pdo->query("
            SELECT *
            FROM equipements
            WHERE etat = 'Disponible'
            ORDER BY reference
        ")->fetchAll();

        vue('prets/formulaire', [
            'equipements' => $equipements,
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'idSelection' => $valeurs['equipement'],
        ], 'Nouveau prêt');

        return;
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            UPDATE equipements
            SET etat = 'Prêté'
            WHERE id = :id
            AND etat = 'Disponible'
        ");

        $stmt->execute([
            'id' => $idEquipement,
        ]);

        if ($stmt->rowCount() !== 1) {
            $pdo->rollBack();

            $erreurs[] = "Cet équipement n'existe pas ou n'est plus disponible.";

            $equipements = $pdo->query("
                SELECT *
                FROM equipements
                WHERE etat = 'Disponible'
                ORDER BY reference
            ")->fetchAll();

            vue('prets/formulaire', [
                'equipements' => $equipements,
                'valeurs' => $valeurs,
                'erreurs' => $erreurs,
                'idSelection' => $valeurs['equipement'],
            ], 'Nouveau prêt');

            return;
        }

        $stmt = $pdo->prepare("
            INSERT INTO prets (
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
            )
        ");

        $stmt->execute([
            'equipement_id' => $idEquipement,
            'emprunteur' => $emprunteur,
            'email' => $email,
            'date_sortie' => $dateSortie,
            'date_retour_prevue' => $dateRetour,
            'remarques' => $remarques !== '' ? $remarques : null,
        ]);

        $pdo->commit();

        definir_message('Prêt enregistré avec succès.');

        rediriger('/equipements/' . $idEquipement);

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        erreur(
            500,
            "Une erreur est survenue lors de l'enregistrement du prêt."
        );
    }
}


/**
 * Enregistre le retour d'un équipement.
 */
function action_retour(int $id): void
{
    $pdo = connecter();

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            UPDATE prets
            SET date_retour_effective = :date_retour
            WHERE id = :id
            AND date_retour_effective IS NULL
        ");

        $stmt->execute([
            'id' => $id,
            'date_retour' => date('Y-m-d'),
        ]);

        if ($stmt->rowCount() !== 1) {

            $pdo->rollBack();

            $stmt = $pdo->prepare("
                SELECT id
                FROM prets
                WHERE id = :id
            ");

            $stmt->execute(['id' => $id]);

            if (!$stmt->fetch()) {
                erreur(404, "Le prêt demandé est introuvable.");
            } else {
                erreur(409, "Ce prêt a déjà été retourné.");
            }

            return;
        }

        $stmt = $pdo->prepare("
            SELECT equipement_id
            FROM prets
            WHERE id = :id
        ");

        $stmt->execute(['id' => $id]);

        $pret = $stmt->fetch();

        $stmt = $pdo->prepare("
            UPDATE equipements
            SET etat = 'Disponible'
            WHERE id = :id
            AND etat = 'Prêté'
        ");

        $stmt->execute([
            'id' => $pret['equipement_id'],
        ]);

        if ($stmt->rowCount() !== 1) {
            $pdo->rollBack();

            erreur(
                409,
                "Impossible de mettre à jour l'état de cet équipement."
            );

            return;
        }

        $pdo->commit();

        definir_message('Retour enregistré avec succès.');

        rediriger('/equipements/' . $pret['equipement_id']);

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        erreur(
            500,
            "Une erreur est survenue lors du retour de l'équipement."
        );
    }
}
