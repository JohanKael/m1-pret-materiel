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

    <?php

        $titre = 'Détail de l\'équipement';
        $pageActive = 'equipements';

        require __DIR__ . '/inc/header.php';

    ?>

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

    <?php require_once __DIR__ . '/inc/footer.php'; ?>