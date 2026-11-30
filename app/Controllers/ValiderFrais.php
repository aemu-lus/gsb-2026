<?php

namespace App\Controllers;

use App\Models\GsbModel;
use App\Libraries\Gsb_lib;

class ValiderFrais extends BaseController
{
    function __construct()
    {
        helper(['url', 'form']);
        $this->gsb_lib = new Gsb_lib();
        $this->gsb_model = new GsbModel();
    }

    function index()
    {
        echo view('structures/page_entete');
        echo view('en_travaux');
    }

    
    
}