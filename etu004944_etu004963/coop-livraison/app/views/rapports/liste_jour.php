<?php use app\utils\Format as F; ?>
<h1>Liste par jour des motos et du livreur</h1>

<form method="get" action="/liste-jour" class="filtre">
    <label>Jour <input type="date" name="date" value="<?= F::e($jour ?? '') ?>"></label>
    <button type="submit" class="btn">Filtrer</button>
    <a href="/liste-jour">Tout afficher</a>
</form>

<div class="table-wrap">
<table>
    <thead>
        <tr><th>Jour</th><th>Moto</th><th>Livreur</th>
            <th class="num">Kilomètres effectués</th><th class="num">Montant recette</th><th class="num">Montant carburant</th></tr>
    </thead>
    <tbody>
    <?php foreach ($lignes as $r) { ?>
        <tr>
            <td><?= F::date($r['jour']) ?></td>
            <td><?= F::e($r['moto']) ?></td>
            <td><?= F::e($r['livreur']) ?></td>
            <td class="num"><?= F::nombre($r['km']) ?> km</td>
            <td class="num"><?= F::ar($r['recette']) ?></td>
            <td class="num"><?= F::ar($r['carburant']) ?></td>
        </tr>
    <?php } ?>
    <?php if (!$lignes) { ?><tr><td colspan="6" class="vide">Aucune donnée.</td></tr><?php } ?>
    </tbody>
</table>
</div>
