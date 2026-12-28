<main class="py-5 d-flex flex-column justify-content-center">

    <h2 class="mb-3">Nouveau prêt</h2>

    <form action="<?= e(url('/prets/nouveau')) ?>" method="POST">

        <div class="mb-3">
            <label class="form-label" for="emprunteur">
                Nom de l'emprunteur
            </label>

            <input
                class="form-control"
                type="text"
                id="emprunteur"
                name="emprunteur"
                value="<?= e($valeurs['emprunteur'] ?? '') ?>"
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
                value="<?= e($valeurs['email'] ?? '') ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label" for="equipement">
                Équipement
            </label>

            <?php if (empty($equipements)): ?>

                <input
                    class="form-control"
                    type="text"
                    disabled
                    placeholder="Aucun équipement disponible"
                >

            <?php else: ?>

                <select
                    class="form-select"
                    id="equipement"
                    name="equipement"
                    required
                >
                    <option value="">Sélectionner un équipement</option>

                    <?php foreach ($equipements as $eq): ?>

                        <option
                            value="<?= (int) $eq['id'] ?>"
                            <?= (int) ($valeurs['equipement'] ?? 0) === (int) $eq['id'] ? 'selected' : '' ?>
                        >
                            <?= e($eq['designation']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            <?php endif; ?>
        </div>

        <div class="row">

            <div class="col-12 col-md-6 mb-3">
                <label class="form-label" for="date_sortie">
                    Date de sortie
                </label>

                <input
                    class="form-control"
                    type="date"
                    id="date_sortie"
                    name="date_sortie"
                    value="<?= e($valeurs['date_sortie'] ?? '') ?>"
                    required
                >
            </div>

            <div class="col-12 col-md-6 mb-3">
                <label class="form-label" for="date_retour">
                    Retour prévu
                </label>

                <input
                    class="form-control"
                    type="date"
                    id="date_retour"
                    name="date_retour"
                    value="<?= e($valeurs['date_retour'] ?? '') ?>"
                    required
                >
            </div>

        </div>

        <div class="mb-3">
            <label class="form-label" for="remarques">
                Remarques
            </label>

            <textarea
                id="remarques"
                name="remarques"
                rows="3"
                class="form-control"
            ><?= e($valeurs['remarques'] ?? '') ?></textarea>
        </div>

        <div class="d-grid gap-2">

            <button
                class="btn btn-primary"
                type="submit"
                <?= empty($equipements) ? 'disabled' : '' ?>
            >
                Enregistrer le prêt
            </button>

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