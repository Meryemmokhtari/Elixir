<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $data = [
            'Visage' => [
                'description' => 'Soins et maquillage pour un teint lumineux.',
                'products' => [
                    ['Baume teinté Nude', 'Hydratation légère et fini naturel.', 14.90, true],
                    ['Sérum éclat vitamine C', 'Unifie le teint et booste l\'éclat.', 28.50, true],
                    ['Mousse nettoyante douce', 'Nettoie sans dessécher.', 16.00, false],
                ],
            ],
            'Lèvres' => [
                'description' => 'Couleurs tendres et textures confortables.',
                'products' => [
                    ['Gloss rose poudré', 'Brillance subtile, non collant.', 12.90, true],
                    ['Rouge à lèvres velours', 'Tenue longue, fini matte doux.', 19.90, false],
                    ['Huile nourrissante', 'Répare et sublime les lèvres.', 11.50, true],
                ],
            ],
            'Corps' => [
                'description' => 'Rituels doux pour prendre soin de soi.',
                'products' => [
                    ['Lait corps pêche', 'Parfum délicat, peau soyeuse.', 22.00, false],
                    ['Gommage sucre rose', 'Exfoliation douce aux notes florales.', 18.90, true],
                    ['Brume parfumée', 'Fraîcheur florale au quotidien.', 24.00, false],
                ],
            ],
            'Ongles' => [
                'description' => 'Manucure simple et effet impeccable.',
                'products' => [
                    ['Vernis gel nude', 'Couleur universelle, séchage rapide.', 9.90, true],
                    ['Kit soin cuticules', 'Huile nourrissante et repousse-peau.', 15.90, false],
                ],
            ],
        ];

        foreach ($data as $collectionName => $collectionData) {
            $collection = (new Category())
                ->setName($collectionName)
                ->setDescription($collectionData['description']);

            $manager->persist($collection);

            foreach ($collectionData['products'] as [$title, $description, $price, $isTop]) {
                $product = (new Product())
                    ->setTitle($title)
                    ->setDescription($description)
                    ->setSellPrice($price)
                    ->setIsTop($isTop)
                    ->setCategory($collection);

                $manager->persist($product);
            }
        }

        $manager->flush();
    }
}
