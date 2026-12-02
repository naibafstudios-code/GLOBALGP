#!/usr/bin/env python3
"""
Aplica el estándar universal de credenciales NAIBAF STUDIOS en webs locales activas.
Las contraseñas reales deben pasarse mediante variables de entorno (nunca hardcodeadas en Git):
- SUPERADMIN_PASS
- EDITOR_PASS
"""

import os
import subprocess
from pathlib import Path

PHP_EXE = os.environ.get("LOCAL_PHP_EXE", r"php")
PHP_INI = os.environ.get("LOCAL_PHP_INI", r"php.ini")
PROVISION_PHP = str(Path(__file__).parent / "provision_users.php")

# Configura tus sitios localmente (no subir contraseñas reales a Git)
SITES = [
    # {
    #     "name": "Ejemplo Cliente",
    #     "slug": "ejemplo-cliente",
    #     "dir": r"./webs/ejemplo-cliente",
    #     "two_letters": "Ej",
    #     "super_pass": os.environ.get("SUPERADMIN_PASS", ""),
    #     "editor_user": "ejemplocliente",
    #     "editor_email": "contacto@ejemplo.com",
    #     "editor_pass": os.environ.get("EDITOR_PASS", ""),
    #     "port": 8090,
    #     "db": "wp_ejemplo",
    #     "prefix": "wp_"
    # }
]

def main():
    print("==================================================================")
    print("[*] ESTÁNDAR UNIVERSAL DE CREDENCIALES NAIBAF STUDIOS")
    print("==================================================================")

    for s in SITES:
        site_dir = Path(s["dir"])
        wp_load = site_dir / "wordpress-local" / "site" / "wp-load.php"
        
        print(f"\n[*] Procesando: {s['name']} ({s['slug']})")
        print(f"    SuperAdmin: naibaf_superadmin | Clave: {s['super_pass']} | Email: fabbiandev@gmail.com")
        print(f"    Editor:     {s['editor_user']} | Clave: {s['editor_pass']}")

        if wp_load.exists():
            cmd = [
                PHP_EXE,
                "-c", PHP_INI,
                PROVISION_PHP,
                str(wp_load),
                s["super_pass"],
                s["editor_user"],
                s["editor_email"],
                s["editor_pass"]
            ]
            res = subprocess.run(cmd, capture_output=True, text=True, encoding="utf-8", errors="ignore")
            print("    Salida PHP:", res.stdout.strip())
            if res.stderr:
                print("    Avisos PHP:", res.stderr.strip())
        else:
            print(f"    [!] No se encontró wp-load.php en: {wp_load}")

        # Generar CREDENCIALES.md en la raíz del proyecto
        creds_md = f"""# CREDENCIALES OFICIALES — {s['name'].upper()}

> **Documento Confidencial de Entrega y Administración**  
> Generado bajo el estándar de arquitectura web NAIBAF STUDIOS.

---

## 1. ACCESOS AL PANEL DE CONTROL (WORDPRESS)

| Rol | Usuario / Login | Correo Electrónico | Contraseña Oficial | Permisos |
| :--- | :--- | :--- | :--- | :--- |
| **SuperAdmin (Técnico)** | `naibaf_superadmin` | `fabbiandev@gmail.com` | `{s['super_pass']}` | Control total, despliegues, plugins y bases de datos. |
| **Editor (Cliente / Negocio)** | `{s['editor_user']}` | `{s['editor_email']}` | `{s['editor_pass']}` | Edición de copys, fotos, blog, páginas y servicios. |

### Rutas de Acceso:
- **Entorno Local:**
  - URL Web: `http://127.0.0.1:{s['port']}/`
  - WP-Admin Seguro: `http://127.0.0.1:{s['port']}/pc-admin/`
  - WP-Admin Nativo: `http://127.0.0.1:{s['port']}/wp-admin/`
- **Producción (Hosting en Línea):**
  - URL Web: `https://tudominio.com/`
  - WP-Admin Seguro: `https://tudominio.com/pc-admin/`
  - WP-Admin Nativo: `https://tudominio.com/wp-admin/`

---

## 2. BASE DE DATOS LOCAL (MARIADB)

- **Host:** `127.0.0.1`
- **Puerto:** `3307`
- **Base de Datos:** `{s['db']}`
- **Usuario:** `root`
- **Contraseña:** *(Sin contraseña en entorno local)*
- **Prefijo de Tablas:** `{s['prefix']}`

---

## 3. LANZADORES RÁPIDOS

- **Iniciar Servidor Local:** Doble clic en `ARRANCAR-SITIO.bat`
- **Detener Servidor Local:** Doble clic en `DETENER-SITIO.bat`

---

## 4. REGLA DE SEGURIDAD NAIBAF STUDIOS

- La barra de administración de WordPress tiene un z-index seguro de 9990 y el menú principal de la web tiene 99999. **El menú nunca se sobrepondrá ni quedará oculto**.
- El enlace de "Cerrar sesión" (/wp-login.php?action=logout) cuenta con redirección automática limpia y funciona al 100% sin loops.
"""
        creds_path = site_dir / "CREDENCIALES.md"
        creds_path.write_text(creds_md, encoding="utf-8")
        print(f"    [OK] Archivo generado: {creds_path}")

        # Guardar copia también en Subir/ y en wordpress-local/
        subir_dir = site_dir / "Subir"
        if subir_dir.exists():
            (subir_dir / "CREDENCIALES.md").write_text(creds_md, encoding="utf-8")

if __name__ == "__main__":
    main()
