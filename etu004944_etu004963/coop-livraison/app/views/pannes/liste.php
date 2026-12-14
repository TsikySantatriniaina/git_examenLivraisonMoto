<?php use app\utils\Format as F; ?>
<h1>Pannes des motos</h1>

<?php foreach ($erreurs as $err) { ?>
    <p class="alert"><?= F::e($err) ?></p>
<?php } ?>

<form method="post" action="/pannes" class="form">
    <h2>Noter une panne</h2>
    <label>Moto
        <select name="moto_id" required>
            <option value="">-- choisir --</option>
            <?php foreach ($motos as $m) { ?>
                <option value="<?= (int) $m['id'] ?>" <?= (($old['moto_id'] ?? 0) == $m['id']) ? 'selected' : '' ?>>
                    <?= F::e($m['immatriculation']) ?> (<?= F::e($m['modele']) ?>)</option>
            <?php } ?>
        </select>
    </label>
    <label>Début de la panne
        <input type="date" name="date_debut" value="<?= F::e($old['date_debut'] ?? '') ?>" required>
    </label>
    <label>Fin de la panne (vide si toujours en panne)
        <input type="date" name="date_fin" value="<?= F::e($old['date_fin'] ?? '') ?>">
    </label>
    <button type="submit" class="btn">Enregistrer</button>
</form>

<div class="table-wrap">
<table>
    <thead><tr><th>#</th><th>Moto</th><th>Début</th><th>Fin</th></tr></thead>
    <tbody>
    <?php foreach ($pannes as $p) { ?>
        <tr>
            <td><?= (int) $p['id'] ?></td>
            <td><?= F::e($p['moto']) ?></td>
            <td><?= F::date($p['date_debut']) ?></td>
            <td><?= $p['date_fin'] ? F::date($p['date_fin']) : '<em>en cours</em>' ?></td>
        </tr>
    <?php } ?>
    <?php if (!$pannes) { ?><tr><td colspan="4" class="vide">Aucune panne.</td></tr><?php } ?>
    </tbody>
</table>
</div>
