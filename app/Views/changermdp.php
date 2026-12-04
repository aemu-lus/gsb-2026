<?php 
helper('form');
$validation = session('validation');
?>

<div id="sousContenu">
    <?= form_open(site_url('Changermdp/valider')) ?>

    <div class="corpsForm">
        <p>
            <?= form_label('Mot de passe actuel*', 'txtAncienMdp') ?>
            <?= form_password([
                'name'      => 'txtAncienMdp',
                'id'        => 'txtAncienMdp',
                'maxlength' => 45,
                'size'      => 15
            ]) ?>
            <?php if (isset($validation) && $validation->hasError('txtAncienMdp')): ?>
                <span class="erreurSaisie"><?= esc($validation->getError('txtAncienMdp')) ?></span>
            <?php endif; ?>
        </p>

        <p>
            <?= form_label('Nouveau mot de passe*', 'txtNouveauMdp') ?>
            <?= form_password([
                'name'      => 'txtNouveauMdp',
                'id'        => 'txtNouveauMdp   ',
                'maxlength' => 45,
                'size'      => 15
            ]) ?>
            <?php if (isset($validation) && $validation->hasError('txtNouveauMdp')): ?>
                <span class="erreurSaisie"><?= esc($validation->getError('txtNouveauMdp')) ?></span>
            <?php endif; ?>
        </p>

        <p>
            <?= form_label('Confirmer le nouveau mot de passe*', 'txtConfirmerMdp') ?>
            <?= form_password([
                'name'      => 'txtConfirmerMdp',
                'id'        => 'txtConfirmerMdp',
                'maxlength' => 45,
                'size'      => 15
            ]) ?>
            <?php if (isset($validation) && $validation->hasError('txtConfirmerMdp')): ?>
                <span class="erreurSaisie"><?= esc($validation->getError('txtConfirmerMdp')) ?></span>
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
