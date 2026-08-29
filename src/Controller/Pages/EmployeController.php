<?php

namespace App\Controller\Pages;

use App\Form\TicketForEmployeType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\EtatRepository;
use App\Repository\TicketRepository;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_EMPLOYE')]
final class EmployeController extends AbstractController
{
    #[Route('/pages/employe', name: 'app_employe')]
    public function index( Request $request,
        TicketRepository $ticketRepository,
        EtatRepository $etatRepository,
        EntityManagerInterface $entityManager): Response

         //  Filtrage de la liste par état ------------------------------------------------------------------------------------------------------------------------------------------
    {
        $etatFiltreId = $request->query->get('etat');
         
        if ($etatFiltreId) {
            $etatFiltreObj = $etatRepository->find($etatFiltreId);
            if ($etatFiltreObj) {
                $tickets = $ticketRepository->findBy(['etat' => $etatFiltreObj]);
            } else {
                $tickets = [];
            }
        } else {
            $tickets = $ticketRepository->findAll();
        }
        $etats = $etatRepository->findAll();

         //  Gestion du formulaire d'édition -------------------------------------------------------------------------------------------------------------------------------------------------------
           $ticketId = $request->query->get('id');
        $form = null;
        $ticketForEmploye = null;

        if ($ticketId) {
            $ticketForEmploye = $ticketRepository->find($ticketId);

            if ($ticketForEmploye) {
                $form = $this->createForm(TicketForEmployeType::class, $ticketForEmploye);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $etatChoisi = $form->get('etat')->getData();


                    if ($etatChoisi) {
                        $ticketForEmploye->setEtat($etatChoisi);

                       
                    }

                    $entityManager->flush();

                    $this->addFlash('success', 'Le ticket a bien été mis à jour.');

                    return $this->redirectToRoute('app_employe');
                }
            }
        }
        return $this->render('pages/employe.html.twig', [
            'titre' => 'Espace Employé',
            'controller_name' => 'EmployeController',
            'url_admin' => '/pages/admin',
            'url_employe' => '/pages/employe',
            'url_home' => '/',
            'tickets' => $tickets,
            'etats' => $etats,
             'ticketForm' => $form ? $form->createView() : null,
            'ticketForEmploye' => $ticketForEmploye,
        ]);
    }
}
