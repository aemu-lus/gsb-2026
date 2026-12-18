<?php

namespace App\Controllers;

class Accueil extends BaseController
{
    public function __construct()
    {
        // On charge le helper URL et HTML
        helper(['url', 'html']);
    }

    /** Méthode par défaut */
    public function index()
    {
        if ($redirection = $this->verifier_acces()) {
            return $redirection;
        }

        $url = 'https://fr.motorsport.com/rss/motogp/news/';
        $xml = simplexml_load_file($url);

        $tableau = [];
        $i = 0;
        foreach ($xml->channel->item as $item) {
            $tableau[$i] = [
                'title' => $item->title,
                'link' => $item->link,
                'description' => $item->description,
                'category' => $item->category,
                'pubDate' => $item->pubDate,
                'image' => $item->enclosure['url'],
            ];
            $i++;
        }

        $data = [
            'titre' => "Bienvenue sur l'intranet GSB",
            'rss' => $tableau,
        ];

        return view('structures/page_entete')
            . view('structures/messages')
            . view('sommaire')
            . view('structures/contenu_entete', $data)
            . view('rss', $data)
            . view('structures/page_pied');
    }
}
