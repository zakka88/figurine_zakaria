<?php

namespace App\Controller;

use App\Form\FigurineType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FigurineController extends AbstractController
{
    #[Route('/figurine', name: 'app_figurine_index')]
    public function index(Request $request): Response
    {
        return $this->render('figurine/index.html.twig');
    }

    #[Route('/figurine/create', name: 'app_figurine_create')]
    public function create(Request $request): Response
    {
        // Creiamo il form a partire dal FigurineType
        $form = $this->createForm(FigurineType::class);

        // Gestione della richiesta
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Qui normalmente salvi i dati nel database con Doctrine
            // $data = $form->getData();

            $this->addFlash('success', 'Figurina creata con successo!');

            return $this->redirectToRoute('app_figurine_index');
        }

        // Passiamo il form al template
        return $this->render('figurine/create.html.twig', [
            'form' => $form->createView(), // 👈 fondamentale
        ]);
    }

    #[Route('/figurine/{id}', name: 'app_figurine_show', requirements: ['id'=> '\d+'])]
    public function show(Request $request, int $id): Response
    {
        return $this->render('figurine/show.html.twig', [
            'id' => $id,
            'user' => [
                "firstname" => "Zakaria",
                "lastname" => "Benamar"
            ]
        ]);
    }

    #[Route('/figurine/{id}/edit', name: 'app_figurine_edit')]
    public function edit(): Response
    {
        return $this->render('figurine/edit.html.twig');
    }

    #[Route('/figurine/{id}/delete', name: 'app_figurine_delete')]
    public function delete(): Response
    {
        return $this->render('figurine/delete.html.twig');
    }
}
