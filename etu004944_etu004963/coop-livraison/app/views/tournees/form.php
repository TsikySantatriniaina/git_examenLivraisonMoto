<?php use app\utils\Format as F; ?>
<h1>Nouvelle tournée</h1>

<?php foreach ($erreurs as $err) { ?>
    <p class="alert"><?= F::e($err) ?></p>
<?php } ?>

<form method="post" action="/tournees" class="form">
    <label>Moto
        <select name="moto_id" required>
            <option value="">-- choisir --</option>
            <?php foreach ($motos as $m) { ?>
                <option value="<?= (int) $m['id'] ?>" <?= (($old['moto_id'] ?? 0) == $m['id']) ? 'selected' : '' ?>>
                    <?= F::e($m['immatriculation']) ?> (<?= F::e($m['modele']) ?>)</option>
            <?php } ?>
        </select>
    </label>

    <label>Livreur
        <select name="livreur_id" required>
            <option value="">-- choisir --</option>
            <?php foreach ($livreurs as $l) { ?>
                <option value="<?= (int) $l['id'] ?>" <?= (($old['livreur_id'] ?? 0) == $l['id']) ? 'selected' : '' ?>>
                    <?= F::e($l['nom']) ?></option>
            <?php } ?>
        </select>
    </label>

    <label>Trajet (dépôt de départ → zone de livraison)
        <select name="trajet_id" required>
            <option value="">-- choisir --</option>
            <?php foreach ($trajets as $t) { ?>
                <option value="<?= (int) $t['id'] ?>" <?= (($old['trajet_id'] ?? 0) == $t['id']) ? 'selected' : '' ?>>
                    <?= F::e($t['depot']) ?> → <?= F::e($t['zone']) ?> (<?= F::nombre($t['distance_km']) ?> km)</option>
            <?php } ?>
        </select>
    </label>

    <label>Date et heure de début
        <input type="datetime-local" name="date_debut" value="<?= F::e($old['date_debut'] ?? '') ?>" required>
    </label>

    <label>Date et heure de fin
        <input type="datetime-local" name="date_fin" value="<?= F::e($old['date_fin'] ?? '') ?>" required>
    </label>

    <label>Montant de la recette (frais de livraison encaissés, en Ar)
        <input type="number" name="recette" min="0" step="any" value="<?= F::e($old['recette'] ?? '') ?>" required>
    </label>

    <label>Montant du carburant (en Ar)
        <input type="number" name="carburant" min="0" step="any" value="<?= F::e($old['carburant'] ?? '') ?>" required>
    </label>

    <button type="submit" class="btn">Enregistrer la tournée</button>
</form>
