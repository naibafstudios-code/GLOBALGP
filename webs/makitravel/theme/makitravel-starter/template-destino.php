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
	'Hola María Cristina (MAKITRAVEL), estoy en *Bogotá D.C.* y quiero viajar a *%s* (%s, 2 personas). Vi que quedan solo *%d cupos con 35%% OFF* a cuotas sin intereses ni manejo; me gustaría saber costos, fechas disponibles y presupuesto completo.',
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
        <span class="deal-off-outline">35% DE DESCUENTO últimos días</span>
        <span class="deal-spots-solid">SOLO QUEDAN <?php echo intval( $dest['spots'] ); ?> CUPOS</span>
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

          <!-- COTIZADOR PERSONALIZADO CON MEGA OFERTA COUNTDOWN Y CIUDAD MÁS CERCANA -->
          <section class="destp-quote-card" id="cotizar-destino"
            data-destp-quote
            data-dest-name="<?php echo esc_attr( $dest['name'] ); ?>"
            data-dest-slug="<?php echo esc_attr( $dest['slug'] ); ?>"
            data-dest-badge="<?php echo esc_attr( $dest['badge'] ); ?>"
            data-dest-mode="<?php echo esc_attr( $dest['mode'] ); ?>"
            data-dest-spots="<?php echo intval( $dest['spots'] ); ?>"
          >
            <!-- Barra Naranja Mega Oferta + Contador en Vivo -->
            <div class="deal-countdown-bar">
              <span class="deal-cd-title">Mega oferta <strong>-35% OFF</strong></span>
              <span class="deal-cd-sep" aria-hidden="true">|</span>
              <span class="deal-cd-timer">Tarifa preferencial termina en <strong data-maki-countdown>02:14:59</strong></span>
              <span class="deal-cd-spots">Solo <?php echo intval( $dest['spots'] ); ?> cupos</span>
            </div>

            <div class="destp-quote-top">
              <div>
                <span class="destp-quote-kicker">Cotización Gratuita · Atención Directa de María Cristina</span>
                <h2>Cotiza tu viaje a <?php echo esc_html( $dest['name'] ); ?> desde tu ciudad</h2>
                <p>Indícanos en qué ciudad estás para calcularte tiquetes, traslados, hotel verificado y tu <strong>35% OFF a cuotas sin intereses ni cuotas de manejo</strong>.</p>
              </div>
            </div>

            <div class="destp-form-grid">
              <div class="destp-field">
                <label for="dp-origin">¿En qué ciudad estás? (ciudad más cercana)</label>
                <select id="dp-origin" data-origin-sync>
                  <?php foreach ( $origin_cities as $city ) : ?>
                    <option value="<?php echo esc_attr( $city ); ?>"><?php echo esc_html( $city ); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="destp-field">
                <label for="dp-people">¿Cuántas personas viajan?</label>
                <select id="dp-people">
                  <option value="1 persona">1 persona</option>
                  <option value="2 personas (Pareja)" selected>2 personas (Pareja)</option>
                  <option value="3 a 5 personas (Familia)">3 a 5 personas (Familia)</option>
                  <option value="Grupo (6+ personas)">Grupo (6+ personas)</option>
                </select>
              </div>

              <div class="destp-field">
                <label for="dp-season">¿Cuándo te gustaría viajar?</label>
                <select id="dp-season">
                  <option value="Próximo mes">Próximo mes</option>
                  <option value="En 2 a 3 meses" selected>En 2 a 3 meses (Ideal 35% OFF)</option>
                  <option value="Vacaciones de mitad de año">Vacaciones de mitad de año</option>
                  <option value="Fin de año / Diciembre">Fin de año / Diciembre</option>
                  <option value="Fechas flexibles">Fechas flexibles (busco mejor precio)</option>
                </select>
              </div>

              <?php if ( 'hibrido' === $dest['mode'] ) : ?>
                <div class="destp-field">
                  <label for="dp-mode">¿Cómo prefieres viajar? (Híbrido)</label>
                  <select id="dp-mode">
                    <option value="En Avión (Aéreo)">En Avión (Aéreo)</option>
                    <option value="Por Carretera (Terrestre)">Por Carretera (Terrestre)</option>
                    <option value="Aéreo o Terrestre (comparar ambos)">Comparar Aéreo y Terrestre</option>
                  </select>
                </div>
              <?php endif; ?>
            </div>

            <div class="destp-field" id="dp-origin-custom-wrap" hidden style="margin-top:10px;">
              <label for="dp-origin-custom">Escribe tu ciudad o municipio más cercano</label>
              <input type="text" id="dp-origin-custom" placeholder="Ej: Facatativá, Sogamoso, Palmira, Chía..." />
            </div>

            <div class="destp-wa-preview" id="dp-wa-preview">
              “Estoy en Bogotá D.C. y quiero viajar a <?php echo esc_html( $dest['name'] ); ?> (2 personas) — me gustaría saber costos, fechas disponibles y presupuesto completo con el 35% OFF.”
            </div>

            <div class="destp-quote-actions">
              <a
                id="dp-wa-cta"
                href="https://wa.me/573114941373?text=<?php echo rawurlencode( $wa_base_msg ); ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-wa btn-lg destp-wa-big"
              >
                Asegurar mi Cupo 35% OFF por WhatsApp
              </a>
              <span class="destp-wa-sub">✓ Consulta 100% Gratuita · ✓ Sin tarjeta de crédito obligatoria · ✓ Respuesta directa de María Cristina</span>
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
