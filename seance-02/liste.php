<?php
    require __DIR__ . '/inc/db.php';

    $pdo = connecter();
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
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


    <main class="py-5 d-flex flex-column justify-content-center">
        <h2 class="mb-3">Équipements</h2>
        <div class="table-responsive-xxl">
            <table class="table table-striped mb-0 table-borderless table-hover">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Désignation</th>
                        <th>État</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($equipements)): ?>

                        <tr class="align-middle">
                            <td colspan="4" class="py-2 text-center">
                                Aucun équipement
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($equipements as $eq): ?>

                            <tr class="align-middle">
                                <td class="py-2"><?= e($eq['reference']) ?></td>

                                <td class="py-2"><?= e($eq['designation']) ?></td>

                                <td class="align-middle">
                                    <p class="badge rounded-pill mb-0
                                            <?php if ($eq['etat'] === 'Disponible'): ?>
                                                text-bg-success
                                            <?php elseif ($eq['etat'] === 'En panne'): ?>
                                                text-bg-danger
                                            <?php elseif ($eq['etat'] === 'Prêté'): ?>
                                                text-bg-warning
                                            <?php endif; ?>
                                    ">
                                        <?= e($eq['etat']) ?>
                                    </p>
                                </td>

                                <td>
                                    <a
                                        class="border border-primary p-1 rounded link-underline link-underline-opacity-0"
                                        href="detail.php?id=<?= (int) $eq['id'] ?>"
                                    >
                                        Voir
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>
    </main>

    <footer class="text-center text-secondary border-top mt-4 pt-3">
        <p class="mb-0 fs-6 fw-lighter">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>