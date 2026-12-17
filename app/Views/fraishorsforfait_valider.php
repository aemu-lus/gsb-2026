<table class="listeLegere">
    <tr>
        <th class="date">Date</th>
        <th class="libelle">Libellé</th>
        <th class="montant">Montant</th>
        <th>Action</th>
    </tr>

    <?php if (empty($fraishorsforfait)): ?>
        <tr>
            <td colspan="4">Aucun élément hors forfait sur cette fiche.</td>
        </tr>
    <?php endif; ?>

    <?php foreach ($fraishorsforfait as $unfhf): ?>
        <tr<?= $unfhf['refuse'] ? ' class="nonvalide"' : '' ?>>
            <td><?= esc($unfhf['dateFraisFR']) ?></td>
            <td class="libelle"><?= esc($unfhf['libelle']) ?></td>
            <td class="montant"><?= esc($unfhf['montantFormate']) ?></td>
            <td>
                <?php if (!$unfhf['refuse']): ?>
                    <?= form_open('Validerfrais/refuser/' . $unfhf['idLigneFHF'], ['style' => 'display:inline']) ?>
                        <?= form_submit('btnRefuser', 'Refuser', ['class' => 'bouton']) ?>
                    <?= form_close() ?>
                    <?= form_open('Validerfrais/reporter/' . $unfhf['idLigneFHF'], ['style' => 'display:inline']) ?>
                        <?= form_submit('btnReporter', 'Reporter', ['class' => 'bouton']) ?>
                    <?= form_close() ?>
                <?php else: ?>
                    Refusé
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<br>
