<?php
    require_once __DIR__ . '/inc/db.php';

    $pdo=connecter();

    $idEquipement = filter_input(INPUT_GET, 'equipement', FILTER_VALIDATE_INT);

    $idSelection = filter_input(INPUT_POST, 'equipement', FILTER_VALIDATE_INT);

    if ($idSelection === null || $idSelection === false) {
        $idSelection = $idEquipement;
    }

    $erreurs = $erreurs ?? [];

    $equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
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
        <h2 class="mb-3">Nouveau prêt</h2>
        <form action="formulaire-pret.php" method="POST">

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
                <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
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

    <footer class="text-center text-secondary border-top mt-4 pt-3">
        <p class="mb-0 fs-6 fw-lighter">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>