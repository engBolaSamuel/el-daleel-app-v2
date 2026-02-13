---
description: Commit changes with all agent conversation logs included
---

# Commit with Agent Conversations

This workflow copies all agent conversation logs to the repository and commits them along with your code changes.

## Steps

1. **Copy all conversation logs to the repository**
   ```powershell
   # Create the conversations directory if it doesn't exist
   New-Item -ItemType Directory -Force -Path "docs/agent-conversations"
   
   # Copy all conversation folders from .gemini brain to the repository
   Copy-Item -Path "$env:USERPROFILE\.gemini\antigravity\brain\*" -Destination "docs/agent-conversations\" -Recurse -Force -Exclude "tempmediaStorage"
   ```

2. **Stage all changes including conversations**
   ```powershell
   git add .
   ```

3. **Commit with a descriptive message**
   ```powershell
   git commit -m "Your commit message here (includes agent conversations)"
   ```

4. **Push to remote (optional)**
   ```powershell
   git push
   ```

## Notes

- All conversation logs from `C:\Users\bolas\.gemini\antigravity\brain\` will be copied to `docs/agent-conversations/`
- Each conversation is stored in its own folder with a UUID
- The `tempmediaStorage` folder is excluded from the copy
- Make sure to review the changes before pushing to ensure no sensitive information is included
