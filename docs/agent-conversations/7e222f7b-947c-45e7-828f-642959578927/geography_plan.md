# Geographic Data Management Implementation Plan

## Overview
Create admin CRUD interfaces for the geography hierarchy: Provinces → Areas → Centers → Streets.

## Database Structure (Already Migrated)
- **provinces**: `id`, `name_en`, `name_ar`
- **areas**: `id`, `province_id`, `name_en`, `name_ar`
- **centers**: `id`, `area_id`, `name_en`, `name_ar`
- **streets**: `id`, `center_id`, `name_en`, `name_ar`

## Components to Create

### 1. Province Management
**Livewire Component**: `Geography/ProvinceIndex`
- List all provinces (table with name_en, name_ar, areas count)
- Create/Edit modal
- Delete with confirmation
- Search functionality

### 2. Area Management
**Livewire Component**: `Geography/AreaIndex`
- List areas with province filter
- Create/Edit modal (select province)
- Delete with confirmation
- Search functionality

### 3. Center Management
**Livewire Component**: `Geography/CenterIndex`
- List centers with area filter
- Create/Edit modal (select area)
- Delete with confirmation

### 4. Street Management
**Livewire Component**: `Geography/StreetIndex`
- List streets with center filter
- Create/Edit modal (select center)
- Delete with confirmation

## Sidebar Navigation
Update `admin.blade.php` to add Geography submenu:
- Provinces
- Areas
- Centers
- Streets

## Implementation Steps

1. **Create Models** (if missing)
   - Area, Center, Street models with relationships

2. **Create Livewire Components**
   ```bash
   php artisan make:livewire Geography/ProvinceIndex
   php artisan make:livewire Geography/AreaIndex
   php artisan make:livewire Geography/CenterIndex
   php artisan make:livewire Geography/StreetIndex
   ```

3. **Add Routes**
   - `/admin/geography/provinces`
   - `/admin/geography/areas`
   - `/admin/geography/centers`
   - `/admin/geography/streets`

4. **Update Sidebar**
   - Add Geography dropdown menu

5. **Seed Sample Data**
   - Create seeder for Saudi provinces/cities

## Files to Create/Modify

- [NEW] `app/Livewire/Geography/ProvinceIndex.php`
- [NEW] `app/Livewire/Geography/AreaIndex.php`
- [NEW] `app/Livewire/Geography/CenterIndex.php`
- [NEW] `app/Livewire/Geography/StreetIndex.php`
- [NEW] Views for each component
- [MODIFY] `routes/web.php`
- [MODIFY] `resources/views/components/layouts/admin.blade.php`
- [NEW] `Modules/Geography/Models/Area.php` (if missing)
- [NEW] `Modules/Geography/Models/Center.php` (if missing)
- [NEW] `Modules/Geography/Models/Street.php` (if missing)

## Verification
- [ ] Can create/edit/delete provinces
- [ ] Can create/edit/delete areas (with province selection)
- [ ] Can create/edit/delete centers (with area selection)
- [ ] Can create/edit/delete streets (with center selection)
- [ ] Sidebar navigation works
- [ ] Search/filter functionality works
