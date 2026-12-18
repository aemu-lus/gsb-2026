<table class="listeLegere">
    <tr>
        <th class="date">Date</th>
        <th class="libelle">Libellé</th>
        <th class="montant">Montant</th>
        <th>Refuser</th>
        <th>Reporter</th>
    </tr>

    <?php if (empty($fraishorsforfait)): ?>
        <tr>
            <td colspan="5">Aucun élément hors forfait sur cette fiche.</td>
        </tr>
    <?php endif; ?>

    <?php foreach ($fraishorsforfait as $unfhf): ?>
        <tr<?= $unfhf['refuse'] ? ' class="nonvalide"' : '' ?>>
            <td><?= esc($unfhf['dateFraisFR']) ?></td>
            <td class="libelle"><?= esc($unfhf['libelle']) ?></td>
            <td class="montant"><?= esc($unfhf['montantFormate']) ?></td>
            <?php if (!$unfhf['refuse']): ?>
                <td>
                    <?= form_open('Validerfrais/refuser/' . $unfhf['idLigneFHF']) ?>
                        <?= form_submit('btnRefuser', 'Refuser', ['class' => 'bouton']) ?>
                    <?= form_close() ?>
                </td>
                <td>
                    <?= form_open('Validerfrais/reporter/' . $unfhf['idLigneFHF']) ?>
                        <?= form_submit('btnReporter', 'Reporter', ['class' => 'bouton']) ?>
                    <?= form_close() ?>
                </td>
            <?php else: ?>
                <td>Refusé</td>
                <td></td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
</table>
<br>
