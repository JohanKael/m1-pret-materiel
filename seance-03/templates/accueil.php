<?php

    require __DIR__ . '/inc/db.php';

    $pdo=connecter(); 

    $stmt = $pdo->prepare("
        SELECT 
            etat,
            count(etat) as nombre_par_etat 
        FROM 
            equipements 
        GROUP BY etat;
    ");
    
    $stmt->execute();

    $resultats = $stmt->fetchAll();
?>

    <?php

        $titre = 'Accueil';
        $pageActive = 'accueil';

        require __DIR__ . '/inc/header.php';

    ?>

    <main class="py-5 d-flex flex-column justify-content-center">
        <h1>Le nombre d'équipements par état</h1>

        <div class="d-flex flex-column gap-3 mt-3">

            <?php foreach ($resultats as $etat): ?>

                <div class="d-flex align-items-center gap-2">

                    <p class="badge rounded-pill mb-0
                        <?php if ($etat['etat'] === 'Disponible'): ?>
                            text-bg-success
                        <?php elseif ($etat['etat'] === 'En panne'): ?>
                            text-bg-danger
                        <?php elseif ($etat['etat'] === 'Prêté'): ?>
                            text-bg-warning
                        <?php endif; ?>
                    ">
                        <?= e($etat['etat']) ?>
                    </p>

                    <p class="mb-0 fw-bold">
                        <?= e($etat['nombre_par_etat']) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>
    </main>

    <?php require_once __DIR__ . '/inc/footer.php'; ?>