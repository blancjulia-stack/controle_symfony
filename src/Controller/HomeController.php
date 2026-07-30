<?php


namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
      return $this->render('base.html.twig', [
        'titre' => 'Page d\'accueil',
        'contenu' => 'Bienvenue sur la page d\'accueil du site',
        'presentation_ticket' => 'Veuillez remplir le formulaire pour que nous puissions traiter votre demande',
        'url_admin' => '/pages/admin', 
        'url_employe' => '/pages/employe',
        'url_login' => '/security/login',
        'url_home' =>'/'
    ]);
    }
}