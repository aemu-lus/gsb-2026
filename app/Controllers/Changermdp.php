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

    /**
     * Affiche la page de changement de mot de passe.
     *
     * @return \CodeIgniter\HTTP\Response|string La vue contenant le formulaire de changement de mot de passe.
     */
    public function index()
    {
        if ($redirection = $this->verifier_acces()) {
            return $redirection;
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

    /**
     * Valide la saisie du formulaire de changement de mot de passe.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse Redirige vers la page d'accueil si le changement est réussi, sinon redirige vers la page de changement de mot de passe avec un message d'erreur.
     */
    public function valider()
    {
        if ($redirection = $this->verifier_acces()) {
            return $redirection;
        }

        $reglesSaisie = [
            'txtAncienMdp' => [
                'rules' => 'required|min_length[3]',
                'label' => 'Ancien mot de passe'
            ],
            'txtNouveauMdp' => [
                'rules' => [
                    'required',
                    'min_length[12]',
                    'max_length[46]',
                    'regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/]',
                    'differs[txtAncienMdp]'
                ],
                'label' => 'Nouveau mot de passe',
                'errors' => [
                    'min_length' => 'Le nouveau mot de passe doit contenir au moins 12 caractères.',
                    'max_length' => 'Le nouveau mot de passe ne peut pas dépasser 45 caractères.',
                    'regex_match' => 'Le mot de passe doit contenir au moins une majuscule, une minuscule, un chiffre et un caractère spécial ($, !, @, etc.).',
                    'differs' => 'Le nouveau mot de passe ne peut pas être identique à l\'ancien.'
                ]
            ],
            'txtConfirmerMdp' => [
                'rules' => 'required|matches[txtNouveauMdp]',
                'label' => 'Confirmer le mot de passe',
                'errors' => [
                    'matches' => 'La confirmation ne correspond pas au nouveau mot de passe.'
                ]
            ]
        ];

        if (!$this->validate($reglesSaisie)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $utilisateur = $this->gsb_model->get_detail_utilisateur(session()->get('idvisiteur'));
        $ancienMdp = $this->request->getPost('txtAncienMdp');
        $nouveauMdp = $this->request->getPost('txtNouveauMdp');
        $mdpConfirm = $this->request->getPost('txtConfirmerMdp');

        if ($ancienMdp === $nouveauMdp) {
            return redirect()->back()->withInput()->with('erreurs', 'Le nouveau mot de passe ne peut pas être le même que l\'ancien.');
        }
        if ($nouveauMdp !== $mdpConfirm) {
            return redirect()->back()->withInput()->with('erreurs', 'Le nouveau mot de passe et sa confirmation ne correspondent pas.');
        }
        if ($ancienMdp !== $utilisateur['mdp']) {
            return redirect()->back()->withInput()->with('erreurs', 'L\'ancien mot de passe est incorrect.');
        }
        if (mb_strlen($nouveauMdp) < 12 || mb_strlen($nouveauMdp) > 45) {
            return redirect()->back()->withInput()->with('erreurs', 'Le nouveau mot de passe doit contenir entre 12 et 45 caractères.');
        }
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z\d])[\x21-\x7E]+$/', $nouveauMdp)) {
            return redirect()->back()->withInput()->with('erreurs', 'Le mot de passe doit contenir au moins une majuscule, une minuscule, un chiffre et un caractère spécial ($, !, @, etc.).');
        }
        if ($this->gsb_model->maj_mot_de_passe_utilisateur($utilisateur['idUtilisateur'], $nouveauMdp)) {
            session()->set('mdpPerime', false);
            return redirect()->to('/')->with('infos', 'Mot de passe changé avec succès.');
        }

        return redirect()->back()->withInput()->with('erreurs', 'L\'ancien mot de passe est incorrect.');
    }
}