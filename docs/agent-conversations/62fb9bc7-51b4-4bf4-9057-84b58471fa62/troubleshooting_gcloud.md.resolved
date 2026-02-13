# Troubleshooting Google Cloud Credentials Error

## Issue
The error message indicates that the `cloud-sql-mysql-admin` tool (likely from an MCP server) failed to initialize because it could not find default Google Cloud credentials.

```
ERROR "toolbox failed to initialize: ... failed to find default credentials: google: could not find default credentials.
```

## Diagnosis
1.  The system attempts to use Application Default Credentials (ADC).
2.  ADC typically relies on the `gcloud` CLI tool being authenticated.
3.  **Finding:** The `gcloud` command is **not installed** or not in the system PATH.

## Solution Options

### Option 1: Ignore or Disable (Recommended for XAMPP Users)
Since you are using a local XAMPP MySQL server, you **do not** need the Google Cloud SQL tools.
1.  **Ignore the error:** It is likely a background tool failing to start. It should not affect your local XAMPP development.
2.  **Disable the tool:** If the error is persistent or annoying, check your MCP configuration (e.g., in `.cursor/mcp.json` or your IDE settings) and remove `cloud-sql-mysql-admin` or `gcp` related servers.

### Option 2: Install Google Cloud SDK (Only if using Google Cloud)
If you intended to use Google Cloud SQL:
1.  Download and install the [Google Cloud SDK](https://cloud.google.com/sdk/docs/install).
2.  Run `gcloud init` to set up the environment.
3.  Run `gcloud auth application-default login` to generate the credentials file required by the tool.

## Next Steps
Please let me know if you would like assistance with Option 2, or if you will proceed with installing the SDK (Option 1).
