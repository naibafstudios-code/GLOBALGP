# GLOBALGP — NAIBAF STUDIOS Prototype Automation

Repositorio para automatizar la creación y publicación de prototipos web de clientes desde encuestas en **Neon PostgreSQL** hacia **Hostinger** (`<slug>.naibaf.fun`).

## Estructura del repositorio

```text
.
├── .agents/
│   └── skills/
│       └── prototype-pipeline/
│           └── SKILL.md          # Skill orquestadora (Neon -> Build -> Hostinger -> Neon)
├── skills/
│   └── design/                   # <-- Subir aquí la skill de diseño (SKILL.md + recursos)
├── scripts/
│   ├── neon.js                   # CLI para consultar y actualizar Neon PostgreSQL
│   └── hostinger.js              # CLI para listar, crear subdominios y desplegar en Hostinger
├── sites/                        # Proyectos web generados (uno por cliente: sites/<slug>/)
├── .env.example                  # Plantilla de variables de entorno (NO subir .env)
└── package.json
```

## Comandos rápidos

```bash
# Instalar dependencias
npm install

# Ver todas las encuestas en Neon
node scripts/neon.js list

# Ver solo encuestas pendientes
node scripts/neon.js pending

# Listar sitios actuales en Hostinger
node scripts/hostinger.js list
```

## Seguridad
- Este repositorio puede ser público: **nunca** subas `.env` ni tokens reales a Git.
- Configura tus credenciales localmente en `.env` tomando como base `.env.example`.
