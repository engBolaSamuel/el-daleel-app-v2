# El Dalil Backend - Implementation Roadmap

- [/] **Project Initialization** (Troubleshooting Composer)
    - [ ] Install Laravel Framework `composer create-project`
    - [ ] Configure Environment (`.env`)
    - [ ] Commit initial skeleton

- [x] **Architecture Setup (DDD Lite)**
    - [x] Create Modular Structure (`app/Modules`)
    - [x] Implement `ApiResponseTrait` for standardized JSON responses
    - [x] Configure `bootstrap/app.php` for API-First Exception Handling
    - [x] Create Abstract Base Classes (DTOs, Enums, Services)

- [x] **Database Schema Implementation**
    - [x] Geography Module Migrations (Provinces, Areas, Centers)
    - [x] Auth Module Migrations (Users, Admins)
    - [x] Merchants Module Migrations (Categories, Merchants, Products)
    - [x] Sales Module Migrations (Order Head, Order Details)
    - [x] Recruitment Module Migrations (Merchant Jobs)

- [x] **Geography Module Implementation**
    - [x] Models & Relations
    - [x] DTOs & Enums
    - [x] Repository & Service
    - [x] API Controllers & Routes

- [x] **Auth Module Implementation**
    - [x] Models & Relations
    - [x] API Routes (Sanctum)
    - [x] Registration & Login Logic

- [x] **Merchants Module Implementation**
    - [x] Models & Relations (Geospatial)
    - [x] CRUD Operations

- [x] **Sales/Order Module Implementation**
    - [x] Transactional Logic
    - [x] Order Creation Service

- [x] **Recruitment Module Implementation**
    - [x] Job Posting Logic

- [ ] **Development Tools**
    - [x] Setup Laravel Boost

- [x] **Product Catalog API Implementation**
    - [x] DTO: `ProductFilterDTO`
    - [x] Repository: `ProductRepository`
    - [x] Resource: `ProductResource`
    - [x] Controller: `CatalogController`
    - [x] Route Registration
