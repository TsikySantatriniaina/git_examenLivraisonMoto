<?php use app\utils\Format as F; ?>
<h1>Salaire journalier des livreurs</h1>

<form method="get" action="/salaires" class="filtre">
    <label>Jour <input type="date" name="date" value="<?= F::e($jour ?? '') ?>"></label>
    <button type="submit" class="btn">Filtrer</button>
    <a href="/salaires">Tout afficher</a>
</form>

<p class="note">Versement = total des recettes de la moto pour la journée. Le livreur touche le taux « haut » si le versement
    atteint le versement minimum de la moto, sinon le taux « bas » (valeurs en vigueur ce jour-là).</p>

<div class="table-wrap">
<table>
    <thead>
        <tr><th>Jour</th><th>Livreur</th><th>Moto</th><th class="num">Versement</th>
            <th class="num">Versement minimum</th><th class="num">Taux appliqué</th><th class="num">Salaire</th></tr>
    </thead>
    <tbody>
    <?php foreach ($lignes as $r) { ?>
        <tr>
            <td><?= F::date($r['jour']) ?></td>
            <td><?= F::e($r['livreur']) ?></td>
            <td><?= F::e($r['moto']) ?></td>
            <td class="num"><?= F::ar($r['versement']) ?></td>
            <td class="num"><?= F::ar($r['versement_min']) ?></td>
            <td class="num"><?= F::nombre($r['taux']) ?> %</td>
            <td class="num"><strong><?= F::ar($r['salaire']) ?></strong></td>
        </tr>
    <?php } ?>
    <?php if (!$lignes) { ?><tr><td colspan="7" class="vide">Aucune donnée.</td></tr><?php } ?>
    </tbody>
</table>
</div>
