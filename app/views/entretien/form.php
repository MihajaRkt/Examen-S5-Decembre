<?php
$values = $values ?? [];
$errors = $errors ?? [];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planifier un entretien</title>
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css">
</head>

<body>
    <main class="container py-4" style="max-width: 760px;">
        <h1 class="mb-4">Planifier un entretien</h1>

        <?php if (isset($errors['_global'])): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($errors['_global']) ?></div>
        <?php endif; ?>

        <form action="/entretiens" method="post">
            <fieldset class="border rounded p-3 mb-4">
                <legend class="float-none w-auto px-2 fs-4">Véhicule</legend>

                <div class="mb-3">
                    <label for="nom" class="form-label">Matricule du véhicule</label>
                    <input type="text" class="form-control <?= isset($errors['nom']) ? 'is-invalid' : '' ?>" id="nom" name="nom" value="<?= htmlspecialchars($values['nom'] ?? '') ?>" required>
                    <?php if (isset($errors['nom'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['nom']) ?></div><?php endif; ?>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="marque" class="form-label">Marque</label>
                        <select class="form-select <?= isset($errors['marque']) ? 'is-invalid' : '' ?>" id="marque" name="marque" required>
                            <option value="">Choisir une marque</option>
                            <?php foreach ($marques as $marque): ?>
                                <option value="<?= (int) $marque['id'] ?>" <?= ($values['marque'] ?? '') == $marque['id'] ? 'selected' : '' ?>><?= htmlspecialchars($marque['libelle']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['marque'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['marque']) ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="categorie" class="form-label">Catégorie</label>
                        <select class="form-select <?= isset($errors['categorie']) ? 'is-invalid' : '' ?>" id="categorie" name="categorie" required>
                            <option value="">Choisir une catégorie</option>
                            <?php foreach ($categories as $categorie): ?>
                                <option value="<?= (int) $categorie['id'] ?>" <?= ($values['categorie'] ?? '') == $categorie['id'] ? 'selected' : '' ?>><?= htmlspecialchars($categorie['libelle']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['categorie'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['categorie']) ?></div><?php endif; ?>
                    </div>
                </div>
            </fieldset>

            <fieldset class="border rounded p-3 mb-4">
                <legend class="float-none w-auto px-2 fs-4">Entretien</legend>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="dateEntretien" class="form-label">Date d'entretien</label>
                        <input type="date" class="form-control <?= isset($errors['dateEntretien']) ? 'is-invalid' : '' ?>" id="dateEntretien" name="dateEntretien" value="<?= htmlspecialchars($values['dateEntretien'] ?? '') ?>" required>
                        <?php if (isset($errors['dateEntretien'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['dateEntretien']) ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="typeEntretien" class="form-label">Type d'entretien</label>
                        <select class="form-select <?= isset($errors['typeEntretien']) ? 'is-invalid' : '' ?>" id="typeEntretien" name="typeEntretien" required>
                            <option value="">Choisir un type</option>
                            <?php foreach ($types as $type): ?>
                                <option value="<?= (int) $type['id'] ?>" <?= ($values['typeEntretien'] ?? '') == $type['id'] ? 'selected' : '' ?>><?= htmlspecialchars($type['libelle']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['typeEntretien'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['typeEntretien']) ?></div><?php endif; ?>
                    </div>
                </div>
            </fieldset>

            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="/entretiens" class="btn btn-outline-secondary">Annuler</a>
        </form>
    </main>
</body>

</html>