
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($titre ?? 'Prêt de matériel') ?> | Prêt de matériel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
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
                            <a class="nav-link <?= chemin_courant() === '/' ? 'active' : '' ?>"
                               <?= chemin_courant() === '/' ? 'aria-current="page"' : '' ?>
                               href="<?= e(url('/')) ?>">
                                Accueil
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link <?= chemin_courant() === '/equipements' || str_starts_with(chemin_courant(), '/equipements/') ? 'active' : '' ?>"
                               <?= chemin_courant() === '/equipements' || str_starts_with(chemin_courant(), '/equipements/') ? 'aria-current="page"' : '' ?>
                               href="<?= e(url('/equipements')) ?>">
                                Équipements
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link <?= chemin_courant() === '/prets/nouveau' ? 'active' : '' ?>"
                               <?= chemin_courant() === '/prets/nouveau' ? 'aria-current="page"' : '' ?>
                               href="<?= e(url('/prets/nouveau')) ?>">
                                Nouveau prêt
                            </a>
                        </li>

                    </ul>
                </div>

            </div>
        </nav>
    </header>

    <?= $contenu ?? '' ?>

    <?php if ($message = recuperer_message()): ?>
        <div class="alert alert-success" role="alert">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <footer class="text-center text-secondary border-top mt-4 pt-3">
        <p class="mb-0 fs-6 fw-lighter">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
