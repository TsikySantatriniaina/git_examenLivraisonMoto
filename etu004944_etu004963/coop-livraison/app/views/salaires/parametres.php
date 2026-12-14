<?php use app\utils\Format as F; ?>
<h1>Paramètres de salaire</h1>

<?php foreach ($erreurs as $err) { ?>
    <p class="alert"><?= F::e($err) ?></p>
<?php } ?>

<p class="note">Chaque modification est enregistrée avec sa <strong>date d'effet</strong> : elle ne s'applique qu'à partir de cette date,
    les salaires des jours précédents restent donc inchangés.</p>

<section class="deux-colonnes">
<div>
    <form method="post" action="/parametres/taux" class="form">
        <h2>Pourcentages de salaire</h2>
        <label>Taux si versement ≥ minimum (%)
            <input type="number" name="taux_haut" min="0" max="100" step="0.01" value="25" required></label>
        <label>Taux si versement &lt; minimum (%)
            <input type="number" name="taux_bas" min="0" max="100" step="0.01" value="8" required></label>
        <label>Date d'effet
            <input type="date" name="date_effet" value="<?= date('Y-m-d') ?>" required></label>
        <button type="submit" class="btn">Enregistrer</button>
    </form>

    <table>
        <thead><tr><th>Date d'effet</th><th class="num">Taux haut</th><th class="num">Taux bas</th></tr></thead>
        <tbody>
        <?php foreach ($parametres as $p) { ?>
            <tr><td><?= F::date($p['date_effet']) ?></td>
                <td class="num"><?= F::nombre($p['taux_haut']) ?> %</td>
                <td class="num"><?= F::nombre($p['taux_bas']) ?> %</td></tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<div>
    <form method="post" action="/parametres/versement-minimum" class="form">
        <h2>Versement minimum par moto</h2>
        <label>Moto
            <select name="moto_id" required>
                <option value="">-- choisir --</option>
                <?php foreach ($motos as $m) { ?>
                    <option value="<?= (int) $m['id'] ?>"><?= F::e($m['immatriculation']) ?> (<?= F::e($m['modele']) ?>)</option>
                <?php } ?>
            </select></label>
        <label>Montant du versement minimum (Ar)
            <input type="number" name="montant" min="0" step="any" required></label>
        <label>Date d'effet
            <input type="date" name="date_effet" value="<?= date('Y-m-d') ?>" required></label>
        <button type="submit" class="btn">Enregistrer</button>
    </form>

    <table>
        <thead><tr><th>Moto</th><th class="num">Versement minimum</th><th>Date d'effet</th></tr></thead>
        <tbody>
        <?php foreach ($versements as $v) { ?>
            <tr><td><?= F::e($v['moto']) ?></td>
                <td class="num"><?= F::ar($v['montant']) ?></td>
                <td><?= F::date($v['date_effet']) ?></td></tr>
        <?php } ?>
        </tbody>
    </table>
</div>
</section>
