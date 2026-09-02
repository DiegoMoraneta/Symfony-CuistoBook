<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'message' => 'Welcome to your new controller!',
        ]);
    }

    #[Route('/about', name: 'app_about')]
    public function about(): Response
    {
        return $this->render('home/about.html.twig');
    }

    #[Route('/hello/{name}', name: 'app_hello')]
    public function hello(string $name): Response
    {
        return $this->render('home/hello.html.twig', [
            'name' => ucfirst($name),
        ]);
    }

    #[Route('/random', name: 'app_random')]
    public function random(): Response
    {
        $quotes = [
            "La cuisine est l'art de transformer des instants en souvenirs.",
            "Un repas sans fromage est comme une journée sans soleil.",
            "Cuisiner, c'est aimer deux fois : les gens et la nourriture.",
            "La meilleure recette, c'est celle partagée avec ceux qu'on aime.",
        ];

        return $this->render('home/random.html.twig', [
            'quote' => $quotes[array_rand($quotes)],
        ]);
    }
}