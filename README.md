# Backend-Test
Backend projet test Djoli

## Prérequis
- Node.js ≥ 14
- Yarn ou npm
- PHP ≥ 8.0
- Composer

## Lancement du Backend (Laravel)
```bash
cd djoli
composer install
cp .env.example .env
php artisan key:generate
php artisan serve --port=8000
```

## Documentation de l'Usage de l'IA
### Utilisation de Gemini
Prompt : "génère le code de migration Laravel pour les tables 'orders' et 'order_items', incluant la relation one-to-many."
Création du Schéma DB : Obtention du code pour les fichiers de migration, assurant que la table order_items possède une clé étrangère (order_id) vers la table orders.
Assure que les données stockées peuvent être correctement récupérées par fetchOrderById (lecture des articles liés à la commande).

Prompt : "comment configurer les routes Laravel pour un contrôleur de ressource 'OrderController' et comment autoriser les requêtes CORS pour les appels en provenance de localhost:5173?"
Mise en Place de l'API CRUD : Définition des routes RESTful (apiResource) et configuration rapide du middleware CORS