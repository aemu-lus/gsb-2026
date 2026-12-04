<?php namespace App\Controllers;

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
                'rules' => [
                    'required',
                    'min_length[15]',
                    'regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/]',
                    'differs[txtAncienMdp]' // Remplace votre vérification manuelle ===
                ],
                'label' => 'Nouveau mot de passe',
                'errors' => [
                    'min_length' => 'Le nouveau mot de passe doit contenir au moins 15 caractères.',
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

        $ancienMdp = $this->request->getPost('txtAncienMdp');
        $nouveauMdp = $this->request->getPost('txtNouveauMdp');
        $idUtilisateur = session()->get('idUtilisateur');

        if ($this->gsb_model->maj_mot_de_passe_utilisateur($idUtilisateur, $ancienMdp, $nouveauMdp)) {
            return redirect()->to('/')->with('infos', 'Mot de passe changé avec succès.');
        } else {
            return redirect()->back()->withInput()->with('erreurs', 'L\'ancien mot de passe est incorrect.');
        }
    }
}
