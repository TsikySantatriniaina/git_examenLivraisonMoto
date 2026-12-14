<?php use app\utils\Format as F; ?>
<h1>Tournées les plus rentables par jour</h1>

<form method="get" action="/rentables" class="filtre">
    <label>Afficher les <input type="number" name="top" min="1" value="<?= (int) $top ?>" style="width:5em"> meilleures tournées de chaque jour</label>
    <button type="submit" class="btn">Afficher</button>
</form>

<div class="table-wrap">
<table>
    <thead>
        <tr><th>Jour</th><th>Rang</th><th>Début</th><th>Moto</th><th>Livreur</th><th>Dépôt → Zone</th>
            <th class="num">Recette</th><th class="num">Carburant</th><th class="num">Bénéfice</th></tr>
    </thead>
    <tbody>
    <?php foreach ($lignes as $r) { ?>
        <tr class="<?= ((int) $r['rang'] === 1) ? 'top1' : '' ?>">
            <td><?= F::date($r['jour']) ?></td>
            <td><?= (int) $r['rang'] ?></td>
            <td><?= F::dateHeure($r['date_debut']) ?></td>
            <td><?= F::e($r['moto']) ?></td>
            <td><?= F::e($r['livreur']) ?></td>
            <td><?= F::e($r['depot']) ?> → <?= F::e($r['zone']) ?></td>
            <td class="num"><?= F::ar($r['recette']) ?></td>
            <td class="num"><?= F::ar($r['carburant']) ?></td>
            <td class="num"><strong><?= F::ar($r['benefice']) ?></strong></td>
        </tr>
    <?php } ?>
    <?php if (!$lignes) { ?><tr><td colspan="9" class="vide">Aucune donnée.</td></tr><?php } ?>
    </tbody>
</table>
</div>
