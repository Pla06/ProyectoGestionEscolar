<?php

namespace App\Controller;

use App\Entity\Profesores;
use App\Form\ProfesoresType;
use App\Repository\ProfesoresRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/profesores')]
final class ProfesoresController extends AbstractController
{
    #[Route(name: 'app_profesores_index', methods: ['GET'])]
    public function index(ProfesoresRepository $profesoresRepository): Response
    {
        return $this->render('profesores/index.html.twig', [
            'profesores' => $profesoresRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_profesores_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $profesore = new Profesores();
        $form = $this->createForm(ProfesoresType::class, $profesore);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($profesore);
            $entityManager->flush();

            return $this->redirectToRoute('app_profesores_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('profesores/new.html.twig', [
            'profesore' => $profesore,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_profesores_show', methods: ['GET'])]
    public function show(Profesores $profesore): Response
    {
        return $this->render('profesores/show.html.twig', [
            'profesore' => $profesore,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_profesores_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Profesores $profesore, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ProfesoresType::class, $profesore);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_profesores_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('profesores/edit.html.twig', [
            'profesore' => $profesore,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_profesores_delete', methods: ['POST'])]
    public function delete(Request $request, Profesores $profesore, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$profesore->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($profesore);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_profesores_index', [], Response::HTTP_SEE_OTHER);
    }
}
