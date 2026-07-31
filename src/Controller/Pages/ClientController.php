<?php

namespace App\Controller\Pages;

use App\Entity\Ticket;
use App\Form\TicketRequestType;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ClientController extends AbstractController
{
    #[Route('/pages/client', name: 'app_client', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        EntityManagerInterface $entityManager,
        CategorieRepository $categorieRepository
    ): Response {
        $ticket = new Ticket();
        $form = $this->createForm(TicketRequestType::class, $ticket);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $ticket->setDateOuverture(new \DateTimeImmutable());

            $entityManager->persist($ticket);
            $entityManager->flush();

            return $this->redirectToRoute('app_client');
        }

      

        return $this->render('pages/client.html.twig', [
            'clientForm' => $form->createView(),
            
        ]);
    }
}