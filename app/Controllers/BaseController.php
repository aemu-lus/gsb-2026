<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Vérifie que l'utilisateur est connecté et, si précisé, qu'il possède l'un des rôles autorisés.
     *
     * @param list<string>|null $rolesAutorises Rôles autorisés (null = tout utilisateur connecté).
     * @return RedirectResponse|null Une redirection si l'accès est refusé, null sinon.
     */
    protected function verifier_acces(?array $rolesAutorises = null): ?RedirectResponse
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        if ($rolesAutorises !== null && !in_array(session()->get('role'), $rolesAutorises, true)) {
            return redirect()->to('/Accueil')->with('erreurs', 'Cette page est réservée aux comptables.');
        }

        return null;
    }
}
