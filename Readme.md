# CuistoBook

Application web de recettes de cuisine.

Les visiteurs peuvent consulter les recettes et leurs commentaires. Les utilisateurs connectés peuvent ajouter des recettes (avec une image) et commenter. Les administrateurs gèrent les catégories et peuvent modérer les commentaires.

## Fonctionnalités

- **3 CRUD** :
  - Recettes (création, modification, suppression, détail, upload d'image)
  - Catégories (réservé à l'administrateur)
  - Commentaires sur les recettes (modification et suppression par l'auteur ou l'administrateur)
- **Upload de fichier** : image d'une recette (jpg, png, webp, 2 Mo maximum), renommée et stockée dans `public/uploads/recipes/`
- **Authentification sécurisée** : formulaire de connexion, mots de passe hachés, protection CSRF
- **Rôles** : `ROLE_USER` (utilisateur connecté) et `ROLE_ADMIN` (administrateur)
- **Tests** : tests unitaires et fonctionnels avec PHPUnit

## Prérequis

- PHP 8.2 ou plus, avec les extensions : `pdo_mysql`, `mbstring`, `fileinfo`, `intl`, `xml`, `ctype`, `iconv`
- Composer
- MySQL ou MariaDB
- (Optionnel) Symfony CLI

## Installation

1. Cloner le dépôt puis installer les dépendances :

```bash
git clone git clone https://github.com/DiegoMoraneta/Symfony-CuistoBook
cd CuistoBook
composer install
```

2. Créer le fichier `.env.local` à la racine et y définir la connexion à la base de données (adapter l'utilisateur, le mot de passe, le port et la version du serveur) :

```dotenv
DATABASE_URL="mysql://root:@127.0.0.1:3306/cuistobook?serverVersion=10.4.27-MariaDB&charset=utf8mb4"
```

> Le fichier `.env.local` n'est pas versionné : il contient la configuration propre à chaque machine.

3. Créer la base, appliquer les migrations et charger les données de démonstration (comptes, catégories, recettes, commentaires) en une seule commande :

```bash
composer setup
```

4. Lancer le serveur :

```bash
symfony serve
```

ou, sans Symfony CLI :

```bash
php -S 127.0.0.1:8000 -t public
```

L'application est disponible sur http://127.0.0.1:8000.


## Comptes de démonstration

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | `admin@cuistobook.fr` | `admin123` |
| Utilisateur | `test@cuistobook.fr` | `123456` |

Les fixtures créent aussi 4 catégories, 11 recettes et quelques commentaires pour que le site ne soit pas vide au premier lancement.

## Droits d'accès

| Action | Visiteur | Utilisateur | Administrateur |
|---|---|---|---|
| Voir les recettes, catégories et commentaires | oui | oui | oui |
| Ajouter / modifier / supprimer une recette | non | oui | oui |
| Commenter | non | oui | oui |
| Modifier / supprimer un commentaire | non | le sien | tous |
| Ajouter / modifier / supprimer une catégorie | non | non | oui |

Les suppressions sont protégées par un token CSRF. Une catégorie qui contient des recettes ne peut pas être supprimée.

## Tests

```bash
php bin/phpunit
```

- `tests/Twig/AppExtensionTest.php` : tests unitaires du filtre Twig `duree`
- `tests/Controller/PageTest.php` : tests fonctionnels (page accessible, redirection vers `/login` pour un visiteur non connecté)

## Structure du projet

```
src/
├── Controller/     # RecipeController, CategoryController, CommentController, SecurityController, ...
├── Entity/         # Recipe, Category, Comment, User
├── Form/           # RecipeType, CategoryType, CommentType
├── Repository/
├── DataFixtures/   # comptes de démonstration
└── Twig/           # AppExtension (filtre « duree »)
templates/
├── base.html.twig
├── partials/       # menu
├── macros/         # carte de recette
├── recipe/ category/ comment/ security/
tests/
├── Twig/
└── Controller/
migrations/
```

## Sécurité

- Mots de passe hachés (`password_hashers: auto`)
- Firewall Symfony avec `form_login` et `logout`
- Token CSRF sur le formulaire de connexion et sur toutes les suppressions
- Contrôle d'accès dans les contrôleurs (`denyAccessUnlessGranted`) et dans les templates (`is_granted`)
- Upload contrôlé : type MIME (jpg, png, webp) et taille limitée, nom de fichier nettoyé et rendu unique

## Données personnelles (RGPD)

Les seules données personnelles collectées sont l'adresse email et le mot de passe (haché) des comptes utilisateurs, ainsi que les commentaires publiés. Elles servent uniquement au fonctionnement du site. Voir la page « Mentions légales / RGPD » de l'application.
