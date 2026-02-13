# Implementation Plan - Public Product Catalog API

## Goal Description
Implement a scalable `GET /api/products` endpoint for the Mobile App to search, filter, and sort products.

## User Review Required
> [!NOTE]
> Chosen Module: `app/Modules/Merchants` to keep Product logic cohesive.

## Proposed Changes

### Merchants Module (`app/Modules/Merchants`)

#### [NEW] [ProductFilterDTO.php](file:///c:/xampp/htdocs/El_Daleel/app/Modules/Merchants/DTOs/ProductFilterDTO.php)
- **Purpose**: Type-safe container for search parameters.
- **Properties**: `search`, `categoryId`, `price_min`, `price_max`, `provinceId`, `sort`.

#### [NEW] [ProductRepository.php](file:///c:/xampp/htdocs/El_Daleel/app/Modules/Merchants/Repositories/ProductRepository.php)
- **Purpose**: Encapsulate Eloquent query logic.
- **Methods**: `getFilteredProducts(ProductFilterDTO $dto)`.
- **Features**: Eager loading (`merchant`, `category`), Filtering (Where clauses, Relationship filtering for Province), Sorting.

#### [NEW] [ProductResource.php](file:///c:/xampp/htdocs/El_Daleel/app/Modules/Merchants/Http/Resources/ProductResource.php)
- **Purpose**: Transform model to clean JSON.
- **Fields**: `id`, `name` (localized), `price`, `currency`, `image`, `merchant`.

#### [NEW] [CatalogController.php](file:///c:/xampp/htdocs/El_Daleel/app/Modules/Merchants/Http/Controllers/CatalogController.php)
- **Purpose**: Handle API request/response.
- **Logc**: `Request` -> `DTO` -> `Repository` -> `Resource`.

#### [MODIFY] [api.php](file:///c:/xampp/htdocs/El_Daleel/app/Modules/Merchants/Routes/api.php)
- Register `GET /products` route.

## Verification Plan
### Automated Tests
- Test endpoint `GET /api/merchants/products` (or just `/api/products` via generic route group).
- Verify filters work (price range, category).
- Verify eager loading via Laravel Debugbar or strict mode (if enabled).

### Manual Verification
- `php artisan route:list` to check route registration.
- Curl/Postman request to endpoint.
