<?php

namespace App\DataFixtures;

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

        $manager->flush();
    }
}