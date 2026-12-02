#!/usr/bin/env node
/**
 * NAIBAF STUDIOS — Neon Watcher (Auto-Trigger)
 *
 * Monitorea public.project_intake_submissions en Neon PostgreSQL.
 * Apenas detecta una empresa nueva con prototipo_estado = 'No se ha hecho',
 * dispara automáticamente el agente de Antigravity para construir el prototipo
 * estático (HTML/CSS/JS), publicarlo en Hostinger y marcarlo como 'Ya se hizo'.
 *
 * Modos (env TRIGGER_MODE):
 *   - agentapi : (default en Sidecar de Antigravity App) ejecuta `agentapi new-conversation`
 *   - agy      : (para VPS 24/7) ejecuta `agy -p ... --mode=auto`
 *   - dry-run  : solo imprime el prompt que se enviaría, sin disparar nada
 *
 * Variables opcionales (.env):
 *   POLL_INTERVAL_MS=30000
 *   TRIGGER_MODE=agentapi
 *   REPO_DIR=/ruta/a/GLOBALGP
 *   AGY_BIN=agy
 *   AGENTAPI_BIN=agentapi
 */
require('dotenv').config();
const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');
const { Client } = require('pg');

const REPO_DIR = process.env.REPO_DIR || path.resolve(__dirname, '..');
const TRIGGER_MODE = (process.env.TRIGGER_MODE || 'agentapi').toLowerCase();
const POLL_INTERVAL_MS = Math.max(5000, Number(process.env.POLL_INTERVAL_MS || 30000));
const ONCE = process.argv.includes('--once');
const DRY_RUN = process.argv.includes('--dry-run') || TRIGGER_MODE === 'dry-run';

const STATE_DIR = path.join(REPO_DIR, 'tmp');
const STATE_FILE = path.join(STATE_DIR, 'watcher-state.json');

function loadState() {
  try {
    if (fs.existsSync(STATE_FILE)) {
      return JSON.parse(fs.readFileSync(STATE_FILE, 'utf8'));
    }
  } catch {
    // ignore corrupt state
  }
  return { triggered: {} };
}

function saveState(state) {
  fs.mkdirSync(STATE_DIR, { recursive: true });
  fs.writeFileSync(STATE_FILE, JSON.stringify(state, null, 2));
}

function toSlug(name) {
  return String(name || '')
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '')
    .slice(0, 48);
}

function buildAgentPrompt(row) {
  const slug = toSlug(row.business_name);
  const domain = `${slug}.${process.env.HOSTINGER_BASE_DOMAIN || 'naibaf.fun'}`;
  return [
    `Ejecuta la skill prototype-pipeline en el repositorio ${REPO_DIR} para la siguiente encuesta pendiente de Neon:`,
    `- UUID: ${row.id}`,
    `- Empresa: ${row.business_name}`,
    `- Contacto: ${row.contact_name || 'N/A'} (${row.email || 'N/A'})`,
    `- Subdominio objetivo: ${domain}`,
    `Pasos obligatorios:`,
    `1. Obtén el JSON completo con: node scripts/neon.js get ${row.id}`,
    `2. Lee las reglas de diseño en skills/design/SKILL.md, skills/design/references/01-arquitectura-ux-y-copys.md, skills/design/references/02-sistema-visual-y-animaciones.md y skills/design/references/08-rendimiento-accesibilidad-100-pagespeed.md.`,
    `3. Construye el prototipo ESTÁTICO puro (HTML + CSS + JS, sin WordPress en esta fase inicial) en sites/${slug}/ cumpliendo todas las reglas Anti-AI, sin pill badges, con FA6 SVG inline, enlaces tel:/copiar/mailto/maps, WhatsApp flotante y PageSpeed 100.`,
    `4. Crea el subdominio si no existe (node scripts/hostinger.js create ${domain}) y publica (node scripts/hostinger.js deploy-static ${domain} sites/${slug}).`,
    `5. Verifica HTTP 200 + SSL (node scripts/hostinger.js verify ${domain}).`,
    `6. Marca la encuesta como terminada en Neon: node scripts/neon.js done ${row.id} https://${domain}`,
    `7. Reporta el enlace final en vivo y confirma que ningún otro sitio existente fue afectado.`,
  ].join('\n');
}

function dispatchToAgent(prompt, row) {
  if (DRY_RUN) {
    console.log(`\n[DRY-RUN] Se dispararía agente para "${row.business_name}" (${row.id}):`);
    console.log('--- PROMPT ---');
    console.log(prompt);
    console.log('--------------\n');
    return Promise.resolve(true);
  }

  let bin;
  let args;
  if (TRIGGER_MODE === 'agentapi') {
    bin = process.env.AGENTAPI_BIN || 'agentapi';
    args = ['new-conversation', prompt];
  } else if (TRIGGER_MODE === 'agy') {
    bin = process.env.AGY_BIN || 'agy';
    args = ['-p', prompt, '--mode=auto'];
  } else {
    throw new Error(`TRIGGER_MODE inválido: ${TRIGGER_MODE}. Usa agentapi, agy o dry-run.`);
  }

  console.log(`[trigger:${TRIGGER_MODE}] Lanzando agente para "${row.business_name}" (${row.id})...`);

  return new Promise((resolve, reject) => {
    const child = spawn(bin, args, {
      cwd: REPO_DIR,
      stdio: 'inherit',
      env: process.env,
    });
    child.on('error', (err) => reject(err));
    child.on('close', (code) => {
      if (code === 0) {
        console.log(`[trigger:${TRIGGER_MODE}] Proceso finalizado OK para ${row.id}.`);
        resolve(true);
      } else {
        reject(new Error(`${bin} salió con código ${code}`));
      }
    });
  });
}

async function fetchPending() {
  const url = process.env.DATABASE_URL;
  if (!url) {
    throw new Error('DATABASE_URL no está definida en .env o en el entorno.');
  }
  const client = new Client({ connectionString: url });
  await client.connect();
  try {
    const res = await client.query(`
      SELECT id, business_name, contact_name, email, prototipo_estado, created_at
      FROM public.project_intake_submissions
      WHERE prototipo_estado = 'No se ha hecho'
      ORDER BY created_at ASC;
    `);
    return res.rows;
  } finally {
    await client.end();
  }
}

async function checkOnce() {
  const state = loadState();
  const pending = await fetchPending();

  if (pending.length === 0) {
    console.log(`[${new Date().toISOString()}] Sin encuestas pendientes.`);
    return;
  }

  // Limpia registros del estado que ya no están pendientes en Neon
  const pendingIds = new Set(pending.map((r) => r.id));
  for (const id of Object.keys(state.triggered)) {
    if (!pendingIds.has(id)) {
      delete state.triggered[id];
    }
  }
  saveState(state);

  for (const row of pending) {
    if (state.triggered[row.id]) {
      console.log(`[skip] ${row.business_name} (${row.id}) ya fue disparado en ${state.triggered[row.id]}.`);
      continue;
    }

    const prompt = buildAgentPrompt(row);
    state.triggered[row.id] = new Date().toISOString();
    saveState(state);

    try {
      await dispatchToAgent(prompt, row);
    } catch (err) {
      console.error(`[error] Falló el disparo para ${row.id}:`, err.message);
      // Permite reintentar en el siguiente ciclo si falló al arrancar
      delete state.triggered[row.id];
      saveState(state);
    }
  }
}

async function main() {
  console.log(
    `[watcher] Iniciado | mode=${DRY_RUN ? 'dry-run' : TRIGGER_MODE} | poll=${POLL_INTERVAL_MS}ms | repo=${REPO_DIR}`
  );

  if (ONCE) {
    await checkOnce();
    return;
  }

  while (true) {
    try {
      await checkOnce();
    } catch (err) {
      console.error(`[watcher] Error consultando Neon:`, err.message);
    }
    await new Promise((r) => setTimeout(r, POLL_INTERVAL_MS));
  }
}

main().catch((err) => {
  console.error('[watcher] Error fatal:', err.message);
  process.exit(1);
});
