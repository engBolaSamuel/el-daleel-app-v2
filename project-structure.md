# Project Structure & Architecture

This document outlines the architectural patterns and directory structure of the **ElDaleel** application. The project is built on **Laravel 12** (Development Version) and follows a **Modular Monolith** architecture with a **Hybrid UI approach** and **strict DTO enforcement** for all data transfer.

## 1. High-Level Architecture

The application separates **Domain Logic** from **Application/UI Logic**:

- **Domain Logic (Backend):** encapsulated within the `Modules/` directory, following Domain-Driven Design (DDD) principles. Each module handles its own data, business rules, and persistence.
- **Application Logic (Frontend/UI):** centralized in `app/Livewire` and `resources/views`, utilizing **Livewire** for dynamic interfaces.
- **Routing:** Centralized in `routes/web.php`.

### Key Technologies
- **Framework:** Laravel 12.x
- **Modularization:** `nwidart/laravel-modules`
- **Frontend:** Livewire 4.x, Tailwind CSS
- **Database:** SQLite (Local/Dev), MySQL (Production ready)
- **Permissions:** `spatie/laravel-permission` (RBAC)
- **DTOs:** `spatie/laravel-data` (Strict enforcement)
- **API:** Laravel Sanctum (Authentication ready)

---

## 2. Directory Structure Overview

```
ElDaleel/
├── app/
│   ├── Livewire/          # UI Logic (Controllers/Components)
│   ├── Models/            # Core Models (e.g., User)
│   ├── Http/              # Core HTTP logic (Middleware, minor Controllers)
│   └── ...
├── Modules/               # Domain Logic (Business Features)
│   ├── Auth/
│   ├── Catalog/
│   ├── Geography/
│   │   ├── Data/          # DTOs (Input & Output)
│   │   ├── Database/      # Migrations, Factories, Seeders
│   │   ├── Http/
│   │   │   └── Controllers/Api/  # API Controllers
│   │   ├── Models/        # Eloquent Models
│   │   ├── Repositories/  # Data Access Layer
│   │   ├── Services/      # Business Logic
│   │   └── module.json
│   ├── Recruitment/
│   └── Sales/
├── resources/
│   └── views/
│       └── livewire/      # Blade Templates for UI Components
├── routes/
│   ├── api.php            # API Routes (Mobile App)
│   └── web.php            # Web Routes (Livewire)
└── database/              # Core Database Files
```

---

## 3. Module Architecture

The application is divided into distinct business domains located in `Modules/`.
Modules are enabled/disabled via `modules_statuses.json`.

### Active Modules
1.  **Geography** - 4 entities (Province, Area, Center, Street) - 12 DTOs ✅
2.  **Catalog** - 4 entities (Category, SubCategory, Merchant, Product) - 12 DTOs ✅
3.  **Sales** - 3 entities (Order, OrderItem, Transaction) - 9 DTOs ✅
4.  **Recruitment** - 2 entities (Job, JobApplication) - 6 DTOs ✅
5.  **Auth** - Authentication logic (DTO implementation pending)

### Internal Module Structure
Each module (e.g., `Modules/Geography`) follows a standard structure:

| Directory | Purpose |
| :--- | :--- |
| **Data/** | Data Transfer Objects (DTOs) for input validation and API responses. |
| **Database/** | Contains module-specific `Migrations`, `Factories`, and `Seeders`. |
| **Models/** | Eloquent models relevant to the domain (e.g., `Province`, `Product`). |
| **Repositories/** | Data access layer to abstract database logic. |
| **Services/** | Business logic layer to handle complex operations. |
| **Http/** | API Controllers for mobile app endpoints. |
| `module.json` | Configuration file defining module metadata (name, alias, priority). |

**Note on Namespacing:**
- Models are namespaced as `Modules\{ModuleName}\Models`.
- Example: `Modules\Geography\Models\Province`.

### Data Transfer Objects (DTOs)
**STRICT REQUIREMENT:** All data transfer between layers MUST use DTOs.

**Library:** `spatie/laravel-data`

**Location:** `Modules/{ModuleName}/Data`

**Implementation Status:** ✅ **27 DTOs** across 4 modules (Geography, Catalog, Sales, Recruitment)

**DTO Types:**

1. **Input DTOs** (for create/update operations):
   - Naming: `Create{Entity}Data`, `Update{Entity}Data`
   - Example: `CreateProvinceData`, `UpdateProvinceData`
   - Used by: Services to receive validated input from Livewire/API
   - Features: Built-in validation rules, type safety, automatic casting

2. **Output DTOs** (for API responses):
   - Naming: `{Entity}Resource`
   - Example: `ProvinceResource`, `CategoryResource`, `OrderResource`
   - Used by: API Controllers to return consistent responses to mobile app
   - Purpose: Decouple API responses from database schema
   - Features: `fromModel()` factory method, ISO date formatting, relationship counts

**All DTOs must extend `Spatie\LaravelData\Data`.**

**Example Implementation (Geography Module):**
```php
// Input DTO
class CreateProvinceData extends Data
{
    public function __construct(
        public string $name_en,
        public string $name_ar,
    ) {}

    public static function rules(): array
    {
        return [
            'name_en' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
        ];
    }
}

// Output DTO
class ProvinceResource extends Data
{
    public function __construct(
        public int $id,
        public string $name_en,
        public string $name_ar,
        public int $areas_count,
        public ?string $created_at,
        public ?string $updated_at,
    ) {}

    public static function fromModel(Province $province): self
    {
        return new self(
            id: $province->id,
            name_en: $province->name_en,
            name_ar: $province->name_ar,
            areas_count: $province->areas_count ?? $province->areas()->count(),
            created_at: $province->created_at?->toISOString(),
            updated_at: $province->updated_at?->toISOString(),
        );
    }
}
```

**Complete Module Coverage:**

| Module | Input DTOs | Output DTOs | Total |
|--------|-----------|-------------|-------|
| Geography | 8 | 4 | 12 |
| Catalog | 8 | 4 | 12 |
| Sales | 6 | 3 | 9 |
| Recruitment | 4 | 2 | 6 |
| **Total** | **26** | **13** | **39** |

**Special DTO Features:**
- **Enum Validation:** Order status, payment status, product type, job application status
- **JSON Fields:** OrderItem attributes with `json_valid` constraint
- **Cross-Module Validation:** Merchant → Street, SubCategory, User
- **File Upload Support:** JobApplication CV path
- **Slug Generation:** Category and SubCategory slugs

---

---

## 4. API Layer (Mobile App Support)

The application is designed to support both web (Livewire) and mobile clients.

### API Routes
- **Location:** `routes/api.php`
- **Versioning:** `/api/v1/{resource}`
- **Authentication:** Laravel Sanctum (installed, ready for implementation)
- **Total Endpoints:** **50 RESTful routes** (10 controllers × 5 CRUD operations)

**Registered API Endpoints:**
```
/api/v1/provinces          (Geography)
/api/v1/categories         (Catalog)
/api/v1/sub-categories     (Catalog)
/api/v1/merchants          (Catalog)
/api/v1/products           (Catalog)
/api/v1/jobs               (Recruitment)
/api/v1/job-applications   (Recruitment)
/api/v1/orders             (Sales)
/api/v1/order-items        (Sales)
/api/v1/transactions       (Sales)
```

### API Controllers
- **Location:** `Modules/{ModuleName}/Http/Controllers/Api/`
- **Naming:** `{Entity}Controller`
- **Pattern:** Controllers return Output DTOs, accept Input DTOs
- **Total Controllers:** 10 (Geography: 1, Catalog: 4, Sales: 3, Recruitment: 2)
- **Example:**
  ```php
  // Modules/Catalog/Http/Controllers/Api/CategoryController.php
  public function index(): JsonResponse
  {
      $categories = Category::withCount('subCategories')->get();
      return response()->json([
          'data' => CategoryResource::collect($categories),
      ]);
  }
  
  public function store(CreateCategoryData $data): JsonResponse
  {
      $category = $this->service->createCategory($data);
      $category->loadCount('subCategories');
      return response()->json([
          'data' => CategoryResource::from($category),
          'message' => 'Category created successfully',
      ], 201);
  }
  ```

### Data Flow
```
Mobile App ←→ API (Output DTOs) ←→ Services (Input DTOs) ←→ Repositories ←→ Models
Web (Livewire) ←→ Services (Input DTOs) ←→ Repositories ←→ Models
```

---

## 5. UI & Presentation Layer (Hybrid)

Unlike standard modular apps where views and controllers reside inside the module, this application centralizes the UI layer for consistency and ease of development.

### Livewire Components
- **Location:** `app/Livewire/{ModuleName}/`
- **Namespace:** `App\Livewire\{ModuleName}`
- **Pattern:** Components inject Services via `boot()` method and use DTOs for data transfer
- **Example:** `App\Livewire\Geography\ProvinceIndex` injects `ProvinceService` and uses `CreateProvinceData`/`UpdateProvinceData`

**Service Injection Pattern:**
```php
class ProvinceIndex extends Component
{
    protected ProvinceService $service;

    public function boot(ProvinceService $service)
    {
        $this->service = $service;
    }

    public function save()
    {
        $validated = $this->validate();
        
        if ($this->editMode) {
            $data = UpdateProvinceData::from($validated);
            $this->service->updateProvince($this->provinceId, $data);
        } else {
            $data = CreateProvinceData::from($validated);
            $this->service->createProvince($data);
        }
    }
}
```

### Blade Views
- **Location:** `resources/views/livewire/{module-name}/`
- **Naming:** Kebab-case matching the component name.
- **Example:** `resources/views/livewire/geography/province-index.blade.php`.

### Routing
- **Location:** `routes/web.php`
- **Pattern:** Routes map directly to Livewire components.
- **Example:**
  ```php
  Route::get('/admin/geography/provinces', \App\Livewire\Geography\ProvinceIndex::class)
      ->name('admin.geography.provinces');
  ```

---

## 6. Database Organization

Database schema definitions are distributed but migrating is unified.

1.  **Core Tables:** Found in `database/migrations` (e.g., `users`, `jobs`, `failed_jobs`).
2.  **Module Tables:** Found in `Modules/{ModuleName}/Database/Migrations`.
3.  **Seeding:**
    - `DatabaseSeeder.php` typically calls module-specific seeders (e.g., `Modules\Geography\Database\Seeders\GeographyDatabaseSeeder`).

### Core Models
- **User:** `App\Models\User`
  - Uses `HasRoles` trait from Spatie Permission.
  - Uses `Notifiable` and `HasFactory`.

---

## 7. Service Layer Pattern

All business logic resides in Service classes that accept and return DTOs.

**Total Services:** 13 (Geography: 4, Catalog: 4, Sales: 3, Recruitment: 2)

**Service Structure:**
```php
class CategoryService extends BaseService
{
    public function __construct(
        protected CategoryRepositoryInterface $repository
    ) {}

    public function createCategory(CreateCategoryData $data): Category
    {
        return $this->repository->create($data->toArray());
    }

    public function updateCategory(int $id, UpdateCategoryData $data): Category
    {
        $category = $this->repository->find($id);
        $category->update($data->toArray());
        return $category->fresh();
    }
    
    public function deleteCategory(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
```

**Benefits:**
- ✅ Type-safe method signatures
- ✅ Centralized business logic
- ✅ Easy to test and mock
- ✅ Consistent across web and API
- ✅ Validation handled by DTOs
- ✅ Clear separation of concerns

---

## 8. Key Configuration

- **Locale:** Default is `ar` (Arabic), fallback `en`. Configured in `config/app.php`.
- **Autoloading:** Map `Modules\` to `Modules/` in `composer.json`.
- **Maintenance Mode:** File-based driver, stored in `database`.
- **API Routing:** Enabled in `bootstrap/app.php` with `api: __DIR__.'/../routes/api.php'`

---

## 9. Architecture Statistics

### DTO Implementation (Complete)
- **Total DTOs:** 39 (26 Input + 13 Output)
- **Total Services:** 13 with DTO support
- **Total API Controllers:** 10 with full CRUD
- **Total API Endpoints:** 50 RESTful routes
- **Modules Covered:** 4/5 (Geography, Catalog, Sales, Recruitment)

### Code Quality
- ✅ Type-safe data transfer
- ✅ Centralized validation
- ✅ Consistent API responses
- ✅ Mobile-ready architecture
- ✅ Testable service layer
- ✅ Clear separation of concerns

### Next Steps
1. Update remaining Livewire components to use DTOs
2. Implement API authentication with Sanctum
3. Add feature tests for API endpoints
4. Create API documentation (Scribe/Swagger)
5. Implement Auth module DTOs
