<?php 
helper('form');
$validation = session('validation');
?>

<div id="sousContenu">
    <h2>Changement de mot de passe</h2>

    <?= form_open(site_url('changermdp/valider')) ?>

    <div class="corpsForm">
        <p>
            <?= form_label('Mot de passe actuel*', 'mdpNow') ?>
            <?= form_password([
                'name'      => 'mdpNow',
                'id'        => 'mdpNow',
                'maxlength' => 45,
                'size'      => 15
            ]) ?>
            <?php if (isset($validation) && $validation->hasError('mdpNow')): ?>
                <span class="erreurSaisie"><?= esc($validation->getError('mdpNow')) ?></span>
            <?php endif; ?>
        </p>

        <p>
            <?= form_label('Nouveau mot de passe*', 'mdpNew') ?>
            <?= form_password([
                'name'      => 'mdpNew',
                'id'        => 'mdpNew',
                'maxlength' => 45,
                'size'      => 15
            ]) ?>
            <?php if (isset($validation) && $validation->hasError('mdpNew')): ?>
                <span class="erreurSaisie"><?= esc($validation->getError('mdpNew')) ?></span>
            <?php endif; ?>
        </p>

        <p>
            <?= form_label('Confirmer le nouveau mot de passe*', 'mdpConfirm') ?>
            <?= form_password([
                'name'      => 'mdpConfirm',
                'id'        => 'mdpConfirm',
                'maxlength' => 45,
                'size'      => 15
            ]) ?>
            <?php if (isset($validation) && $validation->hasError('mdpConfirm')): ?>
                <span class="erreurSaisie"><?= esc($validation->getError('mdpConfirm')) ?></span>
            <?php endif; ?>
        </p>
    </div>

    <div class="piedForm">
        <p>
            <?= form_submit('btnValider', 'Valider', ['class' => 'bouton']) ?>
            <?= form_reset('btnEffacer', 'Effacer', ['class' => 'bouton']) ?>
        </p>
    </div>

    <?= form_close() ?>
</div>
