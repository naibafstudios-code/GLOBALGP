#!/usr/bin/env bash
set -euo pipefail

REPO_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
SIDECAR_DIR="$HOME/.gemini/config/sidecars/naibaf-neon-watcher"
CONFIG_FILE="$HOME/.gemini/config/config.json"

mkdir -p "$SIDECAR_DIR"

cat > "$SIDECAR_DIR/sidecar.json" <<EOF
{
  "display_name": "NAIBAF Neon Prototype Watcher",
  "description": "Monitorea Neon PostgreSQL cada 30 segundos y dispara una conversación nueva de Antigravity apenas entra una empresa pendiente.",
  "command": "node",
  "args": ["$REPO_DIR/scripts/watch-neon.js"],
  "restart_policy": "always",
  "env": {
    "TRIGGER_MODE": "agentapi",
    "POLL_INTERVAL_MS": "30000",
    "REPO_DIR": "$REPO_DIR"
  }
}
EOF

echo "Sidecar instalado en: $SIDECAR_DIR/sidecar.json"
echo "Recuerda habilitarlo en $CONFIG_FILE (con enabled: true y tu projectId) o activarlo desde la pestaña Automations de Antigravity App."
