<?php use app\utils\Format as F; ?>
<h1>Taux de pannes par mois</h1>

<form method="get" action="/taux-pannes" class="filtre">
    <label>Mois <input type="month" name="mois" value="<?= F::e($mois) ?>" required></label>
    <button type="submit" class="btn">Afficher</button>
</form>

<p class="note">Une moto doit travailler <?= (int) $jours ?> jours par mois :
    taux = jours de panne dans le mois ÷ <?= (int) $jours ?> × 100 (plafonné à 100 %).</p>

<div class="table-wrap">
<table>
    <thead><tr><th>Moto</th><th>Modèle</th><th class="num">Jours de panne</th><th class="num">Taux de pannes</th></tr></thead>
    <tbody>
    <?php foreach ($lignes as $r) { ?>
        <tr>
            <td><?= F::e($r['immatriculation']) ?></td>
            <td><?= F::e($r['modele']) ?></td>
            <td class="num"><?= (int) $r['jours_panne'] ?></td>
            <td class="num"><strong><?= F::nombre($r['taux']) ?> %</strong></td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>
