<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <title>Livraison - Accueil</title>
</head>

<body>
    <h1> Formulaire de livraison </h1>

    <form action="/insert" method="post">
        <p> Chauffeur
            <select name="chauffeur">
                <?php foreach ($listeLivreurs as $l) { ?>
                    <option value="<?= $l['idlivreur'] ?>"> <?= $l['nom'] ?> </option>
                <?php } ?>
            </select>
        </p>

        <p> Véhicules
            <select name="vehicule">
                <?php foreach ($listeVehicules as $l) { ?>
                    <option value="<?= $l['idvehicule'] ?>"> <?= $l['nom'] ?> </option>
                <?php } ?>
            </select>
        </p>
        <p> Colis
            <select name="colis">
                <?php foreach ($listeColis as $l) { ?>
                    <option value="<?= $l['idcolis'] ?>"> <?= $l['nom'] ?> </option>
                <?php } ?>
            </select>
        </p>
        <p> Statue
            <select name="statue">
                <?php foreach ($listeStatues as $l) { ?>
                    <option value="<?= $l['idstatus'] ?>"> <?= $l['etat'] ?> </option>
                <?php } ?>
            </select>
        </p>
        <p>Adresse d'arrivee
            <select name="zone">
                <?php foreach ($listeZone as $l) { ?>
                    <option value="<?= $l['idzone'] ?>"> <?= $l['lieu'] ?> </option>
                <?php } ?>
            </select>
        </p>
        <p>Depart <input type="date" name="depart"> <input type="time" name="heure_depart"></p>
        <p>Arrivee <input type="date" name="arrivee"> <input type="time" name="heure_arrivee"></p>
        <input type="submit" value="Soumettre">
    </form>

    <a href="/listeStatus">Liste livraison par statue</a>
</body>

</html>