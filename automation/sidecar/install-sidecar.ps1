$ErrorActionPreference = "Stop"

$RepoDir = (Resolve-Path (Join-Path $PSScriptRoot "..\..")).Path
$SidecarDir = Join-Path $env:USERPROFILE ".gemini\config\sidecars\naibaf-neon-watcher"
$ConfigFile = Join-Path $env:USERPROFILE ".gemini\config\config.json"

New-Item -ItemType Directory -Force -Path $SidecarDir | Out-Null

$SidecarObj = @{
    display_name   = "NAIBAF Neon Prototype Watcher"
    description    = "Monitorea Neon PostgreSQL cada 30 segundos y dispara una conversación nueva de Antigravity apenas entra una empresa pendiente."
    command        = "node"
    args           = @((Join-Path $RepoDir "scripts\watch-neon.js"))
    restart_policy = "always"
    env            = @{
        TRIGGER_MODE     = "agentapi"
        POLL_INTERVAL_MS = "30000"
        REPO_DIR         = $RepoDir
    }
}

$SidecarObj | ConvertTo-Json -Depth 4 | Set-Content -Encoding UTF8 (Join-Path $SidecarDir "sidecar.json")

Write-Host "Sidecar instalado en: $(Join-Path $SidecarDir 'sidecar.json')" -ForegroundColor Green
Write-Host "Recuerda habilitarlo en $ConfigFile (con enabled: true y tu projectId) o activarlo desde la pestaña Automations de Antigravity App."
