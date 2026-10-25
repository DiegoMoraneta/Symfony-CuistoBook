<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Form\CommentType;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CommentController extends AbstractController
{
    #[Route('/comments/{id}/edit', name: 'app_comment_edit')]
    public function edit(Request $request, ManagerRegistry $doctrine, Comment $comment): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $this->checkOwner($comment);

        $form = $this->createForm(CommentType::class, $comment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $doctrine->getManager()->flush();

            return $this->redirectToRoute('app_recipe_show', ['id' => $comment->getRecipe()->getId()]);
        }

        return $this->render('comment/edit.html.twig', [
            'form' => $form,
            'comment' => $comment,
        ]);
    }

    #[Route('/comments/{id}/delete', name: 'app_comment_delete', methods: ['POST'])]
    public function delete(Request $request, ManagerRegistry $doctrine, Comment $comment): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $this->checkOwner($comment);

        if (!$this->isCsrfTokenValid('delete_comment' . $comment->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF invalide.');
        }

        $recipeId = $comment->getRecipe()->getId();

        $em = $doctrine->getManager();
        $em->remove($comment);
        $em->flush();

        return $this->redirectToRoute('app_recipe_show', ['id' => $recipeId]);
    }

    private function checkOwner(Comment $comment): void
    {
        if ($comment->getAuthor() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Ce commentaire ne vous appartient pas.');
        }
    }
}