<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Comment;
use App\Entity\Recipe;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $this->loadUsers($manager);
        $manager->flush();

        $this->loadRecipes($manager);
        $manager->flush();
    }

    private function loadUsers(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $repo = $manager->getRepository(User::class);

        if (!$repo->findOneBy(['email' => 'test@cuistobook.fr'])) {
            $testUser = new User();
            $testUser->setEmail('test@cuistobook.fr');
            $testUser->setRoles(['ROLE_USER']);
            $testUser->setPassword($this->passwordHasher->hashPassword($testUser, '123456'));
            $manager->persist($testUser);

            for ($i = 0; $i < 4; $i++) {
                $user = new User();
                $user->setEmail($faker->unique()->email());
                $user->setRoles(['ROLE_USER']);
                $user->setPassword($this->passwordHasher->hashPassword($user, '123456'));
                $manager->persist($user);
            }
        }

        if (!$repo->findOneBy(['email' => 'admin@cuistobook.fr'])) {
            $admin = new User();
            $admin->setEmail('admin@cuistobook.fr');
            $admin->setRoles(['ROLE_ADMIN']);
            $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
            $manager->persist($admin);
        }
    }

    private function loadRecipes(ObjectManager $manager): void
    {
        $categoryRepo = $manager->getRepository(Category::class);
        $recipeRepo = $manager->getRepository(Recipe::class);
        $userRepo = $manager->getRepository(User::class);

        $categories = [];
        foreach (['Entrées', 'Plats', 'Desserts', 'Boissons'] as $nom) {
            $category = $categoryRepo->findOneBy(['nom' => $nom]);
            if (!$category) {
                $category = new Category();
                $category->setNom($nom);
                $manager->persist($category);
            }
            $categories[$nom] = $category;
        }


        $recipes = [
            ['Velouté de potiron', 'Un velouté onctueux de potiron et de crème, parfait pour les soirées d\'automne.', 35, 'Facile', false, 'Entrées'],
            ['Salade de chèvre chaud', 'Des toasts de fromage de chèvre grillés sur un lit de salade, noix et miel.', 20, 'Facile', false, 'Entrées'],
            ['Bœuf bourguignon', 'Le grand classique : bœuf mijoté longuement au vin rouge avec carottes et lardons.', 180, 'Difficile', true, 'Plats'],
            ['Gratin dauphinois', 'Des pommes de terre fondantes cuites dans la crème et l\'ail, dorées au four.', 75, 'Moyen', false, 'Plats'],
            ['Poulet rôti aux herbes', 'Un poulet doré et juteux, parfumé au thym, au romarin et au citron.', 90, 'Facile', true, 'Plats'],
            ['Risotto aux champignons', 'Un risotto crémeux aux champignons de Paris et au parmesan.', 40, 'Moyen', false, 'Plats'],
            ['Tarte Tatin', 'La célèbre tarte aux pommes caramélisées, renversée à la sortie du four.', 70, 'Moyen', true, 'Desserts'],
            ['Mousse au chocolat', 'Une mousse légère et intense, préparée avec seulement trois ingrédients.', 30, 'Facile', true, 'Desserts'],
            ['Crème brûlée', 'Une crème à la vanille recouverte d\'une fine croûte de sucre caramélisé.', 60, 'Moyen', false, 'Desserts'],
            ['Citronnade maison', 'Une boisson fraîche au citron pressé, à la menthe et au sucre de canne.', 10, 'Facile', false, 'Boissons'],
            ['Chocolat chaud onctueux', 'Un vrai chocolat chaud épais, préparé avec du chocolat noir et du lait entier.', 15, 'Facile', false, 'Boissons'],
        ];

        $comments = [
            'Bœuf bourguignon' => [
                ['test@cuistobook.fr', 'Un vrai délice, toute la famille a adoré !', 5],
                ['admin@cuistobook.fr', 'Pensez à le préparer la veille, il est encore meilleur le lendemain.', 3],
            ],
            'Tarte Tatin' => [
                ['test@cuistobook.fr', 'Facile à rater si le caramel est trop cuit, mais le résultat est superbe.', 2],
            ],
            'Mousse au chocolat' => [
                ['admin@cuistobook.fr', 'Rapide et efficace, parfait pour un dîner improvisé.', 1],
            ],
        ];

        foreach ($recipes as [$nom, $description, $duree, $difficulte, $populaire, $categorieNom]) {
            if ($recipeRepo->findOneBy(['nom' => $nom])) {
                continue;
            }

            $recipe = new Recipe();
            $recipe->setNom($nom);
            $recipe->setDescription($description);
            $recipe->setDuree($duree);
            $recipe->setDifficulte($difficulte);
            $recipe->setPopulaire($populaire);
            $recipe->setCategory($categories[$categorieNom]);
            $manager->persist($recipe);

            foreach ($comments[$nom] ?? [] as [$email, $texte, $jours]) {
                $author = $userRepo->findOneBy(['email' => $email]);
                if (!$author) {
                    continue;
                }

                $comment = new Comment();
                $comment->setContenu($texte);
                $comment->setCreatedAt(new \DateTimeImmutable("-$jours days"));
                $comment->setAuthor($author);
                $comment->setRecipe($recipe);
                $manager->persist($comment);
            }
        }
    }
}