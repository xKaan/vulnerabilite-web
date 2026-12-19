Lancer :
```bash
docker compose build
docker compose up -d
```

Il faut après remplir la base de données, pour cela, entrer dans l’image `vulnerable-symfony-php` en lançant :
```bash
docker compose exec -it vulnerable-symfony-php bash
```

Une fois dans l’image, copier le paragraphe complet des commandes suivantes qui vont se lancer en une fois :
```bash
grep -qs '^APP_SECRET=.' .env.local || echo "APP_SECRET=$(php -r 'echo bin2hex(random_bytes(16));')" >> .env.local &&
composer require --dev doctrine/doctrine-fixtures-bundle &&
composer install &&
php bin/console d:d:c --if-not-exists && 
php bin/console d:s:u --force &&
php bin/console d:f:l &&
npm i && 
npm run dev &&
php bin/console importmap:install &&
php bin/console asset-map:compile
```
*Les deux dernières commandes compilent les assets servis en production (le site tourne en `prod`) ; sans elles, toutes les pages renvoient une erreur 500.*
*La première commande génère un `APP_SECRET` aléatoire dans `.env.local` (non versionné) : les vrais secrets ne vont jamais dans `.env`.*
*Écrire `yes` quand c’est demandé.*

Quitter le conteneur avec `exit`.


1. Vous pouvez créer un compte sur chaque application :
    - http://localhost/
