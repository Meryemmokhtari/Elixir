<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CategoryController extends AbstractController
{
    #[Route('/collections', name: 'app_collections', methods: ['GET'])]
    public function browse(CategoryRepository $categoryRepository): Response
    {
        return $this->render('collection/browse.html.twig', [
            'collections' => $categoryRepository->findAll(),
        ]);
    }
}
