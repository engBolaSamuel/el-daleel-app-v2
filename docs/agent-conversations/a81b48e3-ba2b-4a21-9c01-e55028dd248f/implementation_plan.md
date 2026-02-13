# Implementation Plan - Local GitHub MCP Installation

## Goal
Fix the "Silent Failure" of the GitHub MCP server in Antigravity by switching from `npx` (which can be noisy or slow) to a direct local Node.js execution.

## Proposed Changes

### 1. `package.json`
- Install `@modelcontextprotocol/server-github` as a `devDependency`.
- This ensures the code is present in `node_modules` without needing valid-time downloads.

### 2. `.antigravity/mcp.json`
- **Modify** the `github-server` entry.
- **Change Command**: From `npx` to `node`.
- **Change Args**: Point directly to the executable script in `node_modules`.
    - Path: `C:\xampp\htdocs\El_Daleel\node_modules\@modelcontextprotocol\server-github\dist\index.js` (Verify this path after install).

## Verification Plan

### Automated Tests
- Run the constructed `node` command in the terminal to ensure it starts and outputs "GitHub MCP Server running on stdio".

### Manual Verification
- Ask the user to restart MCP servers/App.
- User confirms `github-server` appears in the list.
