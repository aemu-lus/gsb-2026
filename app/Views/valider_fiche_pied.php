<?php helper('form'); ?>

<div class="piedForm">
    <?= form_open('Validerfrais/valider/' . $idFiche) ?>
        <p>
            <?= form_submit('btnValiderFiche', 'Valider la fiche', ['class' => 'bouton']) ?>
        </p>
    <?= form_close() ?>
</div>
