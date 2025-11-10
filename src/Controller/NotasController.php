<?php

namespace App\Controller;

use App\Entity\Notas;
use App\Form\NotasType;
use App\Repository\NotasRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/notas')]
final class NotasController extends AbstractController
{
    #[Route(name: 'app_notas_index', methods: ['GET'])]
    public function index(NotasRepository $notasRepository): Response
    {
        return $this->render('notas/index.html.twig', [
            'notas' => $notasRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_notas_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $nota = new Notas();
        $form = $this->createForm(NotasType::class, $nota);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($nota);
            $entityManager->flush();

            return $this->redirectToRoute('app_notas_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('notas/new.html.twig', [
            'nota' => $nota,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_notas_show', methods: ['GET'])]
    public function show(Notas $nota): Response
    {
        return $this->render('notas/show.html.twig', [
            'nota' => $nota,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_notas_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Notas $nota, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(NotasType::class, $nota);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_notas_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('notas/edit.html.twig', [
            'nota' => $nota,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_notas_delete', methods: ['POST'])]
    public function delete(Request $request, Notas $nota, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$nota->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($nota);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_notas_index', [], Response::HTTP_SEE_OTHER);
    }
}
