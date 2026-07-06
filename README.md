# 🎓 GestionEtud — v1.0

Application de gestion des étudiants développée avec **Symfony 6.4**.

## Fonctionnalités (v1)

- ✅ Lister tous les étudiants
- ✅ Rechercher un étudiant (nom, prénom, email)
- ✅ Ajouter un étudiant
- ✅ Voir le détail d'un étudiant
- ✅ Modifier un étudiant
- ✅ Supprimer un étudiant (avec confirmation CSRF)
- ✅ Validation des données (email unique, champs obligatoires)

## Prérequis

- PHP 8.1+
- Composer
- MySQL 8.0+
- Symfony CLI (recommandé)

## Installation

```bash
# 1. Installer les dépendances
composer install

# 2. Configurer la base de données dans .env
DATABASE_URL="mysql://user:password@127.0.0.1:3306/student_db?serverVersion=8.0"

# 3. Créer la base de données
php bin/console doctrine:database:create

# 4. Exécuter les migrations
php bin/console doctrine:migrations:migrate

# 5. Lancer le serveur
symfony serve
# ou
php -S localhost:8000 -t public/
```

## Structure du projet

```
src/
├── Controller/
│   ├── HomeController.php      # Redirection vers la liste
│   └── StudentController.php   # CRUD complet
├── Entity/
│   └── Student.php             # Entité avec validations
├── Form/
│   └── StudentType.php         # Formulaire étudiant
└── Repository/
    └── StudentRepository.php   # Requêtes personnalisées

templates/
├── base.html.twig              # Layout principal (Bootstrap 5)
└── student/
    ├── index.html.twig         # Liste + recherche
    ├── show.html.twig          # Détail
    ├── new.html.twig           # Création
    └── edit.html.twig          # Modification
```

## Entité Student

| Champ       | Type     | Obligatoire | Description          |
|-------------|----------|-------------|----------------------|
| id          | int      | auto        | Identifiant          |
| firstName   | string   | ✅          | Prénom               |
| lastName    | string   | ✅          | Nom                  |
| email       | string   | ✅          | Email (unique)       |
| birthDate   | date     | ❌          | Date de naissance    |
| filiere     | string   | ❌          | Filière d'études     |
| createdAt   | datetime | auto        | Date d'inscription   |
