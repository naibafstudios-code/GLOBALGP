@echo off
chcp 65001 >nul
title Arrancar Servidor Local — NAIBAF STUDIOS

echo ======================================================================
echo    NAIBAF STUDIOS — INICIADOR DE SERVIDOR LOCAL WORDPRESS
echo ======================================================================
echo.

set "SCRIPT_DIR=%~dp0"
set "PS1_FILE="

if exist "%SCRIPT_DIR%wordpress-local\iniciar-wordpress.ps1" (
    set "PS1_FILE=%SCRIPT_DIR%wordpress-local\iniciar-wordpress.ps1"
) else if exist "%SCRIPT_DIR%iniciar-wordpress.ps1" (
    set "PS1_FILE=%SCRIPT_DIR%iniciar-wordpress.ps1"
)

if "%PS1_FILE%"=="" (
    echo [ERROR] No se encontro iniciar-wordpress.ps1 en el proyecto.
    pause
    exit /b 1
)

echo [*] Levantando servicios en segundo plano (MariaDB + PHP Server)...
powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%PS1_FILE%"
if %ERRORLEVEL% NEQ 0 (
    echo.
    echo [ERROR] Ocurrio un error al ejecutar el script de inicio.
    pause
    exit /b %ERRORLEVEL%
)

echo [*] Abriendo el sitio en tu navegador...
powershell.exe -NoProfile -ExecutionPolicy Bypass -Command "$f = '%PS1_FILE%'; $c = Get-Content $f -Raw; if ($c -match '(http://[^\s`"\']+/?)') { Start-Process $matches[1] }"
echo.
echo ======================================================================
echo   [OK] Servidor activo en segundo plano
echo   Puedes cerrar esta ventana. Los servicios continuaran en ejecucion.
echo   Para detener el servidor ejecuta: DETENER-SITIO.bat
echo ======================================================================
ping -n 4 127.0.0.1 >nul
