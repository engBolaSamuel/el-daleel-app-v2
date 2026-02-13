# Fix PHP Version Compatibility for PDO::MYSQL_ATTR_SSL_CA

## Problem
The previous fix for `PDO::MYSQL_ATTR_SSL_CA` deprecation introduced a direct dependency on `Pdo\Mysql::ATTR_SSL_CA`, which is only available in PHP 8.4+.
The CLI environment (PHP 8.2) crashes with `Class "Pdo\Mysql" not found`, breaking `artisan` commands and `laravel-boost`.

## Proposed Changes
### Configuration
#### [MODIFY] [database.php](file:///C:/Users/bolas/Herd/ElDaleel/config/database.php)
- Replace direct usage of `\Pdo\Mysql::ATTR_SSL_CA` with a conditional check:
  ```php
  defined('Pdo\Mysql::ATTR_SSL_CA') ? \Pdo\Mysql::ATTR_SSL_CA : PDO::MYSQL_ATTR_SSL_CA
  ```

### MCP Configuration
#### [MODIFY] [mcp_config.json](file:///C:/Users/bolas/.gemini/antigravity/mcp_config.json)
- Update `laravel-boost` command to use system `php` or correct absolute path if available.
- Update `laravel-boost` args to point to correct `artisan` path (`C:\Users\bolas\Herd\ElDaleel\artisan`).

## Verification Plan
### Automated Verification
- Run `php -l config/database.php` to check syntax.
- Run `php artisan --version` to verify CLI command execution.
- Ideally, verify `php artisan boost:mcp` runs without error (if possible within tool constraints).
