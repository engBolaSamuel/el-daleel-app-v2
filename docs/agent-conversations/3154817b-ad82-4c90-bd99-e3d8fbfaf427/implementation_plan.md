# Refactor Geography Modals to use Cascading Dropdowns

## Goal
Improve the user experience and performance of the Create/Edit modals in the Geography module (`StreetIndex`, `CenterIndex`, `AreaIndex`) by implementing cascading dropdowns instead of loading all possible options.

## Proposed Changes

### Geography Module

#### [MODIFY] [StreetIndex.php](file:///c:/Users/bolas/Herd/ElDaleel/app/Livewire/Geography/StreetIndex.php)
- Add `$formProvinceId` and `$formAreaId` properties to manage modal state independently of table filters.
- Update `edit()` method to populate these properties based on the selected Street's relationships.
- Update `resetForm()` to clear these properties.
- Add `updatedFormProvinceId()` and `updatedFormAreaId()` methods to handle cascading logic (resetting child selections).
- Update `render()` to provide `$formAreas` and `$formCenters` based on the selected form province and area.

#### [MODIFY] [street-index.blade.php](file:///c:/Users/bolas/Herd/ElDaleel/resources/views/livewire/geography/street-index.blade.php)
- Replace the single "Center" dropdown with three dropdowns:
    1.  **Province**: Binds to `$formProvinceId`.
    2.  **Area**: Binds to `$formAreaId`, disabled until Province is selected.
    3.  **Center**: Binds to `$center_id`, disabled until Area is selected.

#### [MODIFY] [CenterIndex.php](file:///c:/Users/bolas/Herd/ElDaleel/app/Livewire/Geography/CenterIndex.php)
- Add `$formProvinceId` property.
- Update `edit()` to populate this based on the Center's Area.
- Update `resetForm()` and `updatedFormProvinceId()`.
- Update `render()` to provide `$formAreas`.

#### [MODIFY] [center-index.blade.php](file:///c:/Users/bolas/Herd/ElDaleel/resources/views/livewire/geography/center-index.blade.php)
- Replace the single "Area" dropdown with two dropdowns:
    1.  **Province**: Binds to `$formProvinceId`.
    2.  **Area**: Binds to `$area_id`, disabled until Province is selected.

## Verification
- **Manual Test**:
    - Go to `StreetIndex` -> Click "Add Street".
    - Verify "Province" dropdown works.
    - Verify "Area" dropdown loads areas for the selected province.
    - Verify "Center" dropdown loads centers for the selected area.
    - Save and verify the record.
    - Edit an existing record and verify the dropdowns are correctly pre-filled.
    - Repeat for `CenterIndex`.
