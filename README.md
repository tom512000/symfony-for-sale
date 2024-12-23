# PHP SYMFONY - SYMFONY-FOR-SALE

## Auteurs
- SIKORA Tom 
- CHAFEI Najib

## Professeur référent
- JONQUET Antoine

## Installation
1. Cloner le projet
   ```shell
   git clone https://iut-info.univ-reims.fr/gitlab/chaf0020/symfony-for-sale
   ```
2. Se déplacer dans la racine du projet
   ```shell
   cd symfony-for-sale
   ```
3. Installer les dépendances PHP
   ```shell
   composer install
   ```
4. Installer les dépendances JavaScript
   ```shell
   npm install
   ```

## Lancement du projet
1. Démarrer les conteneurs Docker
   ```shell
   docker compose up
   ```
2. Générer la base de données
   ```shell
   composer db
   ```
3. Lancer le serveur local
   ```shell
   composer start
   ```

## Scripts Composer
- `start`: Start the Symfony local web server.
- `stop`: Stop the Symfony local web server.
- `test:csfixer`: Check coding standards with PHP CS Fixer.
- `fix:csfixer`: Fix coding standards with PHP CS Fixer.
- `test:phpstan`: Check PHPStan static analysis.
- `test:twig`: Check Twig templates syntax.
- `fix:twig`: Fix Twig templates syntax.
- `test:yaml`: Check YAML syntax.
- `test:codeception`: Run Codeception tests.
- `test`: Run all tests.
- `db`: Create the database and load fixtures.
