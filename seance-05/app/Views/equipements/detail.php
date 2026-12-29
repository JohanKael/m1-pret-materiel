
<main class="py-5 d-flex flex-column justify-content-center row-gap-5">

    <a href="<?= e(url('/equipements')) ?>"
       class="link-underline link-underline-opacity-0">
        ← Retour à la liste
    </a>

    <div class="rounded-4 bg-light p-4">

        <div class="d-flex gap-3 align-items-center">

            <p class="mb-0"><?= e($equipement['reference']) ?></p>

            <p class="mb-0">•</p>

            <p class="mb-0"><?= e($equipement['designation']) ?></p>

            <span class="badge rounded-pill <?= e(classe_etat($equipement['etat'])) ?>">
                <?= e($equipement['etat']) ?>
            </span>

        </div>

        <?php if ($equipement['etat'] === 'Disponible'): ?>

            <a
                class="btn btn-primary mt-3"
                href="<?= e(url('/prets/nouveau?equipement=' . (int) $equipement['id'])) ?>"
            >
                Emprunter
            </a>

        <?php endif; ?>

    </div>

    <div class="d-flex gap-3 flex-column">

        <h2>Historique des prêts</h2>

        <?php if (empty($prets)): ?>

            <p class="text-secondary">
                Aucun prêt enregistré pour cet équipement.
            </p>

        <?php else: ?>

            <ul class="list-unstyled">

                <?php foreach ($prets as $pret): ?>

                    <li class="mb-3">

                        <div class="d-flex flex-wrap align-items-center gap-2">

                            <strong><?= e($pret['emprunteur']) ?></strong>

                            <span>• Sortie :</span>

                            <?= e((new DateTimeImmutable($pret['date_sortie']))->format('d/m/Y')) ?>

                            <span>• Retour prévu :</span>

                            <?= e((new DateTimeImmutable($pret['date_retour_prevue']))->format('d/m/Y')) ?>

                            <?php if (!empty($pret['date_retour_effective'])): ?>

                                <span>• Retour effectif :</span>

                                <?= e((new DateTimeImmutable($pret['date_retour_effective']))->format('d/m/Y')) ?>

                                <span class="badge rounded-pill text-bg-success">
                                    Retourné
                                </span>

                            <?php else: ?>

                                <span class="badge rounded-pill text-bg-warning">
                                    En cours
                                </span>

                                <form
                                    action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>"
                                    method="POST"
                                >
                                    <button type="submit" class="btn btn-success btn-sm">
                                        Confirmer le retour
                                    </button>
                                </form>

                            <?php endif; ?>

                        </div>

                    </li>

                <?php endforeach; ?>

            </ul>

        <?php endif; ?>

    </div>

</main>
