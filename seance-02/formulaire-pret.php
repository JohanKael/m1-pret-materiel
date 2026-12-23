<?php
require_once __DIR__ . '/inc/db.php';

$pdo = connecter();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulaire.php');
    exit;
}

// Récupération des données
$emprunteur = trim($_POST['emprunteur'] ?? '');
$email = trim($_POST['email'] ?? '');
$idEquipement = filter_input(INPUT_POST, 'equipement', FILTER_VALIDATE_INT);
$dateSortie = $_POST['date_sortie'] ?? '';
$dateRetour = $_POST['date_retour'] ?? '';
$remarques = trim($_POST['remarques'] ?? '');

$erreurs = [];

// 1. Nom obligatoire
if ($emprunteur === '') {
    $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
}

// 2. E-mail valide
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = "L'adresse e-mail est invalide.";
}

// 3. Dates obligatoires et valides
$dateSortieObj = DateTimeImmutable::createFromFormat('!Y-m-d', $dateSortie);
$dateRetourObj = DateTimeImmutable::createFromFormat('!Y-m-d', $dateRetour);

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

// 4. Retour prévu non antérieur à la sortie
if ($dateSortieValide && $dateRetourValide && $dateRetourObj < $dateSortieObj) {
    $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
}

// 5. Identifiant de l'équipement valide
if ($idEquipement === false || $idEquipement === null || $idEquipement <= 0) {
    $erreurs[] = "Veuillez sélectionner un équipement valide.";
}

// En cas d'erreurs de validation, retour au formulaire
if (!empty($erreurs)) {
    require __DIR__ . '/formulaire.php';
    exit;
}

// 6. Enregistrement dans une seule transaction
try {
    $pdo->beginTransaction();

    // Vérifier et réserver l'équipement en une seule requête
    $stmt = $pdo->prepare("
        UPDATE equipements
        SET etat = 'Prêté'
        WHERE id = :id AND etat = 'Disponible'
    ");

    $stmt->execute([
        'id' => $idEquipement
    ]);

    // Aucun équipement disponible correspondant
    if ($stmt->rowCount() !== 1) {
        $pdo->rollBack();

        $erreurs[] = "Cet équipement n'existe pas ou n'est plus disponible.";

        require __DIR__ . '/formulaire.php';
        exit;
    }

    // Enregistrer le prêt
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
        'remarques' => $remarques !== '' ? $remarques : null
    ]);

    $pdo->commit();

    // Redirection après succès
    header('Location: detail.php?id=' . $idEquipement);
    exit;

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $erreurs[] = "Une erreur est survenue lors de l'enregistrement du prêt.";

    require __DIR__ . '/formulaire.php';
    exit;
}