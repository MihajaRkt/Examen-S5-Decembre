<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entretiens</title>
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css">
</head>

<body>
    <main class="container py-4" style="max-width: 760px;">
        <header class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <h1 class="mb-1">Entretiens</h1>
                <p class="text-muted mb-0">Suivez les opérations prévues pour chaque véhicule.</p>
            </div>
            <a class="btn btn-primary" href="/entretiens/form">Planifier un entretien</a>
        </header>

        <?php if (count($liste) === 0): ?>
            <section class="border rounded p-3 mb-4">
                <h2 class="h4">Aucun entretien planifié</h2>
                <p class="mb-3">Créez le premier entretien pour commencer le suivi.</p>
                <a class="btn btn-primary" href="/entretiens/form">Ajouter un entretien</a>
            </section>
        <?php else: ?>
            <section class="border rounded p-3 mb-4" aria-labelledby="maintenance-list-title">
                <h2 id="maintenance-list-title" class="h4 mb-3">Entretiens planifiés</h2>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Référence</th>
                                <th scope="col">Véhicule</th>
                                <th scope="col">Type</th>
                                <th scope="col">Statut</th>
                                <th scope="col">Date</th>
                                <th scope="col"><span class="visually-hidden">Action</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($liste as $e): ?>
                                <tr>
                                    <td>#<?= (int) $e['id'] ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($e['nom']) ?></td>
                                    <td><?= htmlspecialchars($e['type'] ?? 'Non défini') ?></td>
                                    <td><span class="badge text-bg-secondary"><?= htmlspecialchars($e['statut'] ?? 'Non défini') ?></span></td>
                                    <td><?= htmlspecialchars($e['dateEntretien'] ?? 'Non définie') ?></td>
                                    <td><a class="btn btn-sm btn-outline-primary" href="/entretiens/<?= (int) $e['id'] ?>">Détail</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
    </main>
</body>

</html>
