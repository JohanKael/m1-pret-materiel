<!-- Test Docker -->

<main class="py-5 d-flex flex-column justify-content-center">
    <h1>Le nombre d'équipements par état</h1>

    <div class="d-flex flex-column gap-3 mt-3">

        <?php foreach (($statistiques ?? []) as $etat): ?>

            <div class="d-flex align-items-center gap-2">

                <p class="badge rounded-pill mb-0 <?= e(classe_etat($etat['etat'])) ?>">
                    <?= e($etat['etat']) ?>
                </p>

                <p class="mb-0 fw-bold">
                    <?= e((string) $etat['nombre_etat']) ?>
                </p>

            </div>

        <?php endforeach; ?>

    </div>
</main>