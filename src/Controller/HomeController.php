<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(
        Request $request,
        ProductRepository $productRepository,
        CategoryRepository $categoryRepository,
    ): Response {
        $collectionId = $request->query->getInt('collection') ?: null;
        $topOnly = $request->query->getBoolean('top');

        return $this->render('home/index.html.twig', [
            'products' => $productRepository->findForCatalog($collectionId, $topOnly),
            'collections' => $categoryRepository->findAll(),
            'activeCollection' => $collectionId,
            'topOnly' => $topOnly,
        ]);
    }
}
