<?php

namespace App\Controller\Pages;

use App\Entity\Ticket;
use App\Form\TicketRequestType;
use App\Repository\EtatRepository; // 1. N'oublie pas d'importer le repository
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ClientController extends AbstractController
{#[Route('/pages/client', name: 'app_client', methods: ['GET', 'POST'])]
public function index(
    Request $request,
    EntityManagerInterface $entityManager,
    EtatRepository $etatRepository
): Response {
    $ticket = new Ticket();
    $form = $this->createForm(TicketRequestType::class, $ticket);

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $ticket->setDateOuverture(new \DateTimeImmutable());

        $etatObj = $etatRepository->find(1);

        if (!$etatObj) {
            $this->addFlash('error', "Votre ticket n'a pas été transmis.");
            return $this->redirectToRoute('app_client');
        }

        try {
            $ticket->setEtat($etatObj->getEtat());

            $entityManager->persist($ticket);
            $entityManager->flush();

            $this->addFlash('success', 'Votre ticket a bien été transmis.');
        } catch (\Exception $e) {
            $this->addFlash('error', "Votre ticket n'a pas été transmis.");
        }

        return $this->redirectToRoute('app_client');
    }

    return $this->render('pages/client.html.twig', [
        'clientForm' => $form->createView(),
    ]);
}}