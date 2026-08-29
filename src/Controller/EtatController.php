<?php

namespace App\Controller;

use App\Entity\Etat;
use App\Form\EtatType;
use App\Repository\EtatRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
//
#[IsGranted('ROLE_ADMIN')]
#[Route('/etat')]
final class EtatController extends AbstractController
{
    #[Route(name: 'app_etat_index', methods: ['GET'])]
    public function index(EtatRepository $etatRepository): Response
    {
        return $this->render('etat/index.html.twig', [
            'etats' => $etatRepository->findAll(),
        ]);
    }
//NEW----------------------------------------------------------------------------------------------------
    #[Route('/new', name: 'app_etat_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $etat = new Etat();
        $form = $this->createForm(EtatType::class, $etat);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $entityManager->persist($etat);
                $entityManager->flush();

                $this->addFlash('success', "L'état a bien été créé !");

                return $this->redirectToRoute('app_etat_index', [], Response::HTTP_SEE_OTHER);
            }

            // Déclenché uniquement si le formulaire est soumis MAIS invalide
            $this->addFlash('error', 'Impossible de créer le nouvel état, vérifiez les erreurs du formulaire.');
        }

        return $this->render('etat/new.html.twig', [
            'etat' => $etat,
            'form' => $form,
        ]);
    }
//SHOW------------------------------------------------------------------------------------------------------
    #[Route('/{id}', name: 'app_etat_show', methods: ['GET'])]
    public function show(Etat $etat): Response
    {
        return $this->render('etat/show.html.twig', [
            'etat' => $etat,
        ]);
    }
//EDIT-------------------------------------------------------------------------------------------------
    #[Route('/{id}/edit', name: 'app_etat_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Etat $etat, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EtatType::class, $etat);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $entityManager->flush();

                $this->addFlash('success', "L'état a bien été modifié !");

                return $this->redirectToRoute('app_etat_index', [], Response::HTTP_SEE_OTHER);
            }

            $this->addFlash('error', 'Impossible de modifier cet état, vérifiez les erreurs du formulaire.');
        }

        return $this->render('etat/edit.html.twig', [
            'etat' => $etat,
            'form' => $form,
        ]);
    }
//DELETE-----------------------------------------------------------------------------------------------
    #[Route('/{id}', name: 'app_etat_delete', methods: ['POST'])]
    public function delete(Request $request, Etat $etat, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$etat->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($etat);
            $entityManager->flush();

            $this->addFlash('success', "L'état a bien été supprimé !");
        } else {
            $this->addFlash('error', 'Jeton CSRF invalide, suppression impossible.');
        }

        return $this->redirectToRoute('app_etat_index', [], Response::HTTP_SEE_OTHER);
    }
}
