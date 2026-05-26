<?php

namespace App\Controller;

use App\Model\CartItem;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use App\Service\CartHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    #[Route('/product/{id}', name: 'app_product_details', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function details(int $id, ProductRepository $productRepository): Response
    {
        $product = $productRepository->find($id);

        if (null === $product) {
            throw $this->createNotFoundException('Produit introuvable.');
        }

        return $this->render('product/details.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/collection/{id}', name: 'app_collection', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function byCollection(int $id, CategoryRepository $categoryRepository): Response
    {
        $collection = $categoryRepository->find($id);

        if (null === $collection) {
            throw $this->createNotFoundException('Collection introuvable.');
        }

        return $this->render('collection/show.html.twig', [
            'collection' => $collection,
            'products' => $collection->getProducts(),
        ]);
    }

    #[Route('/product/{id}/add-to-cart', name: 'app_add_to_cart', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function addToCart(int $id, ProductRepository $productRepository, CartHandler $cartHandler): Response
    {
        $product = $productRepository->find($id);

        if (null === $product) {
            throw $this->createNotFoundException('Produit introuvable.');
        }

        $product->getCategory()?->getName();

        $cartItem = new CartItem(
            (string) $product->getId(),
            $product,
            $product->getSellPrice(),
            1,
        );

        $cartHandler->add($cartItem);

        $this->addFlash('success', 'Produit ajouté au panier !');

        return $this->redirectToRoute('app_cart');
    }
}
