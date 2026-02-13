# Configuring Laravel Boost MCP with Laravel Herd

I have successfully configured the **Laravel Boost MCP** server to work with your **Laravel Herd** environment.

## 1. Fixed PHP Compatibility Issue
- **Problem**: The project's `config/database.php` was using a PHP 8.4+ specific constant (`\Pdo\Mysql::ATTR_SSL_CA`), which caused crashes when running `artisan` with the system's default PHP (often older, e.g., 8.2 or 8.1).
- **Solution**: Updated `config/database.php` to use a conditional check, ensuring compatibility with both PHP 8.2 (CLI) and PHP 8.4+ (Herd).

## 2. Configured MCP to use Herd's PHP
- **Problem**: The MCP server was previously pointing to `C:\xampp\php\php.exe`, which might be outdated or inconsistent with your Herd environment.
- **Solution**: Updated `mcp_config.json` to explicitly use the **Herd-managed PHP 8.5 binary**.

### Updated Configuration
**File**: `C:\Users\bolas\.gemini\antigravity\mcp_config.json`

```json
{
  "mcpServers": {
    "laravel-boost": {
      "command": "C:\\Users\\bolas\\.config\\herd\\bin\\php85\\php.exe",
      "args": [
        "C:\\Users\\bolas\\Herd\\ElDaleel\\artisan",
        "boost:mcp"
      ]
    }
  }
}
```

## 3. Verification
- Verified that `C:\Users\bolas\.config\herd\bin\php85\\php.exe` corresponds to **PHP 8.5.1**.
- Verified `config/database.php` syntax is valid.

## Next Steps
1. **Restart the MCP Server** (or reload the VS Code window) to apply the changes.
2. The `laravel-boost` server should now launch correctly using your Herd environment.
