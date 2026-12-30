<main class="py-5 d-flex flex-column justify-content-center">

    <h2 class="mb-3">Prêts en retard</h2>

    <?php if (empty($prets)): ?>

        <div class="alert alert-success" role="alert">
            Aucun prêt en retard.
        </div>

    <?php else: ?>

        <div class="alert alert-danger" role="alert">
            <?= count($prets) ?> prêt(s) en retard.
        </div>

        <div class="table-responsive">

            <table class="table table-striped table-hover align-middle">

                <thead>
                    <tr>
                        <th>Équipement</th>
                        <th>Emprunteur</th>
                        <th>E-mail</th>
                        <th>Retour prévu</th>
                        <th>Date d'aujourd'hui</th>
                        <th>Statut</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($prets as $pret): ?>

                        <tr>

                            <td>
                                <?= e($pret['designation']) ?>
                            </td>

                            <td>
                                <?= e($pret['emprunteur']) ?>
                            </td>

                            <td>
                                <?= e($pret['email']) ?>
                            </td>

                            <td>
                                <?= e($pret['date_retour_prevue']) ?>
                            </td>

                            <td>
                                <?= e(date('Y-m-d')) ?>
                            </td>

                            <td>
                                <span class="badge text-bg-danger">
                                    En retard
                                </span>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

    <div class="d-grid gap-2 mt-3">

        <a
            href="<?= e(url('/equipements')) ?>"
            class="btn btn-primary"
        >
            Retour à la liste
        </a>

    </div>

</main>