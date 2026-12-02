#!/usr/bin/env python3
"""
Genera la maqueta visual HTML interactiva (Fase 1) para los 3 proyectos activos:
- SC Beauty Sandra Culma
- Pipe Comunicaciones
- GraphicPaint Studio
"""

import urllib.parse
from pathlib import Path

SKILL_ROOT = Path(r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\skills\web-corporativa-conversion-wp")
TPL_PATH = SKILL_ROOT / "assets" / "starter-templates" / "maqueta-preview.html"

SITES = [
    {
        "name": "SC Beauty Sandra Culma",
        "dir": Path(r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\webs\sc-beauty-sandra-culma"),
        "primary": "#be185d",
        "dark_primary": "#9d174d",
        "secondary": "#fbcfe8",
        "accent": "#db2777",
        "badge": "Especialistas en Micropigmentación Avanzada & Visagismo",
        "title1": "Realza tu Belleza Natural con",
        "title_accent": "SC Beauty Studio",
        "title2": "sin Esfuerzo Diario",
        "subtitle": "Micropigmentación pelo a pelo, labios efecto rubor y delineado de alta precisión en Ibagué. Despierta perfecta cada mañana con resultados hiperrealistas.",
        "phone": "+57 320 895 2414",
        "email": "citas@sc-sandraculma.demo",
        "address": "Cra. 5 #38-25, Edificio Plazas del Bosque, Ibagué, Tolima",
        "reviews": "140",
        "services": [
            ("Micropigmentación de Cejas Pelo a Pelo", "Diseño simétrico adaptado a la morfología de tu rostro con pigmentos biocompatibles y anestesia tópica sin molestia."),
            ("Microshading & Efecto Polvo", "Degradado suave y natural que aporta volumen y definición a cejas con poca densidad o procedimientos previos."),
            ("Micropigmentación Labial Aquarella Lips", "Coloración sutil y definición del arco de cupido para labios carnosos con tono saludable permanente.")
        ]
    },
    {
        "name": "Pipe Comunicaciones",
        "dir": Path(r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\webs\pipecomunicaciones"),
        "primary": "#2563eb",
        "dark_primary": "#1d4ed8",
        "secondary": "#dbeafe",
        "accent": "#0284c7",
        "badge": "Internet por Fibra Óptica Dedicada & Conectividad Empresarial",
        "title1": "Conexión Ultrarrápida y Estable con",
        "title_accent": "Pipe Comunicaciones",
        "title2": "para Hogar y Empresa",
        "subtitle": "Planes simétricos de alta velocidad con soporte técnico prioritario 24/7 en Rovira y Tolima. Navega, trabaja y juega sin cortes ni caídas.",
        "phone": "+57 312 456 7890",
        "email": "contactenos@pipecomunicaciones.com",
        "address": "Calle 4 #5-20, Rovira, Tolima, Colombia",
        "reviews": "210",
        "services": [
            ("Fibra Óptica Hogar Simétrica", "Velocidad constante de subida y bajada sin caídas para streaming 4K, teletrabajo y clases virtuales simultáneas."),
            ("Internet Dedicado para Empresas", "Ancho de banda garantizado 1:1, IP pública fija y tiempo de respuesta técnico menor a 15 minutos."),
            ("Televisión Digital en Alta Definición", "Parrilla completa de canales en HD con sonido digital sin decodificadores molestos ni contratos amarrados.")
        ]
    },
    {
        "name": "GraphicPaint Studio",
        "dir": Path(r"c:\Users\NAIBAF\Desktop\SITIOS WEBS\webs\GraphicPaint Studio"),
        "primary": "#0f766e",
        "dark_primary": "#115e59",
        "secondary": "#ccfbf1",
        "accent": "#0d9488",
        "badge": "Estudio Creativo de Branding, Rotulación & Publicidad Gran Formato",
        "title1": "Impacto Visual Inolvidable con",
        "title_accent": "GraphicPaint Studio",
        "title2": "para tu Marca",
        "subtitle": "Diseño de identidad corporativa, pintura arquitectónica, rotulación vehicular y avisos luminosos de alto impacto para destacar tu negocio.",
        "phone": "+57 315 789 1234",
        "email": "contacto@graphicpaint.studio",
        "address": "Zona Industrial El Papayo, Ibagué, Tolima, Colombia",
        "reviews": "95",
        "services": [
            ("Rotulación Vehicular & Flotas", "Diseño y aplicación de vinilos automotrices de alta durabilidad para convertir tus vehículos en vallas publicitarias móviles."),
            ("Avisos Luminosos & Cajas de Luz", "Letreros 3D en acrílico, acero inoxidable e iluminación LED de bajo consumo con acabado corporativo de lujo."),
            ("Impresión Gran Formato & Señalética", "Pendones, vinilos microperforados, banners y señalización de seguridad industrial con tintas UV resistentes a la intemperie.")
        ]
    }
]

def main():
    template = TPL_PATH.read_text(encoding="utf-8")
    for s in SITES:
        html = template
        html = html.replace("{{BRAND_NAME}}", s["name"])
        html = html.replace("{{BRAND_LOGO_TEXT}}", s["name"])
        html = html.replace("{{COLOR_PRIMARY}}", s["primary"])
        html = html.replace("{{COLOR_PRIMARY_DARK}}", s["dark_primary"])
        html = html.replace("{{COLOR_SECONDARY}}", s["secondary"])
        html = html.replace("{{COLOR_ACCENT}}", s["accent"])
        html = html.replace("{{HERO_BADGE_TEXT}}", s["badge"])
        html = html.replace("{{HERO_TITLE_PART1}}", s["title1"])
        html = html.replace("{{HERO_TITLE_ACCENT}}", s["title_accent"])
        html = html.replace("{{HERO_TITLE_PART2}}", s["title2"])
        html = html.replace("{{HERO_SUBTITLE}}", s["subtitle"])
        html = html.replace("{{HERO_CTA_PRIMARY}}", "Solicitar Asesoría Inmediata")
        html = html.replace("{{HERO_CTA_SECONDARY}}", "Ver Servicios y Precios")
        html = html.replace("{{HEADER_CTA_TEXT}}", "Agendar Cita / Contacto")
        html = html.replace("{{REVIEWS_COUNT}}", s["reviews"])
        html = html.replace("{{CARD_BADGE_TITLE}}", f"{s['name']} Oficial")
        html = html.replace("{{CARD_BADGE_SUB}}", "Garantía de Satisfacción 100%")
        html = html.replace("{{PHONE}}", s["phone"])
        html = html.replace("{{PHONE_CLEAN}}", s["phone"].replace(" ", "").replace("-", ""))
        html = html.replace("{{EMAIL}}", s["email"])
        html = html.replace("{{ADDRESS}}", s["address"])
        html = html.replace("{{ADDRESS_ENCODED}}", urllib.parse.quote_plus(s["address"]))

        cards_html = ""
        for title, desc in s["services"]:
            cards_html += f"""
        <div class="service-card">
          <div class="service-icon">✦</div>
          <h3>{title}</h3>
          <p>{desc}</p>
          <a href="#contacto" class="service-link">Saber más &rarr;</a>
        </div>"""
        html = html.replace("{{SERVICES_CARDS_HTML}}", cards_html)

        out_path = s["dir"] / "maqueta-preview.html"
        out_path.write_text(html, encoding="utf-8")
        print(f"[OK] Maqueta generada: {out_path}")

if __name__ == "__main__":
    main()
