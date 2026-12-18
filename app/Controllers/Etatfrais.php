<?php

namespace App\Controllers;

use App\Models\GsbModel;
use App\Libraries\Gsb_lib;

class Etatfrais extends BaseController
{
    private ?string $annee_mois = null;
    private ?string $id_visiteur = null;
    private ?string $id_fiche = null;
    protected Gsb_lib $gsb_lib;
    protected GsbModel $gsb_model;

    public function __construct()
    {
        helper(['url', 'form']);

        $this->gsb_lib = new Gsb_lib();
        $this->gsb_model = new GsbModel();
    }

    /** Méthode par défaut */
    public function index()
    {
        if ($redirection = $this->verifier_acces()) {
            return $redirection;
        }

        $this->id_visiteur = session()->get('idvisiteur');
        $this->annee_mois = null;
        $this->id_fiche = null;
        return $this->commun();
    }

    /** Sélection d’un mois depuis la liste déroulante */
    public function selectionner_mois()
    {
        if ($redirection = $this->verifier_acces()) {
            return $redirection;
        }

        $this->id_visiteur = session()->get('idvisiteur');
        $this->annee_mois = $this->request->getPost('lstMois');
        return $this->commun();
    }

    /** Traitement commun pour affichage de la page */
    private function commun()
    {
        $les_anneemois = $this->gsb_model->get_les_mois_disponibles($this->id_visiteur);
        if (count($les_anneemois) === 0) {
            return redirect()->back()->withInput()->with('erreurs', "Aucune fiche de frais n'a été saisie pour ce visiteur");
        }

        echo view('structures/page_entete');
        echo view('structures/messages');
        echo view('sommaire');

        $data['titre'] = "Mes fiches de frais";
        echo view('structures/contenu_entete', $data);

        if (!isset($this->annee_mois)) {
            $this->annee_mois = $les_anneemois[0]['anneemois'];
        }

        $options = [];
        foreach ($les_anneemois as $une_anneemois) {
            $libelle = $this->gsb_lib->get_nom_mois($une_anneemois['mois']) . " " . $une_anneemois['annee'];
            $options[$une_anneemois['anneemois']] = $libelle;
        }
        $data['lst_contenu'] = $options;
        $data['lst_select'] = $this->annee_mois;
        $data['lst_action'] = 'Etatfrais/mois';
        $data['lst_id'] = 'lstMois';
        $data['lst_label'] = 'Mois';
        $data['sc_titre'] = 'Mois à sélectionner :';
        echo view('structures/souscontenu_entete', $data);
        echo view('liste_deroulante', $data);
        echo view('structures/souscontenu_pied');

        $num_annee = $this->gsb_lib->get_annee_from_anneemois($this->annee_mois);
        $num_mois = $this->gsb_lib->get_mois_from_anneemois($this->annee_mois);
        $date_titre = $this->gsb_lib->get_nom_mois($num_mois) . " " . $num_annee;

        $data['sc_titre'] = 'Fiche de frais du mois de ' . $date_titre . ' :';
        echo view('structures/souscontenu_entete', $data);

        $fiche = $this->gsb_model->get_id_ficheFrais($this->id_visiteur, $num_annee, $num_mois);
        $this->id_fiche = $fiche['idFiche'];
        $detailFiche = $this->gsb_model->get_les_infos_ficheFrais($this->id_fiche);
        $detailFiche['dateModifFr'] = $this->gsb_lib->date_vers_francais($detailFiche['dateModif']);

        $etat = $detailFiche['idEtat'] ?? '';
        if (in_array($etat, ['VA', 'RB'], true)) {
            $montant = $detailFiche['montantValide'];
            $data['titreMontant'] = 'Montant validé';
        } else {
            $montant = $this->gsb_model->calculer_montant_valide((int) $this->id_fiche);
            $data['titreMontant'] = 'Montant estimé';
        }
        $detailFiche['montantFormate'] = $this->gsb_lib->format_montant($montant);

        $data['fiche'] = $detailFiche;
        $data['idFiche'] = $this->id_fiche;
        echo view('etat_fiche', $data);

        $data['fraisforfait'] = $this->gsb_model->get_les_frais_forfait($this->id_fiche);
        echo view('fraisforfait_table', $data);

        $listeFraisHorsForfait = $this->gsb_model->get_les_frais_hors_forfait($this->id_fiche);
        foreach ($listeFraisHorsForfait as &$fraisHF) {
            $fraisHF['dateFraisFR'] = $this->gsb_lib->date_vers_francais($fraisHF['dateFrais']);
            $fraisHF['montantFormate'] = $this->gsb_lib->format_montant($fraisHF['montant']);
        }
        unset($fraisHF);
        $data['fraishorsforfait'] = $listeFraisHorsForfait;
        echo view('fraishorsforfait_table', $data);

        echo view('structures/souscontenu_pied');
        echo view('structures/page_pied');
    }
}