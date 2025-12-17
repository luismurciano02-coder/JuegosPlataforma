<?php

namespace App\Controller;

use App\Entity\Videojuego;
use App\Form\VideojuegoType;
use App\Repository\VideojuegoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/videojuego')]
final class VideojuegoController extends AbstractController
{
    #[Route(name: 'app_videojuego_index', methods: ['GET'])]
    public function index(VideojuegoRepository $videojuegoRepository): Response
    {
        return $this->render('videojuego/index.html.twig', [
            'videojuegos' => $videojuegoRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_videojuego_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $videojuego = new Videojuego();
        $form = $this->createForm(VideojuegoType::class, $videojuego);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($videojuego);
            $entityManager->flush();

            return $this->redirectToRoute('app_videojuego_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('videojuego/new.html.twig', [
            'videojuego' => $videojuego,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_videojuego_show', methods: ['GET'])]
    public function show(Videojuego $videojuego): Response
    {
        return $this->render('videojuego/show.html.twig', [
            'videojuego' => $videojuego,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_videojuego_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Videojuego $videojuego, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(VideojuegoType::class, $videojuego);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_videojuego_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('videojuego/edit.html.twig', [
            'videojuego' => $videojuego,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_videojuego_delete', methods: ['POST'])]
    public function delete(Request $request, Videojuego $videojuego, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$videojuego->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($videojuego);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_videojuego_index', [], Response::HTTP_SEE_OTHER);
    }
}
