# Commandes Terminal pour créer le projet Laravel

## 1. Création du projet Laravel

```
bash
# Créer un nouveau projet Laravel
composer create-project laravel/laravel infinity-stock "10.*"

# OU la dernière version
composer create-project laravel/laravel infinity-stock

# Entrer dans le répertoire
cd infinity-stock
```

## 2. Installation des packages nécessaires

```
bash
# JWT Authentication
composer require php-open-source-saver/jwt-auth

# UUID support
composer require ramsey/uuid

# Pour les migrations avec PostgreSQL
composer require laravel/postgresql-schema
```

## 3. Configuration JWT

```
bash
# Publier la configuration JWT
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"

# Générer la clé secrète JWT
php artisan jwt:secret
```

## 4. Configuration de la base de données (.env)

Modifier le fichier .env avec les configurations PostgreSQL :

```
env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=infinity_stock
DB_USERNAME=postgres
DB_PASSWORD=your_password

JWT_SECRET=your_jwt_secret
JWT_TTL=60
```

## 5. Migrations et Seeders

```
bash
# Créer les migrations
php artisan make:migration create_users_table
php artisan make:migration create_categories_table
php artisan make:migration create_warehouses_table
php artisan make:migration create_suppliers_table
php artisan make:migration create_products_table
php artisan make:migration create_stock_movements_table

# Exécuter les migrations
php artisan migrate

# Créer les seeders
php artisan make:seeder UserSeeder
php artisan make:seeder CategorySeeder
php artisan make:seeder WarehouseSeeder
php artisan make:seeder SupplierSeeder
php artisan make:seeder ProductSeeder
php artisan make:seeder StockMovementSeeder

# Exécuter les seeders
php artisan db:seed
```

## 6. Créer les contrôleurs

```
bash
php artisan make:controller Api/AuthController
php artisan make:controller Api/CategoryController
php artisan make:controller Api/WarehouseController
php artisan make:controller Api/SupplierController
php artisan make:controller Api/ProductController
php artisan make:controller Api/StockMovementController
php artisan make:controller Api/DashboardController
```

## 7. Créer les Services et Repositories

```
bash
php artisan make:service ProductService
php artisan make:service StockService
php artisan make:service DashboardService
php artisan make:repository ProductRepository
php artisan make:repository StockRepository
```

## 8. Créer les Middleware

```
bash
php artisan make:middleware JwtMiddleware
php artisan make:middleware RoleMiddleware
```

## 9. Créer les Form Requests

```
bash
php artisan make:request StoreProductRequest
php artisan make:request UpdateProductRequest
php artisan make:request StoreStockMovementRequest
```

## 10. Lancer le serveur

```
bash
php artisan serve
```

## 11. Commandes utiles

```
bash
# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Recharger les configurations
php artisan config:cache

# Liste des routes
php artisan route:list

# Tester l'API
php artisan tinker
