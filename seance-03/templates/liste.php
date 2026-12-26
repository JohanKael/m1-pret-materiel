<?php

    require __DIR__ . '/inc/db.php';

    $pdo = connecter();

    $q = $_GET['q'] ?? '';

    $sql = "SELECT * FROM equipements";

    if ($q !== '') {
        $sql .= " WHERE designation = :q";
    }

    $sql .= " ORDER BY designation ASC";

    $stmt = $pdo->prepare($sql);

    if ($q !== '') {
        $stmt->execute(['q' => $q]);
    } else {
        $stmt->execute();
    }

    $equipements = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

    <?php

        $titre = 'Liste des équipements';
        $pageActive = 'equipements';

        require __DIR__ . '/inc/header.php';

    ?>

    <main class="py-5 d-flex flex-column justify-content-center gap-4">
        
        <form action="liste.php" method="GET" class="mb-4">
            <div class="row g-2">
                <div class="col-md-8 col-lg-6">
                    <input
                        type="search"
                        name="q"
                        class="form-control"
                        placeholder="Rechercher par désignation..."
                        value="<?= htmlspecialchars($q) ?>"
                    >
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        Rechercher
                    </button>
                </div>
            </div>
        </form>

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

    <?php require_once __DIR__ . '/inc/footer.php'; ?>