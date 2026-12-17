<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Connexion::login');
$routes->get('connexion', 'Connexion::login');
$routes->post('/connexion/valider', 'Connexion::valider');
$routes->get('/connexion/deconnexion', 'Connexion::deconnexion');

$routes->get('/Accueil', 'Accueil::index');

$routes->get('Gererfrais', 'Gererfrais::index');
$routes->post('Gererfrais/maj_fraisforfait', 'Gererfrais::valider_maj_fraisforfait');
$routes->post('Gererfrais/creation_fraishorsforfait', 'Gererfrais::valider_creation_fraishorsforfait');
$routes->get('Gererfrais/supp_fraishorsforfait/(:num)', 'Gererfrais::supprimer_fraishorsforfait/$1');

$routes->get('Etatfrais', 'Etatfrais::index');
$routes->post('Etatfrais/mois', 'Etatfrais::selectionner_mois');

$routes->get('Rembourserfiches', 'Rembourserfiches::index');
$routes->get('Rembourserfrais/(:segment)', 'Rembourserfrais::index/$1');
$routes->post('Rembourserfrais/rembourser/(:segment)', 'Rembourserfrais::rembourser/$1');

$routes->get('Validerfrais', 'Validerfrais::index');
$routes->post('Validerfrais/visiteur', 'Validerfrais::selectionner_visiteur');
$routes->post('Validerfrais/mois', 'Validerfrais::selectionner_mois');
$routes->get('Validerfrais/fiche/(:num)', 'Validerfrais::fiche/$1');
$routes->post('Validerfrais/maj_fraisforfait/(:num)', 'Validerfrais::maj_fraisforfait/$1');
$routes->post('Validerfrais/refuser/(:num)', 'Validerfrais::refuser_fraishorsforfait/$1');
$routes->post('Validerfrais/reporter/(:num)', 'Validerfrais::reporter_fraishorsforfait/$1');
$routes->post('Validerfrais/valider/(:num)', 'Validerfrais::valider/$1');

$routes->get('Changermdp', 'Changermdp::index');
$routes->post('Changermdp/valider', 'Changermdp::valider');