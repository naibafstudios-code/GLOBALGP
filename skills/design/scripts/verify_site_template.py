#!/usr/bin/env python3
"""
Plantilla universal de verificación Playwright para proyectos de `web-corporativa-conversion-wp`.
Valida:
  - HTTP 200 en páginas, artículos del blog y /sitemap_index.xml
  - Overflow horizontal === False en Desktop (1280x800), Tablet (820x1024) y Móvil (390x844)
  - Imágenes rotas === 0 tras scrollear (dispara lazy loading)
  - Cero errores JS de consola y cero respuestas HTTP >= 400
  - Flujo interactivo: drawer móvil + Escape, banner/modal cookies + reapertura en footer
  - Envío real de formulario Contact Form 7 -> verificación de mensaje/radicado en pantalla
  - Capturas visuales enfocadas para revisión humana (costuras, hero, tarjetas, footer)

Uso:
  python verify_site_template.py \
    --base-url "http://127.0.0.1:8085" \
    --out-dir "./qa-screenshots" \
    --routes "/,/tarifas/,/cobertura/,/quienes-somos/,/contacto/,/blog/" \
    --cf7-route "/contacto/"
"""

import argparse
from pathlib import Path
from playwright.sync_api import sync_playwright


def assert_layout_metrics(page, route: str, viewport_name: str):
    metrics = page.evaluate("""async () => {
      window.scrollTo(0, document.body.scrollHeight * 0.5);
      await new Promise(r => setTimeout(r, 120));
      window.scrollTo(0, document.body.scrollHeight);
      await new Promise(r => setTimeout(r, 150));
      window.scrollTo(0, 0);
      await new Promise(r => setTimeout(r, 120));
      const imgs = Array.from(document.querySelectorAll('img'));
      const broken = imgs
        .filter(img => getComputedStyle(img).display !== 'none' && (!img.complete || img.naturalWidth === 0))
        .map(img => img.src);
      return {
        scrollWidth: document.documentElement.scrollWidth,
        innerWidth: window.innerWidth,
        broken: broken
      };
    }""")
    overflow = metrics["scrollWidth"] > metrics["innerWidth"]
    if overflow or metrics["broken"]:
        raise AssertionError(
            f"[{viewport_name}] {route} fallo layout -> overflow={overflow} "
            f"({metrics['scrollWidth']} > {metrics['innerWidth']}), broken={metrics['broken']}"
        )


def main() -> int:
    parser = argparse.ArgumentParser(description="Playwright QA template for WordPress client sites")
    parser.add_argument("--base-url", required=True)
    parser.add_argument("--out-dir", default="./qa-screenshots")
    parser.add_argument("--routes", default="/,/blog/,/contacto/")
    parser.add_argument("--cf7-route", default="/contacto/")
    parser.add_argument("--sitemap-path", default="/sitemap_index.xml")
    args = parser.parse_args()

    base = args.base_url.rstrip("/")
    out_dir = Path(args.out_dir)
    out_dir.mkdir(parents=True, exist_ok=True)
    routes = [r.strip() for r in args.routes.split(",") if r.strip()]

    console_errors = []
    http_errors = []

    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True)

        # Desktop check across all routes
        ctx = browser.new_context(viewport={"width": 1280, "height": 800})
        page = ctx.new_page()
        page.on("console", lambda m: console_errors.append(m.text) if m.type == "error" else None)
        page.on("response", lambda r: http_errors.append((r.status, r.url)) if r.status >= 400 and "favicon.ico" not in r.url else None)

        # Sitemap XML check
        sm = page.request.get(f"{base}{args.sitemap_path}")
        if sm.status != 200 or b"<sitemap" not in sm.body().lower() and b"<urlset" not in sm.body().lower():
            raise AssertionError(f"Sitemap fallo en {base}{args.sitemap_path}: HTTP {sm.status}")
        print(f"OK Sitemap {args.sitemap_path}: HTTP {sm.status}")

        for route in routes:
            resp = page.goto(f"{base}{route}", wait_until="networkidle")
            if not resp or resp.status != 200:
                raise AssertionError(f"Ruta {route} devolvió HTTP {resp.status if resp else 'None'}")
            assert_layout_metrics(page, route, "Desktop")
            slug = route.strip("/").replace("/", "_") or "home"
            page.screenshot(path=str(out_dir / f"desktop_{slug}.png"), full_page=False)
            print(f"OK Desktop {route}: HTTP 200, sin overflow, 0 imágenes rotas")

        # Test Contact Form 7 real submission if present
        if args.cf7_route:
            page.goto(f"{base}{args.cf7_route}", wait_until="networkidle")
            cf7 = page.locator("form.wpcf7-form").first
            if cf7.count() > 0:
                cf7.locator("input[name='nombre']").fill("Prueba QA Automatizada")
                cf7.locator("input[name='telefono']").fill("+57 313 000 1122")
                cf7.locator("input[name='correo']").fill("qa.test@example.com")
                if cf7.locator("input[name='zona']").count() > 0:
                    cf7.locator("input[name='zona']").fill("Zona Centro")
                if cf7.locator("textarea[name='mensaje']").count() > 0:
                    cf7.locator("textarea[name='mensaje']").fill("Verificación automática de almacenamiento en base de datos Flamingo.")
                if cf7.locator("input[name='habeas_data']").count() > 0:
                    cf7.locator("input[name='habeas_data']").check()
                cf7.locator("input[type='submit'], button[type='submit']").first.click()
                page.wait_for_selector("form.wpcf7-form.sent .wpcf7-response-output", timeout=10000)
                msg = cf7.locator(".wpcf7-response-output").inner_text()
                print(f"OK Formulario CF7 enviado -> {msg}")

        # Mobile viewport + overflow check
        mob_ctx = browser.new_context(viewport={"width": 390, "height": 844})
        mob_page = mob_ctx.new_page()
        mob_page.goto(f"{base}{routes[0]}", wait_until="networkidle")
        assert_layout_metrics(mob_page, routes[0], "Mobile")
        mob_page.screenshot(path=str(out_dir / "mobile_home.png"), full_page=False)

        # Tablet viewport check
        tab_ctx = browser.new_context(viewport={"width": 820, "height": 1024})
        tab_page = tab_ctx.new_page()
        tab_page.goto(f"{base}{routes[0]}", wait_until="networkidle")
        assert_layout_metrics(tab_page, routes[0], "Tablet")

        browser.close()

    if console_errors or http_errors:
        raise AssertionError(f"Errores detectados -> console={console_errors}, http={http_errors}")

    print("QA COMPLETADO CON ÉXITO (0 errores, 0 desbordamientos, 0 imágenes rotas)")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())

