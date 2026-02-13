# Verification: Geography Module Modal Refactoring

I have refactored the Create/Edit modals for `StreetIndex` and `CenterIndex` to use cascading dropdowns, improving usability and performance.

## Changes

### 1. StreetIndex
- **File**: `app/Livewire/Geography/StreetIndex.php`
- **View**: `resources/views/livewire/geography/street-index.blade.php`
- **Change**: Replaced the single "Center" dropdown with:
    1.  **Province** (Selects Province)
    2.  **Area** (Selects Area, filtered by Province)
    3.  **Center** (Selects Center, filtered by Area) -> This saves the `center_id`.
- **Logic**: Added `$formProvinceId` and `$formAreaId` to manage the modal's state independently of the table filters.

### 2. CenterIndex
- **File**: `app/Livewire/Geography/CenterIndex.php`
- **View**: `resources/views/livewire/geography/center-index.blade.php`
- **Change**: Replaced the single "Area" dropdown with:
    1.  **Province** (Selects Province)
    2.  **Area** (Selects Area, filtered by Province) -> This saves the `area_id`.
- **Logic**: Added `$formProvinceId` to manage the modal's state.

## Verification Steps

To verify these changes manually:

1.  **Navigate to Geography -> Streets**:
    - Click "Add Street".
    - Verify you must select a Province first, then an Area, then a Center.
    - Create a street and save.
    - Edit the street and verify the dropdowns are correctly pre-filled with the current relationships.

2.  **Navigate to Geography -> Centers**:
    - Click "Add Center".
    - Verify you must select a Province first, then an Area.
    - Create a center and save.
    - Edit the center and verify the dropdowns are correctly pre-filled.

## Lint Fixes
- Fixed Tailwind CSS v4 syntax warnings (`text-[var(--...)]` -> `text-(--...)` and `flex-shrink-0` -> `shrink-0`) in both updated blade files.
