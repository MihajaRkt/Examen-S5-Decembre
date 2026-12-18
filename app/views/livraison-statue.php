<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livraisons</title>
</head>

<body>

    <h1>Liste des livraisons</h1>

    <?php foreach ($lstatue as $s) { ?>
        <a href="#status<?= $s['idstatus'] ?>"><?= $s['etat'] ?></a> |
    <?php } ?>
    <hr>

    <?php foreach ($lstatue as $s) { ?>

        <h2 id="status<?= $s['idstatus'] ?>">
            <?= $s['etat'] ?>
        </h2>

        <table border="1" cellpadding="5">
            <tr>
                <th>Livreur</th>
                <th>Véhicule</th>
                <th>Colis</th>
                <th>Zone départ</th>
                <th>Zone arrivée</th>
                <th>Départ</th>
                <th>Arrivée</th>
            </tr>

            <?php foreach ($livraisons as $liv) {
                if ($liv['idstatus'] == $s['idstatus']) { ?>
                    <tr>
                        <td><?= $liv['livreur'] ?></td>
                        <td><?= $liv['vehicule'] ?></td>
                        <td><?= $liv['colis'] ?></td>
                        <td>Entrepot</td>
                        <td><?= $liv['zoneArrivee'] ?></td>
                        <td><?= $liv['depart'] ?></td>
                        <td><?= $liv['arrivee'] ?></td>
                    </tr>
                <?php }
            } ?>

        </table>

        <a href="#top">⬆ Haut</a>
        <hr>

    <?php } ?>

</body>

</html>