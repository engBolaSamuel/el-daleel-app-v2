# GitHub MCP Installation Guide (Global Fix)

## The Problem
The user consistently encountered `Error: exec: "docker": executable file not found in %PATH%`.
Initially believed to be a local configuration issue, the root cause was discovered in the **global configuration file**: `c:\Users\bolas\.gemini\antigravity\mcp_config.json`.

This file was persisting the `command: "docker"` setting, overriding all local project configurations.

## The Solution
We have **forcibly overwritten** the global configuration file to remove the dependency on Docker. It now uses the installed `npx` command via `C:\Program Files\nodejs\npx.cmd`.

### Key Changes Made
1.  **Overwrote** `c:\Users\bolas\.gemini\antigravity\mcp_config.json`.
2.  Set `github-mcp-server` to use `npx` instead of `docker`.
3.  Added `NODE_OPTIONS: --dns-result-order=ipv4first` to ensure network requests succeed.
4.  Updated `.antigravity/mcp.json` and `.cursor/mcp.json` with absolute paths for robustness (optional/redundant now but safe).

## Verification
1.  User confirmed functionality ("yes thank you it works now").
2.  Configuration file on disk verified to contain no Docker references.

## Troubleshooting Future Issues
If the error returns:
1.  Check `c:\Users\bolas\.gemini\antigravity\mcp_config.json`.
2.  Ensure it has **not** been reverted to use `docker`.
3.  Ensure `npx` is still located at `C:\Program Files\nodejs\npx.cmd`.
