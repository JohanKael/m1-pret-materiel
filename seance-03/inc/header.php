
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($titre ?? 'Prêt de matériel') ?> | Prêt de matériel</title>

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
                            <a class="nav-link <?= $pageActive === 'accueil' ? 'active' : '' ?>"
                               <?= $pageActive === 'accueil' ? 'aria-current="page"' : '' ?>
                               href="accueil.php">
                                Accueil
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link <?= $pageActive === 'equipements' ? 'active' : '' ?>"
                               <?= $pageActive === 'equipements' ? 'aria-current="page"' : '' ?>
                               href="liste.php">
                                Équipements
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link <?= $pageActive === 'prets' ? 'active' : '' ?>"
                               <?= $pageActive === 'prets' ? 'aria-current="page"' : '' ?>
                               href="formulaire.php">
                                Nouveau prêt
                            </a>
                        </li>

                    </ul>
                </div>

            </div>
        </nav>
    </header>
