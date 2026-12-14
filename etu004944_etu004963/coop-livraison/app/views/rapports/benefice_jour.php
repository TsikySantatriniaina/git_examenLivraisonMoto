<?php use app\utils\Format as F; ?>
<h1>Total du bénéfice par jour</h1>
<p class="note">Bénéfice = recette − carburant.</p>

<div class="table-wrap">
<table>
    <thead>
        <tr><th>Jour</th><th class="num">Recette</th><th class="num">Carburant</th><th class="num">Bénéfice total</th></tr>
    </thead>
    <tbody>
    <?php foreach ($lignes as $r) { ?>
        <tr>
            <td><?= F::date($r['jour']) ?></td>
            <td class="num"><?= F::ar($r['recette']) ?></td>
            <td class="num"><?= F::ar($r['carburant']) ?></td>
            <td class="num"><strong><?= F::ar($r['benefice']) ?></strong></td>
        </tr>
    <?php } ?>
    <?php if (!$lignes) { ?><tr><td colspan="4" class="vide">Aucune donnée.</td></tr><?php } ?>
    </tbody>
</table>
</div>
