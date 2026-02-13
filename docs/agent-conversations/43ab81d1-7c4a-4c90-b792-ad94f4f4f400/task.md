# Debugging Herd MCP Connection

- [x] Investigate Herd MCP server output [/]
    - [x] List available PHP versions in Herd bin directory
    - [x] Run Herd MCP command manually to check for "Deprecated" warnings or other errors
    - [x] Verify `herd-mcp.phar` path
- [ ] Fix Herd MCP Configuration [/]
    - [x] Switch to a stable PHP version (e.g., 8.3 or 8.4) if 8.5 is causing issues (Tried 8.4, failed due to platform strictness)
    - [x] Switch back to PHP 8.5 and suppress deprecation warnings
    - [x] Update `mcp_config.json` with `-d display_errors=stderr`
- [ ] Verify Fix
    - [ ] Retry `mcp_herd_get_all_sites` (Currently failing with "server not found")
    - [ ] Manually verify command startup
