<?php use app\utils\Format as F; ?>
<h1>Tournées</h1>
<p><a class="btn" href="/tournees/nouveau">+ Nouvelle tournée</a></p>

<div class="table-wrap">
<table>
    <thead>
        <tr><th>#</th><th>Début</th><th>Fin</th><th>Moto</th><th>Livreur</th><th>Dépôt → Zone</th>
            <th class="num">Km</th><th class="num">Recette</th><th class="num">Carburant</th><th class="num">Bénéfice</th></tr>
    </thead>
    <tbody>
    <?php foreach ($tournees as $t) { ?>
        <tr>
            <td><?= (int) $t['id'] ?></td>
            <td><?= F::dateHeure($t['date_debut']) ?></td>
            <td><?= F::dateHeure($t['date_fin']) ?></td>
            <td><?= F::e($t['moto']) ?></td>
            <td><?= F::e($t['livreur']) ?></td>
            <td><?= F::e($t['depot']) ?> → <?= F::e($t['zone']) ?></td>
            <td class="num"><?= F::nombre($t['distance_km']) ?></td>
            <td class="num"><?= F::ar($t['recette']) ?></td>
            <td class="num"><?= F::ar($t['carburant']) ?></td>
            <td class="num"><?= F::ar($t['benefice']) ?></td>
        </tr>
    <?php } ?>
    <?php if (!$tournees) { ?><tr><td colspan="10" class="vide">Aucune tournée.</td></tr><?php } ?>
    </tbody>
</table>
</div>
