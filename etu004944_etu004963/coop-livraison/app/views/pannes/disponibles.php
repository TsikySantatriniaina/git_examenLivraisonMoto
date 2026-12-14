<?php use app\utils\Format as F; ?>
<h1>Motos disponibles</h1>

<form method="get" action="/disponibles" class="filtre">
    <label>Date <input type="date" name="date" value="<?= F::e($date) ?>" required></label>
    <button type="submit" class="btn">Afficher</button>
</form>

<p class="note">Motos qui ne sont pas en panne le <?= F::date($date) ?> :</p>

<div class="table-wrap">
<table>
    <thead><tr><th>Moto</th><th>Modèle</th></tr></thead>
    <tbody>
    <?php foreach ($motos as $m) { ?>
        <tr><td><?= F::e($m['immatriculation']) ?></td><td><?= F::e($m['modele']) ?></td></tr>
    <?php } ?>
    <?php if (!$motos) { ?><tr><td colspan="2" class="vide">Aucune moto disponible à cette date.</td></tr><?php } ?>
    </tbody>
</table>
</div>
