
<?php
    require_once __DIR__ . '/inc/db.php';

    $pdo = connecter();


    $erreurs = [];
    $idEquipement = filter_input(INPUT_GET, 'equipement', FILTER_VALIDATE_INT);
    $idSelection = $idEquipement;
    

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $emprunteur = trim($_POST['emprunteur'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $idEquipement = filter_input(INPUT_POST, 'equipement', FILTER_VALIDATE_INT);
        $dateSortie = $_POST['date_sortie'] ?? '';
        $dateRetour = $_POST['date_retour'] ?? '';
        $remarques = trim($_POST['remarques'] ?? '');

        $idSelection = $idEquipement;

        if ($emprunteur === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail est invalide.";
        }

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

        if ($dateSortieValide && $dateRetourValide && $dateRetourObj < $dateSortieObj) {
            $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
        }

        if ($idEquipement === false || $idEquipement === null || $idEquipement <= 0) {
            $erreurs[] = "Veuillez sélectionner un équipement valide.";
        }

        if (empty($erreurs)) {

            try {
                $pdo->beginTransaction();

                $stmt = $pdo->prepare("
                    UPDATE equipements
                    SET etat = 'Prêté'
                    WHERE id = :id AND etat = 'Disponible'
                ");

                $stmt->execute([
                    'id' => $idEquipement
                ]);

                if ($stmt->rowCount() !== 1) {
                    $pdo->rollBack();

                    $erreurs[] = "Cet équipement n'existe pas ou n'est plus disponible.";

                } else {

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

                    header('Location: detail.php?id=' . $idEquipement);
                    exit;
                }

            } catch (PDOException $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $erreurs[] = "Une erreur est survenue lors de l'enregistrement du prêt.";
            }
        }
    }

    $equipements = $pdo->query("
        SELECT *
        FROM equipements
        WHERE etat = 'Disponible'
        ORDER BY reference
    ")->fetchAll();

    $titre = 'Nouveau prêt';
    $pageActive = 'prets';

    require __DIR__ . '/inc/header.php';
?>

<main class="py-5 d-flex flex-column justify-content-center">

    <h2 class="mb-3">Nouveau prêt</h2>

    <form action="formulaire.php" method="POST">

        <div class="mb-3">
            <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
            <input
                class="form-control"
                type="text"
                id="emprunteur"
                name="emprunteur"
                value="<?= e($_POST['emprunteur'] ?? '') ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label" for="email">E-mail</label>
            <input
                class="form-control"
                type="email"
                id="email"
                name="email"
                value="<?= e($_POST['email'] ?? '') ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label" for="equipement">Équipement</label>

            <?php if (empty($equipements)): ?>

                <input
                    class="form-control"
                    type="text"
                    disabled
                    placeholder="Aucun équipement disponible"
                >

            <?php else: ?>

                <select class="form-select" id="equipement" name="equipement" required>
                    <?php foreach ($equipements as $eq): ?>
                        <option
                            value="<?= (int) $eq['id'] ?>"
                            <?= $idSelection === (int) $eq['id'] ? 'selected' : '' ?>
                        >
                            <?= e($eq['designation']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

            <?php endif; ?>
        </div>

        <div class="row">
            <div class="col-12 col-md-6 mb-3">
                <label class="form-label" for="date_sortie">Date de sortie</label>
                <input
                    class="form-control"
                    type="date"
                    id="date_sortie"
                    name="date_sortie"
                    value="<?= e($_POST['date_sortie'] ?? '') ?>"
                    required
                >
            </div>

            <div class="col-12 col-md-6 mb-3">
                <label class="form-label" for="date_retour">Retour prévu</label>
                <input
                    class="form-control"
                    type="date"
                    id="date_retour"
                    name="date_retour"
                    value="<?= e($_POST['date_retour'] ?? '') ?>"
                    required
                >
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label" for="remarques">Remarques</label>
            <textarea
                id="remarques"
                name="remarques"
                rows="3"
                class="form-control"
            ><?= e($_POST['remarques'] ?? '') ?></textarea>
        </div>

        <div class="d-grid gap-2">
            <button class="btn btn-primary" type="submit">
                Enregistrer le prêt
            </button>
        </div>

    </form>

    <?php if (!empty($erreurs)): ?>
        <div class="mt-3 alert alert-danger" role="alert">
            <ul class="mb-0">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

</main>

<?php require_once __DIR__ . '/inc/footer.php'; ?>
