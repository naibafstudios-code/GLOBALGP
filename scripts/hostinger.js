#!/usr/bin/env node
/**
 * Hostinger REST API CLI for NAIBAF STUDIOS prototype deployments.
 *
 * Protected domains (NEVER overwritten unless explicitly allowed):
 *   naibaf.fun, cosegui.naibaf.fun, constructoralencova.site,
 *   muebleslaperla.naibaf.fun, pipecomunicaciones.naibaf.fun,
 *   sc-beauty.naibaf.fun, graphicpaintstudio.naibaf.fun,
 *   form.naibaf.fun, quinchacolors.naibaf.fun
 *
 * Usage:
 *   node scripts/hostinger.js list
 *   node scripts/hostinger.js slug "<Business Name>"
 *   node scripts/hostinger.js create <slug.naibaf.fun>
 *   node scripts/hostinger.js deploy-static <slug.naibaf.fun> <dist_dir>
 *   node scripts/hostinger.js verify <slug.naibaf.fun>
 */
require('dotenv').config();
const fs = require('fs');
const path = require('path');
const os = require('os');
const { execFileSync } = require('child_process');

const BASE_URL = 'https://developers.hostinger.com';
const TOKEN = process.env.HOSTINGER_API_TOKEN;
const ORDER_ID = Number(process.env.HOSTINGER_ORDER_ID || 1007116439);
const USERNAME = process.env.HOSTINGER_USERNAME || 'u281761064';
const BASE_DOMAIN = process.env.HOSTINGER_BASE_DOMAIN || 'naibaf.fun';

const PROTECTED_DOMAINS = new Set([
  'naibaf.fun',
  'cosegui.naibaf.fun',
  'constructoralencova.site',
  'muebleslaperla.naibaf.fun',
  'pipecomunicaciones.naibaf.fun',
  'sc-beauty.naibaf.fun',
  'graphicpaintstudio.naibaf.fun',
  'form.naibaf.fun',
  'quinchacolors.naibaf.fun',
]);

function requireToken() {
  if (!TOKEN) {
    console.error('ERROR: HOSTINGER_API_TOKEN is not set in .env or environment.');
    process.exit(1);
  }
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

const ALLOW_PROTECTED = process.argv.includes('--allow-protected');

function assertSafeDomain(domain) {
  if (!domain) {
    console.error('ERROR: Debes indicar el dominio.');
    process.exit(1);
  }
  if (domain.toLowerCase() === 'naibaf.fun') {
    console.error('BLOQUEADO: "naibaf.fun" es el dominio principal y está protegido.');
    process.exit(1);
  }
  if (!ALLOW_PROTECTED && PROTECTED_DOMAINS.has(domain.toLowerCase())) {
    console.error(`BLOQUEADO: "${domain}" es un sitio protegido y no puede modificarse automáticamente (usa --allow-protected solo con orden directa del usuario).`);
    process.exit(1);
  }
}

async function api(method, apiPath, body = null) {
  requireToken();
  const res = await fetch(`${BASE_URL}${apiPath}`, {
    method,
    headers: {
      Authorization: `Bearer ${TOKEN}`,
      Accept: 'application/json',
      'User-Agent': 'naibaf-studios-deployer/1.0',
      ...(body ? { 'Content-Type': 'application/json' } : {}),
    },
    ...(body ? { body: JSON.stringify(body) } : {}),
  });
  const text = await res.text();
  let data;
  try {
    data = text ? JSON.parse(text) : null;
  } catch {
    data = { raw: text };
  }
  if (!res.ok) {
    const err = new Error(`Hostinger API ${method} ${apiPath} -> HTTP ${res.status}: ${JSON.stringify(data)}`);
    err.status = res.status;
    err.data = data;
    throw err;
  }
  return data;
}

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

async function listWebsites() {
  const res = await api('GET', `/api/hosting/v1/websites?order_id=${ORDER_ID}&per_page=100`);
  const rows = (res.data || []).map((w) => ({
    domain: w.domain,
    vhost_type: w.vhost_type,
    website_type: w.website_type,
    is_enabled: w.is_enabled,
    created_at: w.created_at,
  }));
  console.table(rows);
  return res.data || [];
}

async function waitForSetup(domain, timeoutMs = 300000) {
  const start = Date.now();
  while (Date.now() - start < timeoutMs) {
    const res = await api(
      'GET',
      `/api/hosting/v1/onboardings?order_id=${ORDER_ID}&domain=${encodeURIComponent(domain)}`
    );
    const items = res.data || res || [];
    const match = Array.isArray(items)
      ? items.find((item) => item.domain === domain)
      : null;
    const status = match?.status;
    console.log(`[setup] ${domain} -> status: ${status || 'unknown'}`);
    if (status === 'completed') return match;
    if (status === 'failed') {
      throw new Error(`El setup de ${domain} falló en Hostinger.`);
    }
    await sleep(12000);
  }
  throw new Error(`Timeout esperando a que termine el setup de ${domain}.`);
}

async function createWebsite(domain) {
  assertSafeDomain(domain);
  console.log(`Creando sitio ${domain} en order_id=${ORDER_ID}...`);
  const created = await api('POST', `/api/hosting/v1/orders/${ORDER_ID}/onboardings`, {
    domain,
  });
  console.log('Setup iniciado:', JSON.stringify(created));
  await waitForSetup(domain);
  console.log(`Sitio ${domain} listo.`);
}

async function uploadZipViaTus(domain, zipFilePath, remoteName = 'deploy.zip') {
  const creds = await api('POST', '/api/hosting/v1/files/upload-urls', {
    username: USERNAME,
    domain,
  });
  const { url, auth_key, rest_auth_key } = creds;
  if (!url || !auth_key || !rest_auth_key) {
    throw new Error(`Respuesta inesperada de upload-urls: ${JSON.stringify(creds)}`);
  }
  const buffer = fs.readFileSync(zipFilePath);
  const baseUploadUrl = url.replace(/\/+$/, '');
  const targetUrl = `${baseUploadUrl}/${remoteName}`;

  const initRes = await fetch(`${targetUrl}?override=true`, {
    method: 'POST',
    headers: {
      'X-Auth': auth_key,
      'X-Auth-Rest': rest_auth_key,
      'Tus-Resumable': '1.0.0',
      'Upload-Length': String(buffer.length),
      'Upload-Offset': '0',
      'User-Agent': 'naibaf-studios-deployer/1.0',
    },
  });
  if (initRes.status !== 201 && initRes.status !== 200) {
    throw new Error(`TUS POST falló (${initRes.status}): ${await initRes.text()}`);
  }

  const patchRes = await fetch(targetUrl, {
    method: 'PATCH',
    headers: {
      'X-Auth': auth_key,
      'X-Auth-Rest': rest_auth_key,
      'Tus-Resumable': '1.0.0',
      'Upload-Offset': '0',
      'Content-Type': 'application/offset+octet-stream',
      'User-Agent': 'naibaf-studios-deployer/1.0',
    },
    body: buffer,
  });
  if (!patchRes.ok) {
    throw new Error(`TUS PATCH falló (${patchRes.status}): ${await patchRes.text()}`);
  }
  console.log(`Archivo ${remoteName} (${buffer.length} bytes) subido a ${domain}.`);
}

async function verifySite(domain) {
  const url = `https://${domain}`;
  const res = await fetch(url, {
    method: 'GET',
    redirect: 'follow',
    headers: { 'User-Agent': 'naibaf-studios-verifier/1.0' },
  });
  console.log(`[verify] ${url} -> HTTP ${res.status}`);
  if (res.status !== 200) {
    throw new Error(`Verificación falló para ${url}: HTTP ${res.status}`);
  }
  return { url, status: res.status };
}

async function deployStatic(domain, distDir) {
  assertSafeDomain(domain);
  const absDist = path.resolve(distDir);
  if (!fs.existsSync(path.join(absDist, 'index.html'))) {
    throw new Error(`No se encontró index.html en ${absDist}. Compila el proyecto antes de desplegar.`);
  }

  const tmpZip = path.join(os.tmpdir(), `hostinger-${domain}-${Date.now()}.zip`);
  try {
    execFileSync('python3', [
      '-c',
      `import os, sys, zipfile
src, dst = sys.argv[1], sys.argv[2]
with zipfile.ZipFile(dst, 'w', zipfile.ZIP_DEFLATED) as zf:
    for root, _, files in os.walk(src):
        for f in files:
            full = os.path.join(root, f)
            zf.write(full, os.path.relpath(full, src))`,
      absDist,
      tmpZip,
    ]);
    await uploadZipViaTus(domain, tmpZip, 'deploy.zip');
    const deployRes = await api(
      'POST',
      `/api/hosting/v1/accounts/${USERNAME}/websites/${encodeURIComponent(domain)}/deploy`,
      { archive_path: 'deploy.zip' }
    );
    console.log('Deploy lanzado:', JSON.stringify(deployRes));
    await sleep(5000);
    await verifySite(domain);
  } finally {
    if (fs.existsSync(tmpZip)) fs.unlinkSync(tmpZip);
  }
}

async function main() {
  const [, , cmd, ...args] = process.argv;
  if (!cmd || ['help', '-h', '--help'].includes(cmd)) {
    console.log(`Usage:
  node scripts/hostinger.js list
  node scripts/hostinger.js slug "<Business Name>"
  node scripts/hostinger.js create <slug.${BASE_DOMAIN}>
  node scripts/hostinger.js deploy-static <slug.${BASE_DOMAIN}> <dist_dir>
  node scripts/hostinger.js verify <slug.${BASE_DOMAIN}>`);
    process.exit(0);
  }

  if (cmd === 'list') {
    await listWebsites();
  } else if (cmd === 'slug') {
    const s = toSlug(args.join(' '));
    console.log(`${s}.${BASE_DOMAIN}`);
  } else if (cmd === 'create') {
    await createWebsite(args[0]);
  } else if (cmd === 'deploy-static') {
    await deployStatic(args[0], args[1]);
  } else if (cmd === 'verify') {
    await verifySite(args[0]);
  } else {
    console.error(`Comando desconocido: ${cmd}`);
    process.exit(1);
  }
}

main().catch((err) => {
  console.error('HOSTINGER_ERROR:', err.message);
  process.exit(1);
});
