<?php

namespace App\Controllers;

use App\Models\GsbModel;

class Changermdp extends BaseController
{
    protected GsbModel $gsb_model;

    public function __construct()
    {
        helper(['url', 'form']); // helpers URL et form

        $this->gsb_model = new GsbModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $data = [
            'titre' => 'Changer de mot de passe',
            'sc_titre' => 'Changer de mot de passe',
        ];

        return view('structures/page_entete')
            . view('sommaire')
            . view('structures/contenu_entete', $data)
            . view('structures/messages')
            . view('structures/souscontenu_entete', $data)
            . view('changermdp')
            . view('structures/page_pied');
    }

    public function valider()
    {
        $reglesSaisie = [
            'txtAncienMdp' => [
                'rules' => 'required|min_length[3]',
                'label' => 'Ancien mot de passe'
            ],
            'txtNouveauMdp' => [
                'rules' => 'required|min_length[3]',
                'label' => 'Nouveau mot de passe'
            ],
            'txtConfirmerMdp' => [
                'rules' => 'required|matches[txtNouveauMdp]',
                'label' => 'Confirmer le mot de passe'
            ]
        ];

        if (!$this->validate($reglesSaisie)) {
            // Redirection avec input et validation
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $utilisateur = $this->gsb_model->get_detail_utilisateur(session()->get('idUtilisateur'));


        $ancienMdp = $this->request->getPost('txtAncienMdp');
        $nouveauMdp = $this->request->getPost('txtNouveauMdp');
<<<<<<< HEAD

        if ($this->gsb_model->maj_mot_de_passe_utilisateur($utilisateur['idUtilisateur'], $nouveauMdp)) {
            return redirect()->to('/')->with('success', 'Mot de passe changé avec succès.');
        } else {
            return redirect()->back()->withInput()->with('error', 'L\'ancien mot de passe est incorrect.');
=======
        $mdpConfirm = $this->request->getPost('txtConfirmerMdp');
        $idUtilisateur = session()->get('idUtilisateur');

        if ($ancienMdp === $nouveauMdp) {
            return redirect()->back()->withInput()->with('erreurs', 'Le nouveau mot de passe ne peut pas être le même que l\'ancien.');
>>>>>>> ed63c4270d7a7374980891389d28b5d1d17f46e1
        }
        if ($nouveauMdp !== $mdpConfirm) {
            return redirect()->back()->withInput()->with('erreurs', 'Le nouveau mot de passe et sa confirmation ne correspondent pas.');
        }

        if ($this->gsb_model->maj_mot_de_passe_utilisateur($idUtilisateur, $ancienMdp, $nouveauMdp)) {
            return redirect()->to('/')->with('infos', 'Mot de passe changé avec succès.');
        } else {
            return redirect()->back()->withInput()->with('erreurs', 'L\'ancien mot de passe est incorrect.');
        }

        

    }
}
