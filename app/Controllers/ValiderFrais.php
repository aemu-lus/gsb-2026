<?php

namespace App\Controllers;

use App\Models\GsbModel;
use App\Libraries\Gsb_lib;

class Validerfrais extends BaseController
{
    protected Gsb_lib $gsb_lib;
    protected GsbModel $gsb_model;
    function __construct()
    {
        helper(['url', 'form', 'html']);
        $this->gsb_lib = new Gsb_lib();
        $this->gsb_model = new GsbModel();
    }

    /**
     * Affiche la page de validation des fiches de frais.
     *
     * @return \CodeIgniter\HTTP\Response|string La vue contenant la page de validation des fiches de frais.
     */
    function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

    $data = [
            'titre' => 'Validation des fiches de frais',
            'sc_titre' => 'Validation des fiches de frais',
        ];

    return view('structures/page_entete')
            . view('sommaire')
            . view('structures/contenu_entete', $data)
            . view('structures/souscontenu_entete', $data)
            . view('en_travaux')
            . view('structures/page_pied');
    }

    
    
}