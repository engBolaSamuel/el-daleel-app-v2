# Task: Fix PHP 8.5 Deprecation Warnings

- [x] Fix `PDO::MYSQL_ATTR_SSL_CA` deprecation in `config/database.php`
    - [x] Replace usage in `mysql` connection
    - [x] Replace usage in `mariadb` connection

- [x] Fix `Class "Pdo\Mysql" not found` error in `config/database.php`
    - [x] Add conditional check for `\Pdo\Mysql::ATTR_SSL_CA`
- [x] Update `mcp_config.json` with correct paths
    - [x] Update `laravel-boost` command to use system `php`
    - [x] Update `laravel-boost` args to point to correct `artisan` path
