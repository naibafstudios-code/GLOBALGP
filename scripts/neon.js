#!/usr/bin/env node
/**
 * Neon PostgreSQL CLI for NAIBAF STUDIOS project_intake_submissions.
 *
 * Usage:
 *   node scripts/neon.js list
 *   node scripts/neon.js pending [--json]
 *   node scripts/neon.js get <uuid>
 *   node scripts/neon.js done <uuid> [prototype_url]
 */
require('dotenv').config();
const { Client } = require('pg');

function getClient() {
  const url = process.env.DATABASE_URL;
  if (!url) {
    console.error('ERROR: DATABASE_URL is not set in .env or environment.');
    process.exit(1);
  }
  return new Client({ connectionString: url });
}

async function hasUrlColumn(client) {
  const res = await client.query(`
    SELECT 1
    FROM information_schema.columns
    WHERE table_schema = 'public'
      AND table_name = 'project_intake_submissions'
      AND column_name = 'prototipo_url'
    LIMIT 1;
  `);
  return res.rowCount > 0;
}

async function main() {
  const [, , cmd, ...args] = process.argv;
  const jsonFlag = args.includes('--json');

  if (!cmd || ['help', '-h', '--help'].includes(cmd)) {
    console.log(`Usage:
  node scripts/neon.js list
  node scripts/neon.js pending [--json]
  node scripts/neon.js get <uuid>
  node scripts/neon.js done <uuid> [prototype_url]`);
    process.exit(0);
  }

  const client = getClient();
  await client.connect();

  try {
    const withUrl = await hasUrlColumn(client);
    const urlSelect = withUrl ? ', prototipo_url' : '';

    if (cmd === 'list') {
      const res = await client.query(`
        SELECT id, business_name, contact_name, email, prototipo_estado${urlSelect}, created_at
        FROM public.project_intake_submissions
        ORDER BY created_at DESC;
      `);
      if (jsonFlag) {
        console.log(JSON.stringify(res.rows, null, 2));
      } else {
        console.table(res.rows);
      }
    } else if (cmd === 'pending') {
      const res = await client.query(`
        SELECT id, business_name, contact_name, email, answers, prototipo_estado${urlSelect}, created_at
        FROM public.project_intake_submissions
        WHERE prototipo_estado = 'No se ha hecho'
        ORDER BY created_at DESC;
      `);
      if (jsonFlag) {
        console.log(JSON.stringify(res.rows, null, 2));
      } else if (res.rows.length === 0) {
        console.log('No hay encuestas pendientes (prototipo_estado = "No se ha hecho").');
      } else {
        console.table(
          res.rows.map((r) => ({
            id: r.id,
            business_name: r.business_name,
            contact_name: r.contact_name,
            email: r.email,
            prototipo_estado: r.prototipo_estado,
            created_at: r.created_at,
          }))
        );
      }
    } else if (cmd === 'get') {
      const id = args[0];
      if (!id) {
        console.error('ERROR: Debes proporcionar el UUID de la encuesta.');
        process.exit(1);
      }
      const res = await client.query(
        `SELECT id, business_name, contact_name, email, answers, prototipo_estado${urlSelect}, created_at
         FROM public.project_intake_submissions
         WHERE id = $1;`,
        [id]
      );
      if (res.rowCount === 0) {
        console.error(`No se encontró ninguna encuesta con id=${id}`);
        process.exit(1);
      }
      console.log(JSON.stringify(res.rows[0], null, 2));
    } else if (cmd === 'done') {
      const id = args[0];
      const url = args[1] || null;
      if (!id) {
        console.error('ERROR: Debes proporcionar el UUID de la encuesta.');
        process.exit(1);
      }
      let res;
      if (withUrl && url) {
        res = await client.query(
          `UPDATE public.project_intake_submissions
           SET prototipo_estado = 'Ya se hizo', prototipo_url = $2
           WHERE id = $1
           RETURNING id, business_name, prototipo_estado, prototipo_url;`,
          [id, url]
        );
      } else {
        res = await client.query(
          `UPDATE public.project_intake_submissions
           SET prototipo_estado = 'Ya se hizo'
           WHERE id = $1
           RETURNING id, business_name, prototipo_estado;`,
          [id]
        );
        if (url && !withUrl) {
          console.warn(
            'AVISO: La columna prototipo_url aún no existe en la tabla; solo se actualizó prototipo_estado.'
          );
        }
      }
      if (res.rowCount === 0) {
        console.error(`No se encontró ninguna encuesta con id=${id}`);
        process.exit(1);
      }
      console.log('Actualizado:', JSON.stringify(res.rows[0], null, 2));
    } else {
      console.error(`Comando desconocido: ${cmd}`);
      process.exit(1);
    }
  } finally {
    await client.end();
  }
}

main().catch((err) => {
  console.error('NEON_ERROR:', err.message);
  process.exit(1);
});
