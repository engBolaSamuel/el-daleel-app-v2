# PHP Version Troubleshooting & Fix

This document outlines the steps taken to resolve the persistent PHP version mismatch where the terminal insisted on using PHP 8.2 (XAMPP) instead of PHP 8.5 (Herd).

## Root Cause Analysis
Despite Herd being correctly configured, `C:\xampp\php` was present in **both**:
1.  **System (Machine) PATH**: This overrides global settings.
2.  **User PATH**: This was also explicitly set, creating a double-persistence issue.

Environment variables are loaded in order: `System PATH` + `User PATH`. The presence of XAMPP in either location would hijack the `php` command.

## Fix Implemented

1.  **Removed from System PATH**: Detected and removed `C:\xampp\php` from the system-wide configuration.
2.  **Removed from User PATH**: Detected and removed `C:\xampp\php` from the user-specific configuration.
3.  **Prioritized Herd**: verified that `C:\Users\bolas\.config\herd\bin` is now the primary entry in your User PATH.

## Verification

After applying these fixes, a simulated fresh terminal session reports:

```bash
php -v
# PHP 8.5.1 (cli) (built: Dec 17 2025 10:54:30)
```

## Next Steps

You must **restart your terminal** (close and reopen) for these changes to take effect.
