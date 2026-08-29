<?php

namespace App\Controller\Pages;


use App\Form\TicketEditType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\EtatRepository;
use App\Repository\TicketRepository;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]

final class AdminController extends AbstractController
{
    #[Route('/pages/admin', name: 'app_admin', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        TicketRepository $ticketRepository,
        EtatRepository $etatRepository,
        EntityManagerInterface $entityManager
    ): Response {
        //  Filtrage de la liste par état ------------------------------------------------------------------------------------------------------------------------------------------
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
        $ticketAModifier = null;

        if ($ticketId) {
            $ticketAModifier = $ticketRepository->find($ticketId);

            if ($ticketAModifier) {
                $form = $this->createForm(TicketEditType::class, $ticketAModifier);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $etatChoisi = $form->get('etat')->getData();


                    if ($etatChoisi) {
                        $ticketAModifier->setEtat($etatChoisi);

                        if ($etatChoisi->getEtat() === 'Ferme') {
                            $ticketAModifier->setDateCloture(new \DateTimeImmutable());
                        }
                    }

                    $entityManager->flush();

                    $this->addFlash('success', 'Le ticket a bien été mis à jour.');

                    return $this->redirectToRoute('app_admin');
                }
            }
        }

        return $this->render('pages/admin.html.twig', [
            'tickets' => $tickets,
            'etats' => $etats,
            'titre' => 'Espace Administrateur',
            'controller_name' => 'AdminController',
            'url_admin' => '/pages/admin',
            'url_employe' => '/pages/employe',
            'url_home' => '/',
            'ticketForm' => $form ? $form->createView() : null,
            'ticketAModifier' => $ticketAModifier,
        ]);
    }
}
