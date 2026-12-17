<?php

namespace App\Controllers;

use App\Models\GsbModel;
use App\Libraries\Gsb_lib;
use CodeIgniter\HTTP\RedirectResponse;

class Validerfrais extends BaseController
{
    protected Gsb_lib $gsb_lib;
    protected GsbModel $gsb_model;

    public function __construct()
    {
        helper(['url', 'form', 'html']);
        $this->gsb_lib = new Gsb_lib();
        $this->gsb_model = new GsbModel();
    }

    /**
     * Vérifie que l'utilisateur est connecté et qu'il est comptable.
     *
     * @return RedirectResponse|null Une redirection si l'accès est refusé, null sinon.
     */
    private function verifier_acces(): ?RedirectResponse
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        if (session()->get('role') !== 'Comptable') {
            return redirect()->to('/Accueil')->with('erreurs', 'Cette page est réservée aux comptables.');
        }
        return null;
    }

    /**
     * Retourne la fiche si elle existe et est à l'état "Saisie clôturée" (CL), null sinon.
     *
     * @param int $idFiche L'identifiant de la fiche de frais.
     * @return array|null Les informations de la fiche ou null.
     */
    private function get_fiche_a_valider(int $idFiche): ?array
    {
        $fiche = $this->gsb_model->get_les_infos_ficheFrais($idFiche);
        return ($fiche && $fiche['idEtat'] === 'CL') ? $fiche : null;
    }

    /**
     * Redirection commune quand la fiche demandée n'est pas (ou plus) à valider.
     */
    private function redirection_fiche_introuvable(): RedirectResponse
    {
        return redirect()->to('Validerfrais')
            ->with('erreurs', "Cette fiche n'existe pas ou n'est plus à l'état « Saisie clôturée ».");
    }

    /**
     * Étapes 1 et 2 : propose de choisir le visiteur puis le mois.
     *
     * @return \CodeIgniter\HTTP\Response|string La page de sélection de la fiche à valider.
     */
    public function index()
    {
        if ($redirection = $this->verifier_acces()) {
            return $redirection;
        }
        return $this->afficher_selection(null);
    }

    /**
     * Le comptable a choisi un visiteur : on affiche la liste de ses mois à valider.
     */
    public function selectionner_visiteur()
    {
        if ($redirection = $this->verifier_acces()) {
            return $redirection;
        }
        $idVisiteur = (string) $this->request->getPost('lstVisiteur');
        return $this->afficher_selection($idVisiteur !== '' ? $idVisiteur : null);
    }

    /**
     * Étape 3 : le comptable a choisi un mois, on affiche le détail de la fiche.
     */
    public function selectionner_mois()
    {
        if ($redirection = $this->verifier_acces()) {
            return $redirection;
        }
        $idFiche = (string) $this->request->getPost('lstMois');
        if (!ctype_digit($idFiche)) {
            return redirect()->to('Validerfrais')->with('erreurs', 'Veuillez sélectionner un mois.');
        }
        return redirect()->to('Validerfrais/fiche/' . $idFiche);
    }

    /**
     * Étape 4 : affiche le détail de la fiche (frais forfaitisés et hors forfait).
     *
     * @param int $idFiche L'identifiant de la fiche de frais.
     */
    public function fiche(int $idFiche)
    {
        if ($redirection = $this->verifier_acces()) {
            return $redirection;
        }
        $fiche = $this->get_fiche_a_valider($idFiche);
        if ($fiche === null) {
            return $this->redirection_fiche_introuvable();
        }
        return $this->afficher_fiche($fiche);
    }

    /**
     * Étapes 5 et 6 : actualise les quantités des frais forfaitisés.
     *
     * @param int $idFiche L'identifiant de la fiche de frais.
     */
    public function maj_fraisforfait(int $idFiche)
    {
        if ($redirection = $this->verifier_acces()) {
            return $redirection;
        }
        if ($this->get_fiche_a_valider($idFiche) === null) {
            return $this->redirection_fiche_introuvable();
        }

        $lesFrais = $this->request->getPost('lesFrais');
        $idsAttendus = array_column($this->gsb_model->get_les_frais_forfait($idFiche), 'idfraisforfait');

        $saisieValide = is_array($lesFrais)
            && count($lesFrais) === count($idsAttendus)
            && empty(array_diff(array_keys($lesFrais), $idsAttendus));
        if ($saisieValide) {
            foreach ($lesFrais as $quantite) {
                if (!is_string($quantite) || !ctype_digit($quantite) || (int) $quantite > 1000) {
                    $saisieValide = false;
                    break;
                }
            }
        }

        if (!$saisieValide) {
            $message = ['erreurs', 'Les quantités doivent être des nombres entiers compris entre 0 et 1000.'];
        } elseif ($this->gsb_model->maj_frais_forfait($idFiche, $lesFrais)) {
            $message = ['infos', 'La modification des frais forfaitisés a bien été prise en compte.'];
        } else {
            $message = ['erreurs', 'Problème lors de la modification des frais forfaitisés.'];
        }
        return redirect()->to('Validerfrais/fiche/' . $idFiche)->with($message[0], $message[1]);
    }

    /**
     * Étapes 7 et 8 : refuse un frais hors forfait (« REFUSÉ : » ajouté au début du libellé).
     *
     * @param int $idLigne L'identifiant de la ligne de frais hors forfait.
     */
    public function refuser_fraishorsforfait(int $idLigne)
    {
        if ($redirection = $this->verifier_acces()) {
            return $redirection;
        }
        $ligne = $this->gsb_model->get_ligne_frais_hors_forfait($idLigne);
        if ($ligne === null || $this->get_fiche_a_valider((int) $ligne['idFiche']) === null) {
            return $this->redirection_fiche_introuvable();
        }

        $retour = redirect()->to('Validerfrais/fiche/' . $ligne['idFiche']);
        if ($this->gsb_model->est_frais_refuse($ligne['libelle'])) {
            return $retour->with('erreurs', 'Ce frais hors forfait est déjà refusé.');
        }
        if ($this->gsb_model->refuser_frais_hors_forfait($idLigne)) {
            return $retour->with('infos', 'Le frais hors forfait a bien été refusé.');
        }
        return $retour->with('erreurs', 'Problème lors du refus du frais hors forfait.');
    }

    /**
     * Exception 7.a / 8.a : reporte un frais hors forfait sur la fiche du mois suivant
     * (créée si elle n'existe pas encore).
     *
     * @param int $idLigne L'identifiant de la ligne de frais hors forfait.
     */
    public function reporter_fraishorsforfait(int $idLigne)
    {
        if ($redirection = $this->verifier_acces()) {
            return $redirection;
        }
        $ligne = $this->gsb_model->get_ligne_frais_hors_forfait($idLigne);
        $fiche = $ligne !== null ? $this->get_fiche_a_valider((int) $ligne['idFiche']) : null;
        if ($fiche === null) {
            return $this->redirection_fiche_introuvable();
        }

        $retour = redirect()->to('Validerfrais/fiche/' . $fiche['idFiche']);
        if ($this->gsb_model->est_frais_refuse($ligne['libelle'])) {
            return $retour->with('erreurs', 'Un frais refusé ne peut pas être reporté.');
        }

        $anneemois = $this->gsb_lib->get_anneemois_suivant((int) $fiche['annee'], (int) $fiche['mois']);
        $anneeSuivante = (int) $this->gsb_lib->get_annee_from_anneemois($anneemois);
        $moisSuivant = (int) $this->gsb_lib->get_mois_from_anneemois($anneemois);
        $nomMoisSuivant = $this->gsb_lib->get_nom_mois($moisSuivant) . ' ' . $anneeSuivante;

        $ficheSuivante = $this->gsb_model->get_id_ficheFrais($fiche['idVisiteur'], $anneeSuivante, $moisSuivant);
        if ($ficheSuivante !== null && !in_array($ficheSuivante['idEtat'], ['CR', 'CL'], true)) {
            return $retour->with('erreurs', 'La fiche de ' . $nomMoisSuivant . ' est déjà validée : report impossible.');
        }

        if ($this->gsb_model->reporter_frais_hors_forfait($idLigne, $fiche['idVisiteur'], $anneeSuivante, $moisSuivant)) {
            return $retour->with('infos', 'Le frais hors forfait a été reporté sur la fiche de ' . $nomMoisSuivant . '.');
        }
        return $retour->with('erreurs', 'Problème lors du report du frais hors forfait.');
    }

    /**
     * Étapes 9 et 10 : valide la fiche (état VA, montant validé et date de modification mis à jour).
     *
     * @param int $idFiche L'identifiant de la fiche de frais.
     */
    public function valider(int $idFiche)
    {
        if ($redirection = $this->verifier_acces()) {
            return $redirection;
        }
        if ($this->get_fiche_a_valider($idFiche) === null) {
            return $this->redirection_fiche_introuvable();
        }

        if ($this->gsb_model->valider_fiche_frais($idFiche)) {
            return redirect()->to('Validerfrais')->with('infos', 'La fiche de frais a bien été validée.');
        }
        return redirect()->to('Validerfrais/fiche/' . $idFiche)
            ->with('erreurs', 'Problème lors de la validation de la fiche de frais.');
    }

    /**
     * Construit la page de sélection du visiteur et du mois.
     *
     * @param string|null $idVisiteur Le visiteur déjà choisi (null sinon).
     * @return string La page de sélection.
     */
    private function afficher_selection(?string $idVisiteur): string
    {
        $data = ['titre' => 'Validation des fiches de frais'];
        $visiteurs = $this->gsb_model->get_les_visiteurs_by_etat('CL');

        $html = view('structures/page_entete');
        if (empty($visiteurs)) {
            // Exception 2.a : plus aucune fiche à valider
            $data['infos'][] = 'Toutes les fiches de frais ont été validées.';
            return $html
                . view('structures/messages', $data)
                . view('sommaire')
                . view('structures/contenu_entete', $data)
                . view('structures/page_pied');
        }

        $optionsVisiteurs = ['' => '-- Choisir un visiteur --'];
        foreach ($visiteurs as $unVisiteur) {
            $optionsVisiteurs[$unVisiteur['idUtilisateur']] = $unVisiteur['nomComplet'];
        }
        if (!isset($optionsVisiteurs[$idVisiteur ?? ''])) {
            $idVisiteur = null;
        }

        $html .= view('structures/messages', $data)
            . view('sommaire')
            . view('structures/contenu_entete', $data);

        // Choix du visiteur
        $html .= view('structures/souscontenu_entete', ['sc_titre' => 'Visiteur à sélectionner :'])
            . view('liste_deroulante', [
                'lst_action' => 'Validerfrais/visiteur',
                'lst_id' => 'lstVisiteur',
                'lst_label' => 'Visiteur',
                'lst_contenu' => $optionsVisiteurs,
                'lst_select' => $idVisiteur ?? '',
            ])
            . view('structures/souscontenu_pied');

        // Choix du mois (une fois le visiteur connu)
        if ($idVisiteur !== null) {
            $optionsMois = ['' => '-- Choisir un mois --'];
            foreach ($this->gsb_model->get_les_fiches_by_visiteur_etat($idVisiteur, 'CL') as $uneFiche) {
                $optionsMois[$uneFiche['idFiche']] = $this->gsb_lib->get_nom_mois((int) $uneFiche['mois']) . ' ' . (int) $uneFiche['annee'];
            }
            $html .= view('structures/souscontenu_entete', ['sc_titre' => 'Mois à sélectionner :'])
                . view('liste_deroulante', [
                    'lst_action' => 'Validerfrais/mois',
                    'lst_id' => 'lstMois',
                    'lst_label' => 'Mois',
                    'lst_contenu' => $optionsMois,
                    'lst_select' => '',
                ])
                . view('structures/souscontenu_pied');
        }

        return $html . view('structures/page_pied');
    }

    /**
     * Construit la page de détail d'une fiche à valider.
     *
     * @param array $fiche Les informations de la fiche (get_les_infos_ficheFrais).
     * @return string La page de détail.
     */
    private function afficher_fiche(array $fiche): string
    {
        $idFiche = (int) $fiche['idFiche'];
        $visiteur = $this->gsb_model->get_detail_utilisateur($fiche['idVisiteur']);
        $periode = $this->gsb_lib->get_nom_mois((int) $fiche['mois']) . ' ' . (int) $fiche['annee'];

        $listeFraisHorsForfait = $this->gsb_model->get_les_frais_hors_forfait($idFiche);
        foreach ($listeFraisHorsForfait as &$fraisHF) {
            $fraisHF['dateFraisFR'] = $this->gsb_lib->date_vers_francais($fraisHF['dateFrais']);
            $fraisHF['montantFormate'] = $this->gsb_lib->format_montant($fraisHF['montant']);
            $fraisHF['refuse'] = $this->gsb_model->est_frais_refuse($fraisHF['libelle']);
        }
        unset($fraisHF);

        $data = [
            'titre' => 'Validation de la fiche de frais de ' . $visiteur['prenom'] . ' ' . $visiteur['nom'] . ' - ' . $periode,
            'sc_titre' => 'Eléments forfaitisés',
            'idFiche' => $idFiche,
            'fiche' => $fiche,
            'fraisforfait' => $this->gsb_model->get_les_frais_forfait($idFiche),
            'actionForfait' => 'Validerfrais/maj_fraisforfait/' . $idFiche,
            'libelleBoutonForfait' => 'Actualiser',
            'fraishorsforfait' => $listeFraisHorsForfait,
        ];

        return view('structures/page_entete')
            . view('structures/messages')
            . view('sommaire')
            . view('structures/contenu_entete', $data)
            . view('structures/souscontenu_entete', $data)
            . view('fraisforfait_edit', $data)
            . view('structures/souscontenu_pied')
            . view('structures/souscontenu_entete', ['sc_titre' => 'Eléments hors forfait'])
            . view('fraishorsforfait_valider', $data)
            . view('valider_fiche_pied', $data)
            . view('structures/souscontenu_pied')
            . view('structures/page_pied');
    }
}
