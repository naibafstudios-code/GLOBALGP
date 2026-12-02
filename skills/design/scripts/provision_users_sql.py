#!/usr/bin/env python3
"""
Aprovisionamiento de credenciales universales NAIBAF STUDIOS vía SQL directo en MariaDB.
Usa variables de entorno para contraseñas (nunca hardcodeadas en Git).
"""

import hashlib
import os
import subprocess
from pathlib import Path

MARIADB_BIN = os.environ.get("LOCAL_MARIADB_BIN", "mariadb")

# Configura tus sitios localmente (no subir contraseñas reales a Git)
SITES = [
    # {
    #     "name": "Ejemplo Cliente",
    #     "slug": "ejemplo-cliente",
    #     "dir": r"./webs/ejemplo-cliente",
    #     "super_user": "naibaf_superadmin",
    #     "super_email": os.environ.get("SUPERADMIN_EMAIL", "admin@example.com"),
    #     "super_pass": os.environ.get("SUPERADMIN_PASS", ""),
    #     "editor_user": "ejemplocliente",
    #     "editor_email": "contacto@ejemplo.com",
    #     "editor_pass": os.environ.get("EDITOR_PASS", ""),
    #     "port": 8090,
    #     "db": "wp_ejemplo",
    #     "prefix": "wp_"
    # }
]

def run_sql(db: str, query: str):
    cmd = [
        MARIADB_BIN,
        "-h", "127.0.0.1",
        "-P", "3307",
        "-u", "root",
        "-D", db,
        "-e", query
    ]
    res = subprocess.run(cmd, capture_output=True, text=True, encoding="utf-8", errors="ignore")
    return res

def provision_site(s):
    db = s["db"]
    prefix = s["prefix"]
    site_dir = Path(s["dir"])

    print(f"\n==================================================================")
    print(f"[*] Aprovisionando credenciales para: {s['name']}")
    print(f"    BD: {db} (Prefijo: {prefix}) | Puerto Local: {s['port']}")
    print(f"    SuperAdmin: {s['super_user']} | {s['super_email']} | {s['super_pass']}")
    print(f"    Editor:     {s['editor_user']} | {s['editor_email']} | {s['editor_pass']}")
    print(f"==================================================================")

    # 1. SuperAdmin
    super_hash = hashlib.md5(s["super_pass"].encode("utf-8")).hexdigest()
    sql_check_super = f"SELECT ID FROM `{prefix}users` WHERE user_login = '{s['super_user']}' OR user_email = '{s['super_email']}';"
    res = run_sql(db, sql_check_super)
    lines = [l.strip() for l in res.stdout.strip().split("\n") if l.strip() and "ID" not in l]

    if lines:
        uid = lines[0]
        sql_update = f"""
        UPDATE `{prefix}users` 
        SET user_login = '{s['super_user']}', user_pass = '{super_hash}', user_email = '{s['super_email']}', display_name = 'SuperAdmin NAIBAF' 
        WHERE ID = {uid};
        UPDATE `{prefix}usermeta` SET meta_value = 'a:1:{{s:13:\"administrator\";b:1;}}' WHERE user_id = {uid} AND meta_key = '{prefix}capabilities';
        UPDATE `{prefix}usermeta` SET meta_value = '10' WHERE user_id = {uid} AND meta_key = '{prefix}user_level';
        """
        run_sql(db, sql_update)
        print(f"  [OK] SuperAdmin actualizado (User ID: {uid})")
    else:
        sql_insert = f"""
        INSERT INTO `{prefix}users` (user_login, user_pass, user_nicename, user_email, user_status, display_name, user_registered)
        VALUES ('{s['super_user']}', '{super_hash}', '{s['super_user']}', '{s['super_email']}', 0, 'SuperAdmin NAIBAF', NOW());
        SET @new_id = LAST_INSERT_ID();
        INSERT INTO `{prefix}usermeta` (user_id, meta_key, meta_value) VALUES
        (@new_id, '{prefix}capabilities', 'a:1:{{s:13:\"administrator\";b:1;}}'),
        (@new_id, '{prefix}user_level', '10'),
        (@new_id, 'nickname', '{s['super_user']}'),
        (@new_id, 'first_name', 'Naibaf'),
        (@new_id, 'last_name', 'SuperAdmin');
        """
        run_sql(db, sql_insert)
        print("  [OK] SuperAdmin creado en base de datos.")

    # 2. Editor del Cliente
    editor_hash = hashlib.md5(s["editor_pass"].encode("utf-8")).hexdigest()
    sql_check_editor = f"SELECT ID FROM `{prefix}users` WHERE user_login = '{s['editor_user']}';"
    res_ed = run_sql(db, sql_check_editor)
    lines_ed = [l.strip() for l in res_ed.stdout.strip().split("\n") if l.strip() and "ID" not in l]

    if lines_ed:
        uid_ed = lines_ed[0]
        sql_update_ed = f"""
        UPDATE `{prefix}users` 
        SET user_pass = '{editor_hash}', user_email = '{s['editor_email']}', display_name = '{s['name']}' 
        WHERE ID = {uid_ed};
        UPDATE `{prefix}usermeta` SET meta_value = 'a:1:{{s:6:\"editor\";b:1;}}' WHERE user_id = {uid_ed} AND meta_key = '{prefix}capabilities';
        UPDATE `{prefix}usermeta` SET meta_value = '7' WHERE user_id = {uid_ed} AND meta_key = '{prefix}user_level';
        """
        run_sql(db, sql_update_ed)
        print(f"  [OK] Editor actualizado (User ID: {uid_ed})")
    else:
        sql_insert_ed = f"""
        INSERT INTO `{prefix}users` (user_login, user_pass, user_nicename, user_email, user_status, display_name, user_registered)
        VALUES ('{s['editor_user']}', '{editor_hash}', '{s['editor_user']}', '{s['editor_email']}', 0, '{s['name']}', NOW());
        SET @ed_id = LAST_INSERT_ID();
        INSERT INTO `{prefix}usermeta` (user_id, meta_key, meta_value) VALUES
        (@ed_id, '{prefix}capabilities', 'a:1:{{s:6:\"editor\";b:1;}}'),
        (@ed_id, '{prefix}user_level', '7'),
        (@ed_id, 'nickname', '{s['editor_user']}'),
        (@ed_id, 'first_name', '{s['name']}'),
        (@ed_id, 'last_name', 'Editor');
        """
        run_sql(db, sql_insert_ed)
        print("  [OK] Editor creado en base de datos.")

    # 3. Generar CREDENCIALES.md en la raíz del proyecto
    creds_md = f"""# CREDENCIALES OFICIALES — {s['name'].upper()}

> **Documento Confidencial de Entrega y Administración**  
> Generado bajo el estándar de arquitectura web NAIBAF STUDIOS.

---

## 1. ACCESOS AL PANEL DE CONTROL (WORDPRESS)

| Rol | Usuario / Login | Correo Electrónico | Contraseña Oficial | Permisos |
| :--- | :--- | :--- | :--- | :--- |
| **SuperAdmin (Técnico)** | `{s['super_user']}` | `{s['super_email']}` | `{s['super_pass']}` | Control total, despliegues, plugins y bases de datos. |
| **Editor (Cliente / Dueño)** | `{s['editor_user']}` | `{s['editor_email']}` | `{s['editor_pass']}` | Edición de contenidos, páginas, testimonios y servicios. |

### Rutas de Acceso:
- **Entorno Local:**
  - URL Web: `http://127.0.0.1:{s['port']}/`
  - WP-Admin Seguro: `http://127.0.0.1:{s['port']}/pc-admin/`
  - WP-Admin Nativo: `http://127.0.0.1:{s['port']}/wp-admin/`
- **Producción (Hosting en Línea tras Restauración WPvivid):**
  - URL Web: `https://tudominio.com/`
  - WP-Admin Seguro: `https://tudominio.com/pc-admin/`
  - WP-Admin Nativo: `https://tudominio.com/wp-admin/`

---

## 2. REGLA DETERMINÍSTICA DE CONTRASEÑA SUPERADMIN
- **Fórmula:** Primeras 2 letras de la marca en mayúscula/minúscula + número pi (`31416`) + `20` + `$`
- Para **{s['name']}** -> Primeras 2 letras: `{s['super_pass'][:2]}` -> Contraseña: `{s['super_pass']}`
- Correo universal: `{s['super_email']}`

---

## 3. BASE DE DATOS LOCAL (MARIADB)
- **Host:** `127.0.0.1`
- **Puerto:** `3307`
- **Base de Datos:** `{s['db']}`
- **Usuario:** `root`
- **Contraseña:** *(Sin contraseña en entorno local)*
- **Prefijo de Tablas:** `{s['prefix']}`

---

## 4. LANZADORES RÁPIDOS
- **Iniciar Servidor Local:** Doble clic en `ARRANCAR-SITIO.bat`
- **Detener Servidor Local:** Doble clic en `DETENER-SITIO.bat`

---

## 5. REGLAS DE ORO DE CONVERSIÓN Y ARQUITECTURA
1. **Efecto Deseo y Sugestión Inmediata:** La estructura de la web seduce visual y psicológicamente al visitante para que tome acción inmediata. *Nunca se escribe literalmente la frase 'Lo veo lo quiero' en textos, títulos o botones de la web.*
2. **Ley de Vida Admin Bar:** El menú principal tiene un z-index superior a la barra de administración y cuenta con un margen de seguridad. Nunca queda tapado.
3. **Cierre de Sesión Limpio:** El logout funciona directamente y redirige al login sin bucles.
4. **Enlaces de Contacto Vivos:** Al hacer clic en teléfono abre la app con botón interactivo de copiar; correo abre mailto; dirección abre Google Maps.
"""
    creds_file = site_dir / "CREDENCIALES.md"
    creds_file.write_text(creds_md, encoding="utf-8")
    print(f"  [OK] Archivo generado: {creds_file}")

    # Copiar a Subir
    subir_dir = site_dir / "Subir"
    if subir_dir.exists():
        (subir_dir / "CREDENCIALES.md").write_text(creds_md, encoding="utf-8")

def main():
    for s in SITES:
        provision_site(s)
    print("\n[OK] Todos los usuarios y archivos de credenciales aprovisionados con éxito.")

if __name__ == "__main__":
    main()
