<?php $session = session(); ?>

<div id="menuGauche">
    <div id="infosUtil">
        <div id="user">
            <img src="<?= base_url('assets/images/UserIcon.png') ?>" alt="Utilisateur" />
        </div>
        <div id="infos">
            <h2><?= esc($session->get('prenom') . ' ' . $session->get('nom')) ?></h2>
            <h3><?= esc($session->get('role')) ?></h3>
        </div>
        <ul class="menuList">
            <li>
                <?= anchor('connexion/deconnexion', 'Déconnexion', ['title' => 'Se déconnecter']) ?>
            </li>
        </ul>
    </div>
    <?php if (!$session->get('mdpPerime')): ?>
        <ul id="menuPrincipal" class="menuList">
            <?php if ($session->get('role') == 'Visiteur Médical'): ?>
                <li>
                    <?= anchor('Accueil', 'Accueil', ['title' => 'Accueil']) ?>
                </li>
                <li>
                    <?= anchor('Gererfrais', 'Saisie fiche de frais', ['title' => 'Saisie fiche de frais']) ?>
                </li>
                <li>
                    <?= anchor('Etatfrais', 'Mes fiches de frais', ['title' => 'Consultation de mes fiches de frais']) ?>
                </li>
                <li>
                    <?= anchor('Changermdp', 'Changer de mot de passe', ['title' => 'Changer de mot de passe']) ?>
                </li>
            <?php else: ?>
                <li>
                    <?= anchor('Accueil', 'Accueil', ['title' => 'Accueil']) ?>
                </li>
                <li>
                    <?= anchor('Validerfrais', 'Valider les fiches de frais', ['title' => 'Valider les fiches de frais']) ?>
                </li>
                <li>
                    <?= anchor('Rembourserfiches', 'Remboursements', ['title' => 'Gestion des remboursements']) ?>
                </li>
                <li>
                    <?= anchor('Changermdp', 'Changer de mot de passe', ['title' => 'Changer de mot de passe']) ?>
                </li>
            <?php endif; ?>
        </ul>
    <?php endif; ?>
</div>