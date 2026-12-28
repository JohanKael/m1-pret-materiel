<main class="py-5 d-flex flex-column justify-content-center gap-4">

    <form action="<?= e(url('/equipements')) ?>" method="GET" class="mb-4">
        <div class="row g-2">
            <div class="col-md-8 col-lg-6">
                <input
                    type="search"
                    name="q"
                    class="form-control"
                    placeholder="Rechercher par désignation..."
                    value="<?= e($recherche ?? '') ?>">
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

                            <td class="py-2">
                                <?= e($eq['reference']) ?>
                            </td>

                            <td class="py-2">
                                <?= e($eq['designation']) ?>
                            </td>

                            <td class="align-middle">
                                <p class="badge rounded-pill mb-0 <?= e(classe_etat($eq['etat'])) ?>">
                                    <?= e($eq['etat']) ?>
                                </p>
                            </td>

                            <td>
                                <a
                                    class="border border-primary p-1 rounded link-underline link-underline-opacity-0"
                                    href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">
                                    Voir
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>
    </div>

    <a href="<?= e(url('/prets/retards')) ?>">
        Liste des prêts en retard >
    </a>

</main>