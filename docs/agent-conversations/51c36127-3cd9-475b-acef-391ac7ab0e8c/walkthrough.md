# El Dalil Backend - Implementation Walkthrough

I have successfully initialized the **El Dalil** backend with a **Modular DDD Architecture**, **Strict API-First** configuration, and implemented the core modules.

## Architecture & Infrastructure

### Modular Structure
The application avoids the default Laravel structure in favor of a Domain-Driven design:
- **Location**: `app/Modules/{Domain}/{Layer}`
- **Implemented Modules**:
    - `Geography` (Provinces, Areas)
    - `Auth` (Sanctum, RBAC)
    - `Merchants` (Stores, Products, Geospatial)
    - `Sales` (Orders, Transactions)
    - `Recruitment` (Jobs)

### API-First Configuration
- **Standardized Responses**: `ApiResponseTrait` provides uniform `success()` and `error()` JSON structures.
- **Strict Exception Handling**: `bootstrap/app.php` is configured to **force JSON responses** for all API exceptions, preventing HTML error leaks to the mobile app.

### Code Quality
- **Typed Code**: `declare(strict_types=1);` applied.
- **Enums**: PHP 8.1 Enums used for `OrderStatus` and `ProductType`.
- **Readonly DTOs**: PHP 8.2 `readonly` DTOs used for data transfer.
- **N+1 Prevention**: Service layer uses Eager Loading (e.g., `MerchantService::listMerchants`).

## Module Implementation Details

### 1. Geography Module
- **Endpoints**: `GET /api/geography/provinces`
- **Features**: Hierarchical location data (Provinces -> Areas -> Centers).

### 2. Auth Module
- **Endpoints**: `/register`, `/login`, `/me`, `/logout`.
- **Security**: Laravel Sanctum tokens. `User` model moved to `App\Modules\Auth\Models`.

### 3. Merchants Module
- **Endpoints**: `GET /api/merchants`, `GET /api/merchants/{id}`, `GET /api/merchants/products`.
- **Features**: 
    - Full Merchant Profile.
    - **Product Catalog API**: Search, Filter (Price, Category), Sort.
- **Logic**: Geospatial fields (`latitude`, `longitude`) ready for map queries.

### 4. Sales Module
- **Endpoints**: `POST /api/sales/orders` (Transactional), `GET /api/sales/orders`.
- **Logic**: Database Transactions ensure order integrity. Snapshots of product names/prices are stored in `order_details`.

### 5. Recruitment Module
- **Endpoints**: `GET /api/recruitment/jobs`, `POST /api/recruitment/jobs`.
- **Logic**: Simple job posting workflow linked to merchants.

## Verification
- **Database**: All migrations ran successfully (Total 10+ tables).
- **Routes**: Verified via `php artisan route:list`.
- **API**: Tested endpoint structure.

## Next Steps
- **Seeders**: Expand seeders for Merchants and Products.
- **Unit Tests**: Add PHPUnit/Pest tests for Services.
- **Admin Panel**: Build the Web Dashboard endpoints (Admin authentication is ready).
