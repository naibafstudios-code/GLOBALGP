@echo off
chcp 65001 >nul
title Detener Servidor Local — NAIBAF STUDIOS

echo ======================================================================
echo    NAIBAF STUDIOS — DETENER SERVIDOR LOCAL WORDPRESS
echo ======================================================================
echo.

set "SCRIPT_DIR=%~dp0"
set "PS1_FILE="

if exist "%SCRIPT_DIR%wordpress-local\detener-wordpress.ps1" (
    set "PS1_FILE=%SCRIPT_DIR%wordpress-local\detener-wordpress.ps1"
) else if exist "%SCRIPT_DIR%detener-wordpress.ps1" (
    set "PS1_FILE=%SCRIPT_DIR%detener-wordpress.ps1"
)

if "%PS1_FILE%"=="" (
    echo [ERROR] No se encontro detener-wordpress.ps1 en el proyecto.
    pause
    exit /b 1
)

echo [*] Deteniendo servidor local...
powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%PS1_FILE%"
echo.
echo ======================================================================
echo   [OK] Servidor detenido con exito.
echo ======================================================================
ping -n 3 127.0.0.1 >nul
