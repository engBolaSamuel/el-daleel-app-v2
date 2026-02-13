# Implementation Plan - Public & Guest Layout Improvements

The goal is to improve the `guest.blade.php` and `public.blade.php` layouts, ensuring consistency, better aesthetics (Dark Mode), and fixing missing features.

## Proposed Changes

### [resources/views/components/layouts/guest.blade.php](file:///c:/Users/bolas/Herd/ElDaleel/resources/views/components/layouts/guest.blade.php)

-   **RTL Support**: Add `dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"` to the `<html>` tag.
-   **Styling**: Ensure it uses `app.css` and potentially apply `spectrum-dark` class to body for consistency with the rest of the app, or keep it simple if it's just a card.

### [resources/views/components/layouts/public.blade.php](file:///c:/Users/bolas/Herd/ElDaleel/resources/views/components/layouts/public.blade.php)

-   **Consolidate CSS**:
    -   Remove the 14+ CDN links to `opensource.adobe.com`.
    -   Rely on `@vite(['resources/css/app.css', 'resources/js/app.js'])`.
-   **Theme Migration**:
    -   Change `<body>` classes to use `spectrum-dark` (matching Admin) to align with "Rich Aesthetics/Dark Modes" guideline.
    -   Update Navbar and Footer to use Spectrum classes or compatible Tailwind classes (e.g., `bg-gray-900` instead of `bg-white`).
-   **Cleanup**:
    -   Remove `@livewireStyles` and `@livewireScripts`.
-   **Features**:
    -   Add Flash Message component (same as Admin).
    -   Ensure Mobile Navigation works (add a simple Alpine.js or vanilla JS toggle if missing).

## Verification Plan

### Automated Tests
-   Run `vendor/bin/pest tests/Feature/LivewireComponentsTest.php`.
-   (Manual) Verify the Public Home and Login pages render with the new Dark Theme and no broken styles.
## Tailwind Linting Fixes

The goal is to resolve warnings about the `-[var(--` syntax by switching to the newer `-(--` syntax for arbitrary values with CSS variables.

### Files to Update
-   `resources/views/components/layouts/admin.blade.php`
-   `resources/views/components/layouts/guest.blade.php`
-   `resources/views/components/layouts/public.blade.php`

### Changes
-   Replace `text-[var(--` with `text-(--`
-   Replace `bg-[var(--` with `bg-(--`
-   Replace `border-[var(--` with `border-(--`
-   Ensure closing brackets `)]` are replaced with `)`

## Verification Plan

### Automated Tests

## Pagination Fixes (Refined)

The user requested that pagination buttons do not "change location/order" when switching languages. Standard RTL behavior swaps them, so we will enforce LTR-consistent layout.

### Files to Update
-   `resources/views/vendor/pagination/tailwind.blade.php`

### Changes
-   **Add `rtl:flex-row-reverse`**: Apply to both Mobile and Desktop flex containers. This forces the "Start" (Previous) element to the **Left** and "End" (Next) element to the **Right** in RTL mode, matching LTR positions.
-   **Remove `rtl:rotate-180`**: Since "Previous" will be on the Left, its arrow should point Left (`<`). Since "Next" will be on the Right, its arrow should point Right (`>`). The default icons are already `<` and `>`, so rotation is removed.
-   **Verify Translations**: Ensure keys are still working.

### Verification Plan
-   Browser verification (screenshot) to confirm Previous is on Left and Next is on Right in Arabic.
