"""
Deploy Local Launcher BAT Files
Generates and deploys ARRANCAR-SITIO.bat and DETENER-SITIO.bat
for all existing WordPress local projects and writes template files to starter-templates.
"""
from pathlib import Path

STARTER_TEMPLATE_DIR = Path(r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\skills\web-corporativa-conversion-wp\assets\starter-templates")

PROJECTS = [
    {
        "root": Path(r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\webs\sc-beauty-sandra-culma"),
        "title": "SC Beauty Studio · Sandra Culma",
        "url": "http://127.0.0.1:8090/",
        "admin_url": "http://127.0.0.1:8090/pc-admin/",
        "user": "sc_admin",
        "port": 8090,
    },
    {
        "root": Path(r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\webs\GraphicPaint Studio"),
        "title": "Graphics Paint Studio",
        "url": "http://127.0.0.1:8092/",
        "admin_url": "http://127.0.0.1:8092/wp-admin/",
        "user": "admin_gp",
        "port": 8092,
    },
    {
        "root": Path(r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\webs\pipecomunicaciones"),
        "title": "Pipe Comunicaciones (Fibra Óptica e Internet)",
        "url": "http://localhost:8085/",
        "admin_url": "http://localhost:8085/wp-admin/",
        "user": "pipe_admin",
        "port": 8085,
    },
    {
        "root": Path(r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\webs\PAGINAS A DESARROLLAR PARA PORTAFOLIO\01-clinica-odontologica"),
        "title": "Clínica Dental Aura & Sonrisa",
        "url": "http://127.0.0.1:8086/",
        "admin_url": "http://127.0.0.1:8086/wp-admin/",
        "user": "aura_admin",
        "port": 8086,
    },
    {
        "root": Path(r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\webs\PAGINAS A DESARROLLAR PARA PORTAFOLIO\02-hotel-alojamiento"),
        "title": "Hotel Boutique Tierra & Niebla",
        "url": "http://127.0.0.1:8087/",
        "admin_url": "http://127.0.0.1:8087/wp-admin/",
        "user": "tierra_admin",
        "port": 8087,
    },
    {
        "root": Path(r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\webs\PAGINAS A DESARROLLAR PARA PORTAFOLIO\03-inmobiliaria"),
        "title": "Valle & Colina Inmobiliaria Boutique",
        "url": "http://127.0.0.1:8088/",
        "admin_url": "http://127.0.0.1:8088/wp-admin/",
        "user": "valle_admin",
        "port": 8088,
    },
]

def make_start_bat(title: str, url: str, admin_url: str, user: str, port: int) -> str:
    lines = [
        "@echo off",
        "chcp 65001 >nul",
        f"title Arrancar Servidor Local — {title}",
        "",
        "echo ======================================================================",
        "echo    NAIBAF STUDIOS — INICIADOR DE SERVIDOR LOCAL WORDPRESS",
        f"echo    Proyecto: {title}",
        "echo ======================================================================",
        "echo.",
        "",
        'set "SCRIPT_DIR=%~dp0"',
        'set "PS1_FILE="',
        "",
        'if exist "%SCRIPT_DIR%wordpress-local\\iniciar-wordpress.ps1" (',
        '    set "PS1_FILE=%SCRIPT_DIR%wordpress-local\\iniciar-wordpress.ps1"',
        ') else if exist "%SCRIPT_DIR%iniciar-wordpress.ps1" (',
        '    set "PS1_FILE=%SCRIPT_DIR%iniciar-wordpress.ps1"',
        ")",
        "",
        'if "%PS1_FILE%"=="" (',
        "    echo [ERROR] No se encontro iniciar-wordpress.ps1 en el proyecto.",
        "    pause",
        "    exit /b 1",
        ")",
        "",
        f"echo [*] Levantando servicios en segundo plano (MariaDB 3307 + PHP {port})...",
        'powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%PS1_FILE%"',
        "if %ERRORLEVEL% NEQ 0 (",
        "    echo.",
        "    echo [ERROR] Ocurrio un error al ejecutar el script de inicio.",
        "    pause",
        "    exit /b %ERRORLEVEL%",
        ")",
        "",
        "echo.",
        "echo ======================================================================",
        "echo   [OK] Servidor activo en segundo plano",
        f"echo   - Sitio Web:   {url}",
        f"echo   - Panel Admin: {admin_url}",
        f"echo   - Usuario:     {user}",
        "echo ======================================================================",
        "echo [*] Abriendo el sitio en tu navegador...",
        f"start {url}",
        "echo.",
        "echo Puedes cerrar esta ventana. Los servicios continuaran en ejecucion.",
        "echo Para detener el servidor ejecuta: DETENER-SITIO.bat",
        "echo ======================================================================",
        "ping -n 4 127.0.0.1 >nul",
        "",
    ]
    return "\r\n".join(lines)

def make_stop_bat(title: str) -> str:
    lines = [
        "@echo off",
        "chcp 65001 >nul",
        f"title Detener Servidor Local — {title}",
        "",
        "echo ======================================================================",
        "echo    NAIBAF STUDIOS — DETENER SERVIDOR LOCAL WORDPRESS",
        f"echo    Proyecto: {title}",
        "echo ======================================================================",
        "echo.",
        "",
        'set "SCRIPT_DIR=%~dp0"',
        'set "PS1_FILE="',
        "",
        'if exist "%SCRIPT_DIR%wordpress-local\\detener-wordpress.ps1" (',
        '    set "PS1_FILE=%SCRIPT_DIR%wordpress-local\\detener-wordpress.ps1"',
        ') else if exist "%SCRIPT_DIR%detener-wordpress.ps1" (',
        '    set "PS1_FILE=%SCRIPT_DIR%detener-wordpress.ps1"',
        ")",
        "",
        'if "%PS1_FILE%"=="" (',
        "    echo [ERROR] No se encontro detener-wordpress.ps1 en el proyecto.",
        "    pause",
        "    exit /b 1",
        ")",
        "",
        "echo [*] Deteniendo servidor local...",
        'powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%PS1_FILE%"',
        "echo.",
        "echo ======================================================================",
        f"echo   [OK] Servidor de {title} detenido con exito.",
        "echo ======================================================================",
        "ping -n 3 127.0.0.1 >nul",
        "",
    ]
    return "\r\n".join(lines)

def make_generic_template_start() -> str:
    lines = [
        "@echo off",
        "chcp 65001 >nul",
        "title Arrancar Servidor Local — NAIBAF STUDIOS",
        "",
        "echo ======================================================================",
        "echo    NAIBAF STUDIOS — INICIADOR DE SERVIDOR LOCAL WORDPRESS",
        "echo ======================================================================",
        "echo.",
        "",
        'set "SCRIPT_DIR=%~dp0"',
        'set "PS1_FILE="',
        "",
        'if exist "%SCRIPT_DIR%wordpress-local\\iniciar-wordpress.ps1" (',
        '    set "PS1_FILE=%SCRIPT_DIR%wordpress-local\\iniciar-wordpress.ps1"',
        ') else if exist "%SCRIPT_DIR%iniciar-wordpress.ps1" (',
        '    set "PS1_FILE=%SCRIPT_DIR%iniciar-wordpress.ps1"',
        ")",
        "",
        'if "%PS1_FILE%"=="" (',
        "    echo [ERROR] No se encontro iniciar-wordpress.ps1 en el proyecto.",
        "    pause",
        "    exit /b 1",
        ")",
        "",
        "echo [*] Levantando servicios en segundo plano (MariaDB + PHP Server)...",
        'powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%PS1_FILE%"',
        "if %ERRORLEVEL% NEQ 0 (",
        "    echo.",
        "    echo [ERROR] Ocurrio un error al ejecutar el script de inicio.",
        "    pause",
        "    exit /b %ERRORLEVEL%",
        ")",
        "",
        "echo [*] Abriendo el sitio en tu navegador...",
        'powershell.exe -NoProfile -ExecutionPolicy Bypass -Command "$f = \'%PS1_FILE%\'; $c = Get-Content $f -Raw; if ($c -match \'(http://[^\s`\"\\\']+/?)\') { Start-Process $matches[1] }"',
        "echo.",
        "echo ======================================================================",
        "echo   [OK] Servidor activo en segundo plano",
        "echo   Puedes cerrar esta ventana. Los servicios continuaran en ejecucion.",
        "echo   Para detener el servidor ejecuta: DETENER-SITIO.bat",
        "echo ======================================================================",
        "ping -n 4 127.0.0.1 >nul",
        "",
    ]
    return "\r\n".join(lines)

def make_generic_template_stop() -> str:
    lines = [
        "@echo off",
        "chcp 65001 >nul",
        "title Detener Servidor Local — NAIBAF STUDIOS",
        "",
        "echo ======================================================================",
        "echo    NAIBAF STUDIOS — DETENER SERVIDOR LOCAL WORDPRESS",
        "echo ======================================================================",
        "echo.",
        "",
        'set "SCRIPT_DIR=%~dp0"',
        'set "PS1_FILE="',
        "",
        'if exist "%SCRIPT_DIR%wordpress-local\\detener-wordpress.ps1" (',
        '    set "PS1_FILE=%SCRIPT_DIR%wordpress-local\\detener-wordpress.ps1"',
        ') else if exist "%SCRIPT_DIR%detener-wordpress.ps1" (',
        '    set "PS1_FILE=%SCRIPT_DIR%detener-wordpress.ps1"',
        ")",
        "",
        'if "%PS1_FILE%"=="" (',
        "    echo [ERROR] No se encontro detener-wordpress.ps1 en el proyecto.",
        "    pause",
        "    exit /b 1",
        ")",
        "",
        "echo [*] Deteniendo servidor local...",
        'powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%PS1_FILE%"',
        "echo.",
        "echo ======================================================================",
        "echo   [OK] Servidor detenido con exito.",
        "echo ======================================================================",
        "ping -n 3 127.0.0.1 >nul",
        "",
    ]
    return "\r\n".join(lines)

def main():
    print("Iniciando despliegue de archivos BAT en proyectos...")
    
    # 1. Escribir plantillas en starter-templates
    STARTER_TEMPLATE_DIR.mkdir(parents=True, exist_ok=True)
    tpl_start = STARTER_TEMPLATE_DIR / "ARRANCAR-SITIO.bat"
    tpl_stop = STARTER_TEMPLATE_DIR / "DETENER-SITIO.bat"
    
    with open(tpl_start, "wb") as f:
        f.write(make_generic_template_start().encode("utf-8"))
    with open(tpl_stop, "wb") as f:
        f.write(make_generic_template_stop().encode("utf-8"))
    print(f"Plantillas guardadas en: {STARTER_TEMPLATE_DIR}")
    
    # 2. Desplegar en proyectos existentes
    for p in PROJECTS:
        root = p["root"]
        if not root.exists():
            print(f"[SKIP] Ruta no existe: {root}")
            continue
            
        start_bat_content = make_start_bat(
            p["title"], p["url"], p["admin_url"], p["user"], p["port"]
        )
        stop_bat_content = make_stop_bat(p["title"])
        
        # En la raiz del proyecto
        with open(root / "ARRANCAR-SITIO.bat", "wb") as f:
            f.write(start_bat_content.encode("utf-8"))
        with open(root / "DETENER-SITIO.bat", "wb") as f:
            f.write(stop_bat_content.encode("utf-8"))
            
        # En wordpress-local si existe
        wl = root / "wordpress-local"
        if wl.exists():
            with open(wl / "ARRANCAR-SITIO.bat", "wb") as f:
                f.write(start_bat_content.encode("utf-8"))
            with open(wl / "DETENER-SITIO.bat", "wb") as f:
                f.write(stop_bat_content.encode("utf-8"))
                
        print(f"[OK] Desplegado en {root.name}")

if __name__ == "__main__":
    main()
