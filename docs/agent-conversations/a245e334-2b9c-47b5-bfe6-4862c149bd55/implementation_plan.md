# Goal: Configure Laravel Herd MCP

The user wants to install/enable the Laravel Herd MCP server.
Since Herd is already installed, this involves adding the Herd MCP server configuration to the user's MCP config files.

## User Review Required
- **None**: This is a configuration change.

## Proposed Changes
### Configuration
#### [MODIFY] [.vscode/mcp.json](file:///c:/Users/bolas/Herd/Teater/.vscode/mcp.json)
- Add `herd` server configuration:
```json
"herd": {
    "command": "php",
    "args": [
        "c:/Program Files/Herd/resources/app.asar.unpacked/resources/bin/herd-mcp.phar"
    ]
}
```

#### [MODIFY] [.cursor/mcp.json](file:///c:/Users/bolas/Herd/Teater/.cursor/mcp.json)
- Add `herd` server configuration (same as above).

## Verification Plan
### Manual Verification
- User can check the MCP server status in their editor (Cursor/VSCode).
