# El Dalil System - Architecture Review & Implementation Plan

## 1. SQL Schema Review

The provided SQL schema is a solid foundation, following normalisation principles. Here is a detailed breakdown with suggestions for the "El Dalil" multi-vendor platform.

### Strengths
- **Modular Design:** Clear separation between Geography, Users, Merchants, and Sales.
- **Normalization:** Proper use of foreign keys and separate tables for hierarchy (e.g., provinces -> areas).
- **Type Safety:** Correct usage of `DECIMAL` for prices and `ENUM` for statuses.

### Recommendations & Improvements
1. **Soft Deletes**:
   - **Crucial for E-commerce**: You rarely want to permanently delete a product, order, or merchant. It breaks historical data reporting.
   - **Action**: Add `deleted_at` timestamp to almost all tables (merchants, products, orders, users).

2. **Foreign Keys & Constraints**:
   - **Cascading Deletes**: `ON DELETE CASCADE` on `areas` -> `centers` -> `streets` is risky. If an admin accidentally deletes an Area, all Centers and Streets vanish.
   - **Suggestion**: Use `restrict` for critical data ensuring you can't delete a parent if children exist, or rely on Soft Deletes.

3. **Internationalization (i18n)**:
   - Current: `name_en`, `name_ar` columns.
   - **Suggestion**: For a scalable multi-language system, consider using `spatie/laravel-translatable` which uses a JSON column `name` to store `{"en": "...", "ar": "..."}`. This allows adding more languages later without schema changes. However, properly indexed separate columns are faster for searching if you strictly only need English/Arabic.

4. **Media Management**:
   - Missing: Tables for product images, merchant logos, user avatars, CV files.
   - **Suggestion**: Do not create custom tables. Use `spatie/laravel-medialibrary`. It handles polymorphic relations, file storage, optimizations, and thumbnails.

5. **Addresses**:
   - `merchants` has `street_id`.
   - **Missing**: Building number, floor, apartment, special instructions/landmarks.

6. **Authentication**:
   - `users` and `admins` tables are fine, but ensure your `config/auth.php` is set up with separate guards.
   - `model_has_roles`: If using strict SQL, this works. If using `spatie/laravel-permission`, let the package handle the migration creation to ensure compatibility.

## 2. Architecture Review: Modular Service-Repository

Your proposed architecture is excellent for this scale.

- **Controllers**: Thin, HTTP only.
- **Services**: Business logic (e.g., `PlaceOrderService`, `MerchantOnboardingService`).
- **Repositories**: Data access (e.g., `OrderRepository`, `ProductRepository`).
- **DTOs**: **Highly Recommended**. Use `spatie/laravel-data` to define strict DTOs. This avoids passing vague Arrays between layers.

### Modular Structure Recommendation
Instead of just folders `app/Services`, `app/Repositories`, consider using **Modules**.
For a system this large ("Geography", "Sales", "Recruitment"), a standard Monolith folder structure can get messy.

**Recommended Structure (using `nwidart/laravel-modules`):**
```
Modules/
  Geography/
    Http/Controllers/
    Models/
    Repositories/
    Services/
    Database/Migrations/
  Sales/
    ...
  Recruitment/
    ...
```
This keeps domain logic encapsulated.

## 3. Package Recommendations (Laravel 12.x)

### Backend
- **Core Modularization**: `nwidart/laravel-modules` (Essential for your 5-module split).
- **Permissions**: `spatie/laravel-permission` (Industry standard).
- **Data Transfer**: `spatie/laravel-data` (For strict DTOs).
- **Media**: `spatie/laravel-medialibrary`.
- **API Authentication**: `laravel/sanctum` (Simple, widely used for SPAs/Mobile apps).
- **Excel/Import-Export**: `maatwebsite/excel`.

### Admin Dashboard (Custom TALL Stack)
- **Decision**: Build Custom Panel using Blade + Tailwind + Livewire.
- **Rationale**: User preference for maximum control and avoiding dependency conflicts.
- **Stack**:
  - **Backend**: Laravel 12 + Livewire.
  - **Styling**: Tailwind CSS.
  - **Auth**: Laravel Breeze or acting strictly on `spatie/permission` roles.
- **Action Plan**:
  1.  Install `livewire/livewire`.
  2.  Verify/Install Tailwind CSS (`npm install`).
  3.  Create `AdminLayout` (Blade Component).
  4.  Create `Dashboard` (Livewire Component).


### Frontend (Customer & Applicant Facing)
- **Option A (Headless - Best for Mobile App compatibility)**:
  - **API**: Laravel Sanctum + API Resources.
  - **Web**: Next.js (React) or Nuxt (Vue). Excellent SEO.
  - **Mobile**: Flutter or React Native (consuming the same API).
- **Option B (Monolith/Inertia - Faster Development)**:
  - **Inertia.js + Vue/React**: Allows you to build a SPA (Single Page App) staying within the Laravel routing/controller paradigm. Very fast to build. Good for SEO if using SSR.

**Recommendation**: Go **Headless** (API based) for the Customer/Public side (Module 1, 3, 4, 5) ensuring the Mobile App has a first-class API. Use **Filament** for the Admin/Merchant backend.

## 4. Class Generation Strategy

To solve "specifically focusing on generating the Service and Repository classes":

**Don't write them manually every time.**
We will implement a custom Artisan command:
`php artisan make:service-repository {ModelName} --module={ModuleName}`

This command will:
1.  Check if Model exists.
2.  Generate `Interface` (Contract).
3.  Generate `Repository` implementing Interface.
4.  Generate `Service` injecting Repository.
5.  (Optional) Generate DTOs.

## 5. Implementation Roadmap

1.  **Initialize Project**: Install Laravel 12.x.
2.  **Install Core Packages**: `nwidart/modules`, `spatie/permission`, `filament/filament`.
3.  **Setup Modules**: Generate `Geography`, `Auth`, `Catalog`, `Sales`, `Recruitment`.
4.  **Database Migration**: Convert your SQL script into Laravel Migrations within each Module.
5.  **Generator Implementation**: Create the `make:service-repository` command.
6.  **Core Logic**: Start implementing the Geography module first (foundation).

## 6. RBAC Implementation Structure
- **Package**: `spatie/laravel-permission`
- **Roles**:
    - `Super Admin`: Full access to everything.
    - `Merchant`: Access to Catalog, Sales (their own orders), and Recruitment (their own jobs).
    - `Customer`: Access to Frontend features (Profile, Orders, Wishlist).
    - `Employee`: Custom permissions defined by Merchant.
- **Seeding**:
    - Create `RolesAndPermissionsSeeder`.
    - Create default `Provinces` and `Cities` (Geography).


## User Implementation Steps
Please confirm if you want me to:
1.  Initialize the Laravel project in the current directory.
2.  Scaffold the Modular structure.
3.  Create the Custom Generator Command for Services/Repositories.
