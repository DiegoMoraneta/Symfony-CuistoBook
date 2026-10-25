<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Entity\Recipe;
use App\Form\CommentType;
use App\Form\RecipeType;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

final class RecipeController extends AbstractController
{
    #[Route('/recipes', name: 'app_recipe_index')]
    public function index(ManagerRegistry $doctrine): Response
    {
        $recipes = $doctrine->getRepository(Recipe::class)->findAll();

        return $this->render('recipe/index.html.twig', [
            'recipes' => $recipes,
        ]);
    }

    #[Route('/recipes/new', name: 'app_recipe_new')]
    public function new(
        Request $request,
        ManagerRegistry $doctrine,
        SluggerInterface $slugger,
        #[Autowire('%kernel.project_dir%/public/uploads/recipes')] string $uploadDir,
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $recipe = new Recipe();
        $form = $this->createForm(RecipeType::class, $recipe);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handleImageUpload($recipe, $form->get('image')->getData(), $slugger, $uploadDir);

            $entityManager = $doctrine->getManager();
            $entityManager->persist($recipe); // signale l'objet comme nouveau, rien n'est écrit
            $entityManager->flush();          // c'est ici que le INSERT part en base

            return $this->redirectToRoute('app_recipe_show', ['id' => $recipe->getId()]);
        }

        return $this->render('recipe/new.html.twig', [
            'form' => $form,
            'success' => false,
        ]);
    }

    #[Route('/recipes/{id}/edit', name: 'app_recipe_edit')]
    public function edit(
        Request $request,
        ManagerRegistry $doctrine,
        Recipe $recipe,
        SluggerInterface $slugger,
        #[Autowire('%kernel.project_dir%/public/uploads/recipes')] string $uploadDir,
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $form = $this->createForm(RecipeType::class, $recipe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handleImageUpload($recipe, $form->get('image')->getData(), $slugger, $uploadDir);

            $doctrine->getManager()->flush(); // pas de persist() : l'objet est déjà suivi par Doctrine

            return $this->redirectToRoute('app_recipe_show', ['id' => $recipe->getId()]);
        }

        return $this->render('recipe/new.html.twig', [
            'form' => $form,
            'success' => false,
        ]);
    }

    #[Route('/recipes/{id}/delete', name: 'app_recipe_delete', methods: ['POST'])]
    public function delete(Request $request, ManagerRegistry $doctrine, Recipe $recipe): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        if (!$this->isCsrfTokenValid('delete_recipe' . $recipe->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF invalide.');
        }

        $entityManager = $doctrine->getManager();
        $entityManager->remove($recipe); // signale l'objet comme à supprimer
        $entityManager->flush();         // le DELETE part ici

        return $this->redirectToRoute('app_recipe_index');
    }

    #[Route('/recipes/{id}', name: 'app_recipe_show', requirements: ['id' => '\d+'])]
    public function show(Request $request, ManagerRegistry $doctrine, Recipe $recipe): Response
    {
        $form = null;

        if ($this->isGranted('IS_AUTHENTICATED_FULLY')) {
            $comment = new Comment();
            $form = $this->createForm(CommentType::class, $comment);
            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                $comment->setAuthor($this->getUser());
                $comment->setRecipe($recipe);
                $comment->setCreatedAt(new \DateTimeImmutable());

                $em = $doctrine->getManager();
                $em->persist($comment);
                $em->flush();

                return $this->redirectToRoute('app_recipe_show', ['id' => $recipe->getId()]);
            }
        }

        return $this->render('recipe/show.html.twig', [
            'recipe' => $recipe,
            'form' => $form,
        ]);
    }

    private function handleImageUpload(Recipe $recipe, ?UploadedFile $file, SluggerInterface $slugger, string $uploadDir): void
    {
        if ($file === null) {
            return;
        }

        $safeName = $slugger->slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $newName = $safeName . '-' . uniqid() . '.' . $file->guessExtension();

        $file->move($uploadDir, $newName);

        $recipe->setImageFilename($newName);
    }
}