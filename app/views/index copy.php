<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Livraison - Accueil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="<?= BASE_URL ?>/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #cfcfcfff;">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>/">Livraison</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="<?= BASE_URL ?>/">Insertion</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/listeStatus">Liste par status</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/benefice">Benefices</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Formulaire de livraison</h4>
                </div>

                <div class="card-body">

                    <form action="<?= BASE_URL ?>/insert" method="post">

                        <!-- Chauffeur -->
                        <div class="mb-3">
                            <label class="form-label">Chauffeur</label>
                            <select name="chauffeur" class="form-select" required>
                                <?php foreach ($listeLivreurs as $l) { ?>
                                    <option value="<?= $l['idlivreur'] ?>">
                                        <?= $l['nom'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- Véhicule -->
                        <div class="mb-3">
                            <label class="form-label">Véhicule</label>
                            <select name="vehicule" class="form-select" required>
                                <?php foreach ($listeVehicules as $l) { ?>
                                    <option value="<?= $l['idvehicule'] ?>">
                                        <?= $l['nom'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- Colis -->
                        <div class="mb-3">
                            <label class="form-label">Colis</label>
                            <select name="colis" class="form-select" required>
                                <?php foreach ($listeColis as $l) { ?>
                                    <option value="<?= $l['idcolis'] ?>">
                                        <?= $l['nom'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="statue" class="form-select" required>
                                <?php foreach ($listeStatues as $l) { ?>
                                    <option value="<?= $l['idstatus'] ?>">
                                        <?= $l['etat'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- Zone -->
                        <div class="mb-3">
                            <label class="form-label">Adresse d’arrivée</label>
                            <select name="zone" class="form-select" required>
                                <?php foreach ($listeZone as $l) { ?>
                                    <option value="<?= $l['idzone'] ?>">
                                        <?= $l['lieu'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- Départ -->
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">Date de départ</label>
                                <input type="date" name="depart" class="form-control" required>
                            </div>
                            <div class="col">
                                <label class="form-label">Heure de départ</label>
                                <input type="time" name="heure_depart" class="form-control" required>
                            </div>
                        </div>

                        <!-- Arrivée -->
                        <div class="row mb-4">
                            <div class="col">
                                <label class="form-label">Date d’arrivée</label>
                                <input type="date" name="arrivee" default="01-01-2025" class="form-control" required>
                            </div>
                            <div class="col">
                                <label class="form-label">Heure d’arrivée</label>
                                <input type="time" name="heure_arrivee" class="form-control" required>
                            </div>
                        </div>

                        <!-- Coup de revient-->
                         <p>Coup de revient<input type="number" name="revient" value="0"></p>
                        
                        <!-- Chiffre d'affaire-->
                        <p>Chiffre d'affaire<input type="number" name="affaire" value="0"></p>

                        <!-- Bouton -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">
                                Enregistrer la livraison
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="<?= BASE_URL ?>/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
