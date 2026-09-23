<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RecipeController extends AbstractController
{
    #[Route('/recipes', name: 'app_recipe_index')]
    public function index(): Response
    {
        $recipes = [
            [
                'nom' => 'Sammich',
                'description' => 'Pain, jambon, fromage',
                'duree' => 15,
                'populaire' => true,
            ],
            [
                'nom' => 'arepa',
                'description' => 'Maïs, viande, fromage',
                'duree' => 45,
                'populaire' => false,
            ],

            [
                'nom' => 'Tacos',
                'description' => 'Tortilla, viande, légumes',
                'duree' => 30,
                'populaire' => true,
            ],

            [
                'nom' => 'Pizza',
                'description' => 'Pâte, sauce tomate, fromage',
                'duree' => 90,
                'populaire' => true,
            ],

            [
                'nom' => 'Burger',
                'description' => 'Pain, viande, fromage, légumes',
                'duree' => 30,
                'populaire' => true,
            ],


            [
                'nom' => 'Salade',
                'description' => 'Laitue, tomates, concombres, vinaigrette',
                'duree' => 15,
                'populaire' => false,
            ],


            [
                'nom' => 'Pâtes',
                'description' => 'Pâtes, sauce, fromage',
                'duree' => 25,
                'populaire' => true,
            ],


            [
                'nom' => 'Soupe',
                'description' => 'Bouillon, légumes, viande',
                'duree' => 60,
                'populaire' => false,
            ],
            // ajouteer + de recettes
        ];

        return $this->render('recipe/index.html.twig', [
            'recipes' => $recipes,
        ]);
    }
}