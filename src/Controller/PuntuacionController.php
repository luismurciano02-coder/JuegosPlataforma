<?php

namespace App\Controller;

use App\Entity\Puntuacion;
use App\Form\PuntuacionType;
use App\Repository\PuntuacionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/puntuacion')]
final class PuntuacionController extends AbstractController
{
    #[Route(name: 'app_puntuacion_index', methods: ['GET'])]
    public function index(PuntuacionRepository $puntuacionRepository): Response
    {
        return $this->render('puntuacion/index.html.twig', [
            'puntuacions' => $puntuacionRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_puntuacion_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $puntuacion = new Puntuacion();
        $form = $this->createForm(PuntuacionType::class, $puntuacion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($puntuacion);
            $entityManager->flush();

            return $this->redirectToRoute('app_puntuacion_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('puntuacion/new.html.twig', [
            'puntuacion' => $puntuacion,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_puntuacion_show', methods: ['GET'])]
    public function show(Puntuacion $puntuacion): Response
    {
        return $this->render('puntuacion/show.html.twig', [
            'puntuacion' => $puntuacion,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_puntuacion_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Puntuacion $puntuacion, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PuntuacionType::class, $puntuacion);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_puntuacion_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('puntuacion/edit.html.twig', [
            'puntuacion' => $puntuacion,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_puntuacion_delete', methods: ['POST'])]
    public function delete(Request $request, Puntuacion $puntuacion, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$puntuacion->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($puntuacion);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_puntuacion_index', [], Response::HTTP_SEE_OTHER);
    }
}
