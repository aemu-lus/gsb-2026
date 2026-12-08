<?php

namespace App\Controllers;

use App\Models\GsbModel;

class Connexion extends BaseController
{
    protected GsbModel $gsb_model;

    public function __construct()
    {
        helper(['url', 'form']); // helpers URL et form

        $this->gsb_model = new GsbModel();
    }

    /**
     * Affiche l’écran de connexion
     * 
     * @return \CodeIgniter\HTTP\Response|string La vue contenant le formulaire de connexion.
     * 
     */
    public function login()
    {
        return view('structures/page_entete')
            . view('structures/messages')
            . view('connexion')
            . view('structures/page_pied');
    }

    /**
     * Valide la saisie du formulaire de connexion
     * 
     * 
     * @return \CodeIgniter\HTTP\RedirectResponse Redirige vers la page d'accueil si la connexion est réussie, sinon redirige vers la page de connexion avec un message d'erreur.
     */
    public function valider()
    {
        $reglesSaisie = [
            'txtLogin' => [
                'rules' => 'required|min_length[3]',
                'label' => 'Login'
            ],
            'pwdMdp' => [
                'rules' => 'required|min_length[3]',
                'label' => 'Mot de passe'
            ]
        ];

        if (!$this->validate($reglesSaisie)) {
            // Redirection avec input et validation
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $login = $this->request->getPost('txtLogin');
        $mdp = $this->request->getPost('pwdMdp');

        $utilisateur = $this->gsb_model->get_infos_utilisateur($login, $mdp);

        if ($utilisateur) {
            $sixMonthsAgo = date('Y-m-d', strtotime('-6 months'));
            $mdpPerime = empty($utilisateur['dateModifMdp']) || $utilisateur['dateModifMdp'] < $sixMonthsAgo;

            session()->set([
                'idvisiteur' => $utilisateur['idUtilisateur'],
                'nom' => $utilisateur['nom'],
                'prenom' => $utilisateur['prenom'],
                'role' => $utilisateur['libelle'],
                'mdpPerime' => $mdpPerime,
                'isLoggedIn' => true
            ]);

            if ($mdpPerime) {
                return redirect()->to('/Changermdp');
            }
            return redirect()->to('/Accueil');
        }

        return redirect()->back()->withInput()->with('erreurs', 'Login ou mot de passe incorrect');
    }

    /**
     * Déconnecte l’utilisateur
     * 
     * @return \CodeIgniter\HTTP\RedirectResponse Redirige vers la page de connexion avec un message d'information.
     */
    public function deconnexion()
    {
        session()->remove(['idUtilisateur', 'nom', 'prenom', 'role', 'isLoggedIn', 'mdpPerime']);
        return redirect()->to('/')->with('infos', 'Vous avez bien été déconnecté.');
    }
}
