<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail de l'entretien</title>
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css">
</head>
<body>
    <main class="container py-4" style="max-width: 760px;">
        <a class="btn btn-outline-secondary mb-4" href="/entretiens">← Retour aux entretiens</a>

        <?php if ($entretien === null): ?>
            <section class="border rounded p-3 mb-4">
                <h1 class="h3">Cette fiche n'existe pas.</h1>
                <p>Elle a peut-être été supprimée ou l'adresse est incorrecte.</p>
                <a class="btn btn-primary" href="/entretiens">Voir la liste</a>
            </section>
        <?php else: ?>
            <header class="mb-4">
                <p class="text-muted mb-1">Entretien #<?= (int) $entretien['id'] ?></p>
                <h1 class="mb-2"><?= htmlspecialchars($entretien['nom']) ?></h1>
                <p class="mb-0">Entretien prévu le <strong><?= htmlspecialchars($entretien['dateEntretien'] ?? '—') ?></strong></p>
            </header>

            <section class="border rounded p-3 mb-4" aria-labelledby="vehicle-title">
                <h2 id="vehicle-title" class="h4 mb-3">Véhicule</h2>
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Nom</dt>
                    <dd class="col-sm-8 fw-semibold"><?= htmlspecialchars($entretien['nom'] ?? '—') ?></dd>
                    <dt class="col-sm-4 text-muted">Marque</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($entretien['marque'] ?? '—') ?></dd>
                    <dt class="col-sm-4 text-muted">Catégorie</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($entretien['categorie'] ?? '—') ?></dd>
                </dl>
            </section>

            <section class="border rounded p-3 mb-4" aria-labelledby="maintenance-title">
                <h2 id="maintenance-title" class="h4 mb-3">Entretien</h2>
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Type d'entretien</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($entretien['type'] ?? '—') ?></dd>
                    <dt class="col-sm-4 text-muted">Date prévue</dt>
                    <dd class="col-sm-8"><?= htmlspecialchars($entretien['dateEntretien'] ?? '—') ?></dd>
                    <dt class="col-sm-4 text-muted">Statut</dt>
                    <dd class="col-sm-8"><span class="badge text-bg-secondary"><?= htmlspecialchars($entretien['statut'] ?? 'Non défini') ?></span></dd>
                </dl>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
