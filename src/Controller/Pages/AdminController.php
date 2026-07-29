<?php

namespace App\Controller\Pages;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[Route('/pages/admin', name: 'app_admin')]
    public function index(): Response
    {
        return $this->render('pages/admin.html.twig', [
            'titre' => 'Espace Administrateur',
            'controller_name' => 'AdminController',
            'url_admin' => '/pages/admin', 
        'url_employe' => '/pages/employe',
        'url_home' =>'/'
        ]);
    }
}