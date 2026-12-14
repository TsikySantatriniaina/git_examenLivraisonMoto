<?php use app\utils\Format as F; ?>
<h1>Total du bénéfice par moto</h1>
<p class="note">Bénéfice = recette − carburant.</p>

<div class="table-wrap">
<table>
    <thead>
        <tr><th>Moto</th><th>Modèle</th><th class="num">Recette</th><th class="num">Carburant</th><th class="num">Bénéfice total</th></tr>
    </thead>
    <tbody>
    <?php foreach ($lignes as $r) { ?>
        <tr>
            <td><?= F::e($r['moto']) ?></td>
            <td><?= F::e($r['modele']) ?></td>
            <td class="num"><?= F::ar($r['recette']) ?></td>
            <td class="num"><?= F::ar($r['carburant']) ?></td>
            <td class="num"><strong><?= F::ar($r['benefice']) ?></strong></td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>
