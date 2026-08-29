<?php


namespace App\Controller;

use App\Entity\Ticket;
use App\Form\TicketRequestType;
use App\Repository\EtatRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
    //CREATION NVX TICKET-------------------------------------------------------------------------------------
{#[Route('/', name: 'app_client')]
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
            $ticket->setEtat($etatObj);

            $entityManager->persist($ticket);
            $entityManager->flush();

            $this->addFlash('success', 'Votre ticket a bien été transmis.');
        } catch (\Exception $e) {
            $this->addFlash('error', "Votre ticket n'a pas été transmis.");
        }

        return $this->redirectToRoute('app_client');
    }

    return $this->render('index.html.twig', [
        'clientForm' => $form->createView(),
 
        'titre' => 'Page d\'accueil',
        'contenu' => 'Bienvenue sur la page d\'accueil du site',
        'presentation_ticket' => 'Veuillez remplir le formulaire pour que nous puissions traiter votre demande',
        'url_admin' => '/pages/admin', 
        'url_employe' => '/pages/employe',
        'url_login' => '/security/login',
        'url_home' =>'/'   ]);
}}
  
