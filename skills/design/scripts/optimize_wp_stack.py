#!/usr/bin/env python3
"""
Automatiza la instalación y configuración de plugins de formularios con BD,
SEO técnico/local/nicho, caché/minificación sin conflictos, WebP y seguridad
en cualquier proyecto WordPress de la skill `web-corporativa-conversion-wp`.

Uso:
  python optimize_wp_stack.py \
    --wp-path "C:/ruta/wordpress/site" \
    --config "C:/ruta/seo-optimization-config.json" \
    --install-plugins
"""

import argparse
import json
import os
import shutil
import subprocess
import sys
from pathlib import Path

REQUIRED_PLUGINS = [
    "contact-form-7",
    "flamingo",
    "seo-by-rank-math",
    "wp-optimize",
    "autoptimize",
    "webp-converter-for-media",
    "limit-login-attempts-reloaded",
]

REMOVE_BLOAT = ["akismet", "hello"]


def resolve_wp_cmd(php_bin: str | None, php_ini: str | None, wp_cli: str | None, wp_path: str) -> list[str]:
    if wp_cli and Path(wp_cli).exists():
        php = php_bin or shutil.which("php") or "php"
        cmd = [php]
        if php_ini and Path(php_ini).exists():
            cmd.extend(["-c", php_ini])
        cmd.extend([wp_cli, f"--path={wp_path}"])
        return cmd

    global_wp = shutil.which("wp")
    if global_wp:
        return [global_wp, f"--path={wp_path}"]

    raise FileNotFoundError("No se encontró `wp` global ni --wp-cli válido.")


def run_wp(base_cmd: list[str], wp_args: list[str]) -> str:
    proc = subprocess.run(
        base_cmd + wp_args,
        capture_output=True,
        text=True,
        encoding="utf-8",
        errors="replace",
    )
    if proc.returncode != 0:
        raise RuntimeError(
            f"WP-CLI error ({' '.join(wp_args)}):\nSTDOUT:\n{proc.stdout}\nSTDERR:\n{proc.stderr}"
        )
    return proc.stdout.strip()


def main() -> int:
    parser = argparse.ArgumentParser(description="Automatización SEO + Rendimiento + CF7/Flamingo + Seguridad WP")
    parser.add_argument("--wp-path", required=True, help="Ruta raíz de WordPress (donde está wp-config.php)")
    parser.add_argument("--config", required=True, help="Archivo JSON de configuración del cliente")
    parser.add_argument("--php-bin", default=None, help="Ruta a php.exe (opcional si php está en PATH)")
    parser.add_argument("--php-ini", default=None, help="Ruta a php.ini (opcional)")
    parser.add_argument("--wp-cli", default=None, help="Ruta a wp-cli.phar (opcional si wp está en PATH)")
    parser.add_argument("--install-plugins", action="store_true", help="Instalar y activar los 7 plugins base y limpiar bloat")
    args = parser.parse_args()

    wp_path = str(Path(args.wp_path).resolve())
    config_path = str(Path(args.config).resolve())
    runner_path = str((Path(__file__).resolve().parent / "wp_optimize_runner.php").resolve())

    if not Path(config_path).exists():
        print(f"ERROR: No existe config: {config_path}", file=sys.stderr)
        return 1

    base_cmd = resolve_wp_cmd(args.php_bin, args.php_ini, args.wp_cli, wp_path)

    if args.install_plugins:
        print("-> Instalando y activando stack oficial de plugins...")
        out = run_wp(base_cmd, ["plugin", "install", *REQUIRED_PLUGINS, "--activate"])
        print(out)
        installed_raw = run_wp(base_cmd, ["plugin", "list", "--field=name"])
        installed = set(installed_raw.splitlines())
        to_delete = [p for p in REMOVE_BLOAT if p in installed]
        if to_delete:
            print(f"-> Eliminando plugins innecesarios: {', '.join(to_delete)}")
            print(run_wp(base_cmd, ["plugin", "delete", *to_delete]))

    print("-> Aplicando configuración SEO, CF7+Flamingo, Autoptimize, WP-Optimize, WebP y Seguridad...")
    out = run_wp(base_cmd, ["eval-file", runner_path, config_path])
    print(out)

    print("-> Regenerando reglas rewrite (Sitemaps XML Rank Math + REST API)...")
    print(run_wp(base_cmd, ["rewrite", "flush"]))
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
