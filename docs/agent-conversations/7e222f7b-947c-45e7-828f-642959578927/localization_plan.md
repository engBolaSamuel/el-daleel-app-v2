# Multi-Language System Implementation Plan

## Overview
Implement complete Arabic/English language switching for the entire El Dalil system.

## Features to Implement

### 1. Language Configuration
- Set default locale to Arabic
- Configure available locales (ar, en)
- Add locale middleware

### 2. Translation Files
Create translation files for:
- **Authentication**: Login, logout, validation messages
- **Geography**: Provinces, areas, centers, streets labels
- **Common**: Buttons, actions, messages, navigation
- **Validation**: Laravel validation messages in Arabic

### 3. Language Switcher
- Add language toggle in admin header
- Store preference in session
- Switch between Arabic (RTL) and English (LTR)

### 4. RTL Support
- Conditional RTL/LTR based on locale
- Update Tailwind configuration for RTL
- Mirror layouts for Arabic

### 5. Dynamic Content Display
Update all Livewire components to show:
- `name_ar` when locale is Arabic
- `name_en` when locale is English

### 6. Database Helper
Create helper function to get localized field:
```php
// Usage: $province->localizedName()
```

## Implementation Steps

1. **Configure Localization**
   - Update `config/app.php`
   - Create locale middleware
   - Add routes for language switching

2. **Create Translation Files**
   - `lang/ar/auth.php`
   - `lang/ar/geography.php`
   - `lang/ar/common.php`
   - `lang/ar/validation.php`

3. **Add Language Switcher**
   - Update admin layout header
   - Add language toggle button
   - Store preference in session

4. **Enable RTL Support**
   - Update `app.blade.php` layouts
   - Add RTL Tailwind plugin
   - Conditional `dir` attribute

5. **Update Components**
   - Modify all geography components
   - Use `__()` helper for translations
   - Display localized field names

6. **Add Model Trait**
   - Create `HasLocalizedFields` trait
   - Add `localizedName()` method

## Files to Create/Modify

- [NEW] `app/Http/Middleware/SetLocale.php`
- [NEW] `lang/ar/auth.php`
- [NEW] `lang/ar/geography.php`
- [NEW] `lang/ar/common.php`
- [NEW] `lang/ar/validation.php`
- [MODIFY] `config/app.php`
- [MODIFY] `routes/web.php`
- [MODIFY] `resources/views/components/layouts/admin.blade.php`
- [MODIFY] `resources/views/components/layouts/guest.blade.php`
- [MODIFY] All Livewire geography components
- [MODIFY] `tailwind.config.js`

## Verification
- [ ] Can switch between Arabic and English
- [ ] RTL works correctly for Arabic
- [ ] All UI text translated
- [ ] Data displays in correct language
- [ ] Forms work in both languages
