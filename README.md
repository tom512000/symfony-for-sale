# PHP SYMFONY - SYMFONY-FOR-SALE

## Auteurs
- SIKORA Tom 
- CHAFEI Najib

## Professeur référent
- JONQUET Antoine

## Installation / Configuration
1. Cloner le projet
    ```shell
    git clone https://iut-info.univ-reims.fr/gitlab/chaf0020/symfony-for-sale
    ```
2. Lancer le serveur
    ```shell
    symfony local:server:start
    ```
3. Installer les dépendances
    ```shell
    composer install
    ```
4. Créer la base de données
    ```shell
   composer db
    ```

## Scripts Composer
- `start`: Start the Symfony local web server.
- `test:csfixer`: Check coding standards with PHP CS Fixer.
- `fix:csfixer`: Fix coding standards with PHP CS Fixer.
- `test:phpstan`: Check PHPStan static analysis.
- `test:twig`: Check Twig templates syntax.
- `fix:twig`: Fix Twig templates syntax.
- `test:yaml`: Check YAML syntax.
- `test`: Run all tests.
- `db`: Create the database and load fixtures.
