<?php
    require_once __DIR__ . '/inc/db.php';

    $pdo = connecter();

    // 1. Retrieve and validate the equipment ID
    $idEquipement = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    // 2. Check whether the ID is valid
    if ($idEquipement === false || $idEquipement === null || $idEquipement <= 0) {
        http_response_code(404);
        $erreur = "Équipement introuvable.";
    } else {

        // 3. Retrieve the equipment
        $stmt = $pdo->prepare("
            SELECT *
            FROM equipements
            WHERE id = :id
        ");

        $stmt->execute([
            'id' => $idEquipement
        ]);

        $equipement = $stmt->fetch();

        // 4. Check whether the equipment exists
        if (!$equipement) {
            http_response_code(404);
            $erreur = "Équipement introuvable.";
        } else {

            // 5. Retrieve its loan history
            $stmt = $pdo->prepare("
                SELECT *
                FROM prets
                WHERE equipement_id = :id
                ORDER BY date_sortie DESC, id DESC
            ");

            $stmt->execute([
                'id' => $idEquipement
            ]);

            $prets = $stmt->fetchAll();
        }
    }
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

</head>

<body class="px-5 py-3">

    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">

                <h1 class="navbar-brand fw-bold">
                    Prêt de matériel
                </h1>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                    aria-controls="navbarContent" aria-expanded="false" aria-label="Afficher la navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarContent">
                    <ul class="navbar-nav ms-auto">

                        <li class="nav-item">
                            <a class="nav-link" href="index.php">
                                Accueil
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="liste.php">
                                Équipements
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="formulaire.php">
                                Nouveau prêt
                            </a>
                        </li>

                    </ul>
                </div>

            </div>
        </nav>
    </header>

    <main class="py-5 d-flex flex-column justify-content-center row-gap-5">

        <a href="liste.php" class="link-underline link-underline-opacity-0">← Retour à la liste</a>

        <?php if (isset($erreur)): ?>

            <div class="alert alert-danger" role="alert">
                <?= e($erreur) ?>
            </div>

        <?php else: ?>

            <div class="rounded-4 bg-light p-4">

                <div class="d-flex gap-3 align-items-center">

                    <p class="mb-0"><?= e($equipement['reference']) ?></p>
                    <p class="mb-0">•</p>
                    <p class="mb-0"><?= e($equipement['designation']) ?></p>

                    <?php
                        $classeEtat = match ($equipement['etat']) {
                            'Disponible' => 'text-bg-success',
                            'Prêté' => 'text-bg-warning',
                            'En panne' => 'text-bg-danger',
                            default => 'text-bg-secondary'
                        };
                    ?>

                    <span class="badge rounded-pill <?= $classeEtat ?>">
                        <?= e($equipement['etat']) ?>
                    </span>

                </div>

                <?php if ($equipement['etat'] === 'Disponible'): ?>

                    <a
                        class="btn btn-primary mt-3"
                        href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>"
                    >
                        Emprunter
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

        <?php if (!isset($erreur)): ?>

            <div class="d-flex gap-3 flex-column">

                <h2>Historique des prêts</h2>

                <?php if (empty($prets)): ?>

                    <p class="text-secondary">
                        Aucun prêt enregistré pour cet équipement.
                    </p>

                <?php else: ?>

                    <ul>
                        <?php foreach ($prets as $pret): ?>

                            <li class="mb-2">

                                <?= e($pret['emprunteur']) ?>

                                • Sortie :
                                <?= (new DateTimeImmutable($pret['date_sortie']))->format('d/m/Y') ?>

                                • Retour prévu :
                                <?= (new DateTimeImmutable($pret['date_retour_prevue']))->format('d/m/Y') ?>

                                <?php if (!empty($pret['date_retour_effective'])): ?>

                                    • Retour effectif :
                                    <?= (new DateTimeImmutable($pret['date_retour_effective']))->format('d/m/Y') ?>

                                <?php endif; ?>

                            </li>

                        <?php endforeach; ?>
                    </ul>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </main>

    <footer class="text-center text-secondary border-top mt-4 pt-3">
        <p class="mb-0 fs-6 fw-lighter">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>