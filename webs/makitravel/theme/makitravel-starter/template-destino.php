<?php
/**
 * MAKITRAVEL — Página Individual de Destino (/destino/<slug>/)
 *
 * Diseño editorial de alta conversión con textos grandes, slider HD real,
 * cotizador con ciudad más cercana y barra lateral (sidebar) siempre activa
 * con Flyers del Dashboard, info de la agencia, María Cristina y reseñas.
 *
 * @package MAKITRAVEL_Starter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dest = get_query_var( 'maki_destino_obj' );
if ( empty( $dest ) || ! is_array( $dest ) ) {
	wp_safe_redirect( home_url( '/#destinos' ) );
	exit;
}

$img_uri        = MAKI_THEME_URI . '/assets/img';
$origin_cities  = maki_get_origin_cities();
$sp             = function_exists( 'maki_get_dest_social_proof' ) ? maki_get_dest_social_proof( $dest['slug'] ) : [ 'ribbon' => 'Oferta de temporada', 'rank' => 'DESTINO RECOMENDADO', 'sold' => '180+ viajeros', 'rating' => '4.9' ];
$section_flyers = function_exists( 'maki_get_section_flyers' ) ? maki_get_section_flyers() : [];
$all_dests      = maki_get_destinations_catalog();
$related_dests  = [];
foreach ( $all_dests as $cand ) {
	if ( $cand['slug'] !== $dest['slug'] ) {
		$related_dests[] = $cand;
	}
}
$related_dests = array_slice( $related_dests, 0, 3 );

$wa_base_msg = sprintf(
	'Hola María Cristina (MAKITRAVEL), estoy en *Bogotá D.C.* y quiero viajar a *%s* (%s, 2 personas). Vi que quedan las *últimas %d reservas con 35%% OFF* a cuotas sin intereses ni manejo; me gustaría saber costos, fechas disponibles y presupuesto completo.',
	$dest['name'],
	$dest['badge'],
	intval( $dest['spots'] )
);

get_header();
?>
<main id="contenido-principal" class="destp-main">
  <!-- HERO COMPACTO DE DESTINO CON MIGAS DE PAN Y GATILLOS DE ALTA CONVERSIÓN -->
  <section class="destp-hero">
    <div class="container">
      <nav class="destp-crumbs" aria-label="Ruta de navegación">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a>
        <span aria-hidden="true">›</span>
        <a href="<?php echo esc_url( home_url( '/#destinos' ) ); ?>">Destinos</a>
        <span aria-hidden="true">›</span>
        <span aria-current="page"><?php echo esc_html( $dest['name'] ); ?></span>
      </nav>

      <!-- Barra Dual estilo Temu: Rojo Oferta + Verde Garantía -->
      <div class="deal-dual-bar">
        <span class="deal-dual-red"><?php echo esc_html( $sp['ribbon'] ); ?></span>
        <span class="deal-dual-green">✓ Cuotas 0% interés ni manejo &nbsp;|&nbsp; ✓ Asistencia médica incluida &nbsp;|&nbsp; ✓ Sin tarjeta obligatoria</span>
      </div>

      <span class="destp-kicker"><?php echo esc_html( $dest['region'] . ' · ' . $dest['badge'] ); ?></span>
      <h1 class="destp-h1"><?php echo esc_html( $dest['headline'] ); ?></h1>
      <p class="destp-lead"><?php echo esc_html( $dest['story'] ); ?></p>

      <!-- Fila de Ranking + Estrellas + Urgencia Naranja -->
      <div class="deal-hero-proof">
        <span class="deal-rank-ribbon">🏆 <?php echo esc_html( $sp['rank'] ); ?></span>
        <span class="deal-hero-stars">★★★★★ <strong><?php echo esc_html( $sp['rating'] ); ?></strong> (<?php echo esc_html( $sp['sold'] ); ?>)</span>
        <span class="deal-off-outline">35% OFF parejas, familias o grupos</span>
        <span class="deal-spots-solid">ÚLTIMAS <?php echo intval( $dest['spots'] ); ?> RESERVAS</span>
      </div>

      <div class="destp-facts">
        <div class="destp-fact">
          <small>Duración sugerida</small>
          <strong><?php echo esc_html( $dest['duration'] ); ?></strong>
        </div>
        <div class="destp-fact">
          <small>Clima promedio</small>
          <strong><?php echo esc_html( $dest['climate'] ); ?></strong>
        </div>
        <div class="destp-fact">
          <small>Documentos</small>
          <strong><?php echo esc_html( $dest['docs'] ); ?></strong>
        </div>
        <div class="destp-fact">
          <small>Ideal para</small>
          <strong><?php echo esc_html( $dest['best_for'] ); ?></strong>
        </div>
      </div>
    </div>
  </section>

  <!-- CONTENIDO PRINCIPAL + SIDEBAR SIEMPRE ACTIVA -->
  <section class="destp-body-wrap">
    <div class="container">
      <div class="destp-grid">
        <!-- COLUMNA PRINCIPAL -->
        <article class="destp-article">
          <!-- SLIDER GRANDE DE FOTOGRAFÍAS REALES EN HD -->
          <div class="destp-slider-box" data-destp-slider>
            <div class="destp-stage">
              <?php foreach ( $dest['slides'] as $idx => $sl ) :
                $cap = $dest['slide_captions'][ $idx ] ?? ( $dest['name'] . ' — fotografía real ' . ( $idx + 1 ) );
              ?>
                <figure class="destp-slide<?php echo 0 === $idx ? ' is-active' : ''; ?>">
                  <img
                    src="<?php echo esc_url( $img_uri . '/dest/' . $sl . '.webp?v=real2' ); ?>"
                    srcset="<?php echo esc_url( $img_uri . '/dest/' . $sl . '-480w.webp?v=real2' ); ?> 480w, <?php echo esc_url( $img_uri . '/dest/' . $sl . '.webp?v=real2' ); ?> 960w"
                    sizes="(max-width: 900px) 100vw, 840px"
                    alt="<?php echo esc_attr( $cap ); ?>"
                    width="960"
                    height="540"
                    <?php echo 0 === $idx ? 'fetchpriority="high" decoding="sync"' : 'loading="lazy" decoding="async"'; ?>
                  />
                  <figcaption><?php echo esc_html( $cap ); ?></figcaption>
                </figure>
              <?php endforeach; ?>

              <span class="destp-photo-badge">Fotografía 100% Real · <?php echo esc_html( $dest['badge'] ); ?></span>
              <button type="button" class="destp-arrow destp-prev" data-dp-prev aria-label="Foto anterior">&lsaquo;</button>
              <button type="button" class="destp-arrow destp-next" data-dp-next aria-label="Siguiente foto">&rsaquo;</button>
            </div>

            <div class="destp-thumbs" role="tablist" aria-label="Miniaturas de fotos reales de <?php echo esc_attr( $dest['name'] ); ?>">
              <?php foreach ( $dest['slides'] as $idx => $sl ) : ?>
                <button type="button" class="destp-thumb<?php echo 0 === $idx ? ' is-active' : ''; ?>" data-dp-thumb="<?php echo intval( $idx ); ?>" aria-label="Ver fotografía <?php echo intval( $idx + 1 ); ?>">
                  <img src="<?php echo esc_url( $img_uri . '/dest/' . $sl . '-480w.webp?v=real2' ); ?>" alt="" width="240" height="135" loading="lazy" />
                </button>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- CONSOLA PROFESIONAL DE COTIZACIÓN (SIMÉTRICA CON FROSTED BLUR) -->
          <section class="destp-quote-card destp-console" id="cotizar-destino"
            data-destp-quote
            data-dest-name="<?php echo esc_attr( $dest['name'] ); ?>"
            data-dest-slug="<?php echo esc_attr( $dest['slug'] ); ?>"
            data-dest-badge="<?php echo esc_attr( $dest['badge'] ); ?>"
            data-dest-mode="<?php echo esc_attr( $dest['mode'] ); ?>"
            data-dest-spots="<?php echo intval( $dest['spots'] ); ?>"
          >
            <!-- Barra Superior: Mega Oferta + Contador en Vivo -->
            <div class="deal-countdown-bar">
              <span class="deal-cd-title">Mega oferta <strong>-35% OFF</strong></span>
              <span class="deal-cd-sep" aria-hidden="true">|</span>
              <span class="deal-cd-timer">Tarifa preferencial termina en <strong data-maki-countdown>02:14:59</strong></span>
              <span class="deal-cd-spots">Últimas <?php echo intval( $dest['spots'] ); ?> reservas (familias y grupos)</span>
            </div>

            <!-- Cabecera Limpia + Selector Modalidad (Híbrido) -->
            <div class="destp-console-head">
              <div>
                <span class="destp-quote-kicker">Cotización Gratuita · Atención Directa de María Cristina</span>
                <h2>Cotiza tu viaje a <?php echo esc_html( $dest['name'] ); ?></h2>
              </div>
              <?php if ( 'hibrido' === $dest['mode'] ) : ?>
                <div class="destp-mode-switch">
                  <label for="dp-mode" class="screen-reader-text">Modalidad de viaje</label>
                  <select id="dp-mode" aria-label="Elegir modalidad Aéreo o Terrestre">
                    <option value="En Avión (Aéreo)">✈ En Avión (Aéreo)</option>
                    <option value="Por Carretera (Terrestre)">🚌 Por Carretera (Terrestre)</option>
                    <option value="Aéreo o Terrestre (comparar ambos)">✈ + 🚌 Comparar ambos</option>
                  </select>
                </div>
              <?php endif; ?>
            </div>

            <!-- Panel Simétrico de 3 Bloques Iguales (Origen -> Destino | Temporada | Viajeros) -->
            <div class="destp-console-grid">
              <!-- Bloque 1: Origen -> Destino emparejado -->
              <div class="destp-cell destp-cell--route">
                <div class="destp-route-half">
                  <label for="dp-origin">Origen (tu ciudad)</label>
                  <div class="destp-input-wrap">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 0 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
                    <select id="dp-origin" data-origin-sync>
                      <?php foreach ( $origin_cities as $city ) : ?>
                        <option value="<?php echo esc_attr( $city ); ?>"><?php echo esc_html( $city ); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
                <span class="destp-route-icon" aria-hidden="true">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M21 16v-2l-8-5V3.5A1.5 1.5 0 0 0 11.5 2 1.5 1.5 0 0 0 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                </span>
                <div class="destp-route-half destp-route-dest">
                  <span class="destp-cell-lbl">Destino</span>
                  <strong class="destp-dest-locked"><?php echo esc_html( $dest['name'] ); ?></strong>
                </div>
              </div>

              <!-- Bloque 2: Temporada -->
              <div class="destp-cell">
                <label for="dp-season">Temporada de viaje</label>
                <div class="destp-input-wrap">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                  <select id="dp-season">
                    <option value="Próximo mes">Próximo mes</option>
                    <option value="En 2 a 3 meses" selected>En 2 a 3 meses (-35%)</option>
                    <option value="Vacaciones de mitad de año">Mitad de año</option>
                    <option value="Fin de año / Diciembre">Fin de año / Dic</option>
                    <option value="Fechas flexibles">Fechas flexibles</option>
                  </select>
                </div>
              </div>

              <!-- Bloque 3: Viajeros -->
              <div class="destp-cell">
                <label for="dp-people">Viajeros</label>
                <div class="destp-input-wrap">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                  <select id="dp-people">
                    <option value="1 persona">1 persona</option>
                    <option value="2 personas (Pareja)" selected>2 personas (Pareja)</option>
                    <option value="3 a 5 personas (Familia)">3 a 5 (Familia)</option>
                    <option value="Grupo (6+ personas)">Grupo (6+)</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="destp-field destp-custom-city" id="dp-origin-custom-wrap" hidden>
              <label for="dp-origin-custom">Escribe tu ciudad o municipio más cercano</label>
              <input type="text" id="dp-origin-custom" placeholder="Ej: Facatativá, Sogamoso, Palmira, Chía..." />
            </div>

            <!-- Barra Inferior de Garantías + CTA Principal -->
            <div class="destp-console-footer">
              <div class="destp-wa-preview" id="dp-wa-preview">
                “Estoy en Bogotá D.C. y quiero viajar a <?php echo esc_html( $dest['name'] ); ?> (2 personas) — me gustaría saber costos, disponibilidad con 35% OFF y presupuesto.”
              </div>
              <a
                id="dp-wa-cta"
                href="https://wa.me/573114941373?text=<?php echo rawurlencode( $wa_base_msg ); ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-wa btn-lg destp-wa-big"
              >
                Asegurar mi Reserva 35% OFF por WhatsApp
              </a>
              <div class="destp-micro-perks">
                <span>✓ Tiquetes y hotel verificado</span>
                <span>✓ Maleta 10 kg</span>
                <span>✓ Asistencia médica</span>
                <span>✓ Cuotas 0% sin tarjeta</span>
              </div>
            </div>
          </section>

          <!-- QUÉ VAS A VIVIR + QUÉ INCLUYE -->
          <section class="destp-two-cards">
            <div class="destp-info-card">
              <h2>Lo que vas a vivir en <?php echo esc_html( $dest['name'] ); ?></h2>
              <ul>
                <?php foreach ( $dest['highlights'] as $h ) : ?>
                  <li><?php echo esc_html( $h ); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
            <div class="destp-info-card destp-info-card--accent">
              <h2>Qué incluye tu plan con MAKITRAVEL</h2>
              <ul>
                <?php foreach ( $dest['includes'] as $inc ) : ?>
                  <li><?php echo esc_html( $inc ); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </section>

          <!-- EXPERIENCIA SUGERIDA PASO A PASO -->
          <section class="destp-itinerary">
            <h2>Así se vive tu experiencia en <?php echo esc_html( $dest['name'] ); ?></h2>
            <p class="destp-sub">Cada itinerario se adapta a tu ritmo, presupuesto y fechas exactas. Así organizamos tu viaje para que aproveches cada día:</p>
            <div class="destp-steps">
              <?php foreach ( $dest['itinerary'] as $sidx => $step ) : ?>
                <div class="destp-step">
                  <span class="destp-step-num"><?php echo intval( $sidx + 1 ); ?></span>
                  <div>
                    <h3><?php echo esc_html( $step['title'] ); ?></h3>
                    <p><?php echo esc_html( $step['text'] ); ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </section>

          <!-- POR QUÉ RESERVAR CON MAKITRAVEL -->
          <section class="destp-why-box">
            <h2>¿Por qué viajar a <?php echo esc_html( $dest['name'] ); ?> con MAKITRAVEL?</h2>
            <p><?php echo esc_html( $dest['why_maki'] ); ?></p>
            <div class="destp-benefits-row">
              <span>✓ 35% OFF por reserva anticipada</span>
              <span>✓ Cuotas 0% interés ni manejo</span>
              <span>✓ Sin tarjeta obligatoria</span>
              <span>✓ Respaldo humano 24/7</span>
            </div>
            <a href="#cotizar-destino" class="btn btn-dark btn-lg">Cotizar desde mi ciudad ahora ↑</a>
          </section>

          <!-- OTROS DESTINOS QUE TE PUEDEN ENCANTAR -->
          <section class="destp-related">
            <h2>Explora otros destinos con fotos reales</h2>
            <div class="destp-related-grid">
              <?php foreach ( $related_dests as $rel ) : ?>
                <a href="<?php echo esc_url( home_url( '/destino/' . $rel['slug'] . '/' ) ); ?>" class="destp-rel-card">
                  <img
                    src="<?php echo esc_url( $img_uri . '/dest/' . $rel['slides'][0] . '-480w.webp?v=real2' ); ?>"
                    alt="<?php echo esc_attr( $rel['name'] ); ?>"
                    width="480"
                    height="270"
                    loading="lazy"
                  />
                  <div class="destp-rel-body">
                    <span><?php echo esc_html( $rel['badge'] ); ?></span>
                    <strong><?php echo esc_html( $rel['name'] ); ?></strong>
                    <small>Ver plan y cupos →</small>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          </section>
        </article>

        <!-- BARRA LATERAL (SIDEBAR) SIEMPRE ACTIVA -->
        <aside class="destp-sidebar" aria-label="Información de MAKITRAVEL, promociones y reseñas">
          <div class="destp-sidebar-sticky">

            <!-- 1. FLYERS / ANUNCIOS DEL DASHBOARD (WP-ADMIN) -->
            <div class="destp-side-card destp-side-flyers">
              <div class="destp-side-head">
                <span class="destp-side-kicker">Promociones Activas</span>
                <h3>Anuncios y Flyers de Temporada</h3>
              </div>
              <?php if ( ! empty( $section_flyers ) ) : ?>
                <div class="destp-flyer-list">
                  <?php foreach ( $section_flyers as $flyer ) : ?>
                    <a
                      href="https://wa.me/573114941373?text=<?php echo rawurlencode( $flyer['wa_text'] ); ?>"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="destp-flyer-item"
                      data-track-flyer="<?php echo esc_attr( $flyer['id'] ); ?>"
                    >
                      <img src="<?php echo esc_url( $flyer['image'] ); ?>" alt="<?php echo esc_attr( $flyer['title'] ); ?>" width="480" height="360" loading="lazy" />
                      <div class="destp-flyer-cap">
                        <strong><?php echo esc_html( $flyer['title'] ); ?></strong>
                        <span class="btn btn-wa btn-sm"><?php echo esc_html( $flyer['cta'] ?: 'Aprovechar oferta' ); ?></span>
                      </div>
                    </a>
                  <?php endforeach; ?>
                </div>
              <?php else : ?>
                <a
                  href="https://wa.me/573114941373?text=<?php echo rawurlencode( 'Hola María Cristina (MAKITRAVEL), quiero aprovechar la promoción del 35% OFF y cuotas sin intereses.' ); ?>"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="destp-flyer-item"
                >
                  <img src="<?php echo esc_url( $img_uri . '/flyer-promo-35.webp' ); ?>" alt="Promoción 35% OFF MAKITRAVEL" width="480" height="360" loading="lazy" />
                  <div class="destp-flyer-cap">
                    <strong>Reserva con 35% OFF · Cuotas 0%</strong>
                    <span class="btn btn-wa btn-sm">Cotizar oferta</span>
                  </div>
                </a>
              <?php endif; ?>
            </div>

            <!-- 2. SOBRE LA DUEÑA Y LA EMPRESA (MARÍA CRISTINA · MAKITRAVEL) -->
            <div class="destp-side-card destp-side-owner">
              <div class="destp-owner-top">
                <div class="destp-owner-avatar" aria-hidden="true">MC</div>
                <div>
                  <span class="destp-side-kicker">Tu Asesora Directa</span>
                  <h3>María Cristina</h3>
                  <small>Fundadora &amp; Directora · MAKITRAVEL</small>
                </div>
              </div>
              <p>
                En <strong>MAKITRAVEL</strong> no hablas con bots ni call centers. <strong>María Cristina</strong> te atiende personalmente desde Madrid, Cundinamarca para viajeros en <strong>toda Colombia</strong>, cuidando tu presupuesto, tus hoteles y tu tranquilidad antes, durante y después del viaje.
              </p>
              <ul class="destp-owner-badges">
                <li>✓ Agencia de viajes formal con atención 100% humana</li>
                <li>✓ Cuotas sin intereses ni cuotas de manejo</li>
                <li>✓ Sin tarjeta de crédito obligatoria</li>
                <li>✓ Acompañamiento 24/7 por WhatsApp: <strong>311 494 1373</strong></li>
              </ul>
              <a
                href="https://wa.me/573114941373?text=<?php echo rawurlencode( 'Hola María Cristina, estoy viendo el destino ' . $dest['name'] . ' en la web de MAKITRAVEL y quiero una Consulta Gratuita.' ); ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-wa"
                style="width:100%;justify-content:center;"
              >
                Hablar con María Cristina
              </a>
            </div>

            <!-- 3. RESEÑAS VERIFICADAS DE VIAJEROS -->
            <div class="destp-side-card destp-side-reviews">
              <div class="destp-side-head">
                <span class="destp-side-kicker">Calificación 5.0 ★</span>
                <h3>Lo que dicen nuestros viajeros</h3>
              </div>

              <div class="destp-review">
                <div class="destp-stars" aria-label="5 de 5 estrellas">★★★★★</div>
                <p>“Viajamos en familia sin preocuparnos por nada. María Cristina nos consiguió el 35% OFF y pagamos en cuotas sin un solo peso de interés.”</p>
                <cite>— Carolina M. · Bogotá D.C.</cite>
              </div>

              <div class="destp-review">
                <div class="destp-stars" aria-label="5 de 5 estrellas">★★★★★</div>
                <p>“Excelente atención, súper honesta y pendiente de nuestros vuelos a toda hora. 100% recomendada para viajar seguros.”</p>
                <cite>— Andrés y Paola · Medellín</cite>
              </div>

              <div class="destp-review">
                <div class="destp-stars" aria-label="5 de 5 estrellas">★★★★★</div>
                <p>“Todo exactamente como nos lo prometió: hotel frente al mar, traslados puntuales y precios claros desde el primer día.”</p>
                <cite>— Martha L. · Cali</cite>
              </div>
            </div>

          </div>
        </aside>
      </div>
    </div>
  </section>
</main>

<!-- JSON-LD SEO/GEO para Página Individual de Destino -->
<script type="application/ld+json"><?php
echo wp_json_encode( [
	'@context' => 'https://schema.org',
	'@graph'   => [
		[
			'@type'       => 'TouristDestination',
			'name'        => $dest['name'],
			'description' => $dest['story'],
			'image'       => $img_uri . '/dest/' . $dest['slides'][0] . '.webp',
			'url'         => home_url( '/destino/' . $dest['slug'] . '/' ),
		],
		[
			'@type'           => 'BreadcrumbList',
			'itemListElement' => [
				[ '@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => home_url( '/' ) ],
				[ '@type' => 'ListItem', 'position' => 2, 'name' => 'Destinos', 'item' => home_url( '/#destinos' ) ],
				[ '@type' => 'ListItem', 'position' => 3, 'name' => $dest['name'], 'item' => home_url( '/destino/' . $dest['slug'] . '/' ) ],
			],
		],
	],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
?></script>
<?php get_footer(); ?>
