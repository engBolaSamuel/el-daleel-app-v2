# El Dalil System Implementation Plan - Phase 2

## Goal Description
Implement the **Base Architecture** (Service-Repository Pattern) and use the **Geography Module** as the reference implementation.

## Proposed Changes
### Base Architecture (Core)
#### [NEW] [app/Core/BaseRepository.php](file:///c:/xampp/htdocs/test/app/Core/BaseRepository.php)
- Abstract class implementing common Eloquent operations:
    - `all()`, `find($id)`, `create(array $data)`, `update($id, array $data)`, `delete($id)`

#### [NEW] [app/Core/BaseService.php](file:///c:/xampp/htdocs/test/app/Core/BaseService.php)
- Base service class for common business logic wrapper methods.

### Geography Module
#### [NEW] Models
- `app/Modules/Geography/Models/{Province, Area, Center, Street}.php`
- Define relationships (`hasMany`, `belongsTo`).

#### [NEW] Repositories
- `app/Modules/Geography/Repositories/ProvinceRepository.php` (extends BaseRepository)
- *Note: Area/Center/Street repositories will follow similar pattern.*

#### [NEW] Services
- `app/Modules/Geography/Services/ProvinceService.php` (extends BaseService)
- Handle business logic for Provinces (e.g., retrieving with areas).

#### [NEW] Controllers
- `app/Modules/Geography/Controllers/ProvinceController.php`
- Expose API endpoints using the Service.

## Verification Plan
### Automated Verification
- Create a feature test `tests/Feature/GeographyTest.php`.
- Test API endpoints: `GET /api/provinces`, `GET /api/provinces/{id}`.

### Manual Verification
- Use Postman or Browser to hit `http://localhost/test/public/api/provinces`.

# El Dalil System Implementation Plan - Phase 3 (Database Seeding)

## Goal Description
Populate the database with initial data for testing and development.

## Proposed Changes
### Seeders
#### [NEW] [database/seeders/RoleSeeder.php](file:///c:/xampp/htdocs/test/database/seeders/RoleSeeder.php)
- Create roles: `admin`, `merchant`, `customer`.

#### [NEW] [database/seeders/GeographySeeder.php](file:///c:/xampp/htdocs/test/database/seeders/GeographySeeder.php)
- Create sample Provinces (e.g., Cairo, Giza, Alexandria) and Areas.

#### [NEW] [database/seeders/MerchantCategorySeeder.php](file:///c:/xampp/htdocs/test/database/seeders/MerchantCategorySeeder.php)
- Create sample Categories (Electronics, Fashion, Food) and Sub-Categories.

#### [NEW] [database/seeders/UserSeeder.php](file:///c:/xampp/htdocs/test/database/seeders/UserSeeder.php)
- Create 1 Admin user, 1 Merchant user, and 1 Customer user.
- Assign appropriate roles.

### Configuration
#### [MODIFY] [database/seeders/DatabaseSeeder.php](file:///c:/xampp/htdocs/test/database/seeders/DatabaseSeeder.php)
- Call all the above seeders.

# El Dalil System Implementation Plan - Phase 4 (Frontend Scaffolding)

## Goal Description
Create a user-friendly web interface using Laravel Blade, Vanilla CSS, and JavaScript. The frontend will consume the API endpoints/Services.

## Design Rationale
### 1. Technology Stack: Blade + Vanilla CSS/JS
-   **Why Blade?** Provides Server-Side Rendering (SSR) for optimal **SEO**, which is a core requirement. It integrates natively with Laravel authentication and routing.
-   **Why Vanilla CSS?** Adheres to user guidelines to verify "Premium" design capabilities without relying on frameworks like Tailwind. We will use **CSS Variables** for consistent theming and dark mode support.
-   **Why Vanilla JS (ES6+)?** Keeps the client lightweight. We will use the native `Fetch API` to interact with the backend.

### 2. Architecture: API-Driven Frontend
-   **Why not direct DB access in Blade?**
    -   We explicitly built a **Modular Service-Repository API**.
    -   The frontend will act as a *client* consuming these APIs via AJAX/Fetch.
    -   This **validates** our API architecture and ensures logic reusability (e.g., for a future Mobile App).

### 3. Folder Structure
-   Views will mirror the backend Modules (e.g., `resources/views/merchants/`, `resources/views/sales/`) to maintain the **Modular Architecture**.

## Proposed Changes
### Assets
#### [NEW] [resources/css/app.css](file:///c:/xampp/htdocs/test/resources/css/app.css)
- Define CSS variables for theming (Colors, Fonts).
- Create utility classes and component styles (Cards, Buttons, Navbar).

#### [NEW] [resources/js/app.js](file:///c:/xampp/htdocs/test/resources/js/app.js)
- Implement generic `ApiService` class for handling Fetch requests.
- Add UI interaction logic.

### Views
#### [NEW] [resources/views/layouts/app.blade.php](file:///c:/xampp/htdocs/test/resources/views/layouts/app.blade.php)
- Main HTML structure with Navbar and Footer.
- Include CSS/JS assets.

#### [NEW] [resources/views/home.blade.php](file:///c:/xampp/htdocs/test/resources/views/home.blade.php)
- Landing page showing different modules (Geograpy, Merchants, etc.).

#### [NEW] [resources/views/auth/login.blade.php](file:///c:/xampp/htdocs/test/resources/views/auth/login.blade.php)
- Login form.

#### [NEW] [resources/views/admin/dashboard.blade.php](file:///c:/xampp/htdocs/test/resources/views/admin/dashboard.blade.php)
- Admin dashboard to view stats.

### Routes
#### [MODIFY] [routes/web.php](file:///c:/xampp/htdocs/test/routes/web.php)
- Register routes for the views.
