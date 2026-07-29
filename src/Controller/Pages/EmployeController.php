<?php

namespace App\Controller\Pages;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EmployeController extends AbstractController
{
    #[Route('/pages/employe', name: 'app_employe')]
    public function index(): Response
    {
        return $this->render('pages/employe.html.twig', [
               'titre' => 'Espace Employé',
            'controller_name' => 'EmployeController',
            'url_admin' => '/pages/admin', 
        'url_employe' => '/pages/employe',
        'url_home' =>'/'
        ]);
    }
}
