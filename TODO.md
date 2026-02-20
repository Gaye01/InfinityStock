# Infinity Service - Gestion de Stock Laravel

## Plan de développement

### 1. Commandes Terminal pour créer le projet
- [ ] Création du projet Laravel
- [ ] Installation des packages nécessaires (JWT, etc.)

### 2. Base de données - Migrations
- [x] Migration users
- [x] Migration categories
- [x] Migration warehouses
- [x] Migration suppliers
- [x] Migration products
- [x] Migration stock_movements
- [ ] Migration password_resets (JWT)

### 3. Modèles Eloquent avec relations
- [x] Warehouse model
- [x] Supplier model
- [x] Product model
- [x] StockMovement model

### 4. Contrôleurs API
- [x] AuthController (register, login, logout, profile)
- [ ] CategoryController
- [ ] WarehouseController
- [ ] SupplierController
- [ ] ProductController
- [ ] StockMovementController
- [ ] DashboardController

### 5. Services et Repositories
- [ ] ProductService
- [ ] StockService
- [ ] DashboardService
- [ ] ProductRepository
- [ ] StockRepository

### 6. Middleware
- [ ] JWT Authentication middleware
- [ ] Role middleware

### 7. Routes API
- [ ] api.php routes

### 8. Seeders
- [x] UsersSeeder
- [x] CategoriesSeeder
- [ ] WarehousesSeeder
- [ ] SuppliersSeeder
- [ ] ProductsSeeder
- [ ] StockMovementsSeeder

### 9. Validation et Gestion d'erreurs
- [x] Form Requests (Auth)
- [ ] API Response trait
- [ ] Exception Handler

### 10. Fichiers de configuration
- [ ] .env example
- [ ] jwt.php config
