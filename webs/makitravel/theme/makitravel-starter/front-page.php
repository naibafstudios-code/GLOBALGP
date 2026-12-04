<?php
/**
 * MAKITRAVEL — Front Page Template (1:1 Approved Visual Design + WordPress Dynamic Features)
 *
 * @package MAKITRAVEL_Starter
 */
get_header();
$img_uri        = MAKI_THEME_URI . '/assets/img';
$section_flyers = function_exists( 'maki_get_section_flyers' ) ? maki_get_section_flyers() : [];
?>
<main id="main-content">


    <!-- HERO LUMINOSO FULL-BLEED + COTIZADOR CON AGENDA DE FECHA Y AÑO -->
    <section class="hero-outer" id="inicio">
      <div class="container">
        <div class="hero-card">
          <div class="hero-bg">
            <img src="<?php echo esc_url( $img_uri . '/hero-real.webp' ); ?>" srcset="<?php echo esc_url( $img_uri . '/hero-real-480w.webp' ); ?> 480w, <?php echo esc_url( $img_uri . '/hero-real-800w.webp' ); ?> 800w, <?php echo esc_url( $img_uri . '/hero-real.webp' ); ?> 1200w" sizes="(max-width: 768px) 100vw, 1200px" alt="Destinos de viaje seguros con MAKITRAVEL" width="1200" height="669" fetchpriority="high" loading="eager" decoding="async" />
          </div>

          <div class="hero-grid">
            <div>
              <span class="brand-kicker brand-kicker--light">Seguridad y Confianza al Viajar</span>
              <h1 class="hero-title">
                Explora el destino que imaginas con <span>respaldo real.</span>
              </h1>
              <p class="hero-lead">
                ¿Quieres viajar pero desconoces la forma de hacerlo? Con más de <strong>20 años de experiencia</strong>, aquí puedes <strong>reservar con un 35% de descuento y pagarlo a cuotas sin intereses ni cuotas de manejo</strong>, con respaldo humano antes, durante y después.
              </p>
              <div class="hero-ctas">
                <a href="https://wa.me/573114941373?text=Hola%20Mar%C3%ADa%20Cristina%20(MAKITRAVEL)%2C%20quiero%20mi%20Consulta%20Gratuita" target="_blank" rel="noopener noreferrer" class="btn btn-wa btn-lg">
                  <svg width="17" height="17" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
                  Hablar por WhatsApp
                </a>
                <a href="#destinos" class="btn btn-outline-light btn-lg">Explorar Destinos</a>
              </div>
            </div>

            <!-- Floating White Planner Card (Worldsky style + Date & Year Agenda) -->
            <aside class="hero-planner" aria-label="Cotizador rápido con agenda de fecha y año">
              <div class="planner-tabs" role="tablist" aria-label="Modalidad de viaje">
                <button type="button" class="planner-tab active" role="tab" aria-selected="true" data-mode="Todo Incluido">Todo Incluido</button>
                <button type="button" class="planner-tab" role="tab" aria-selected="false" data-mode="Aéreo">Aéreo</button>
                <button type="button" class="planner-tab" role="tab" aria-selected="false" data-mode="Terrestre">Terrestre</button>
              </div>

              <form class="form-stack" id="quick-planner-form">
                <div class="field">
                  <label for="qp-dest">Destino</label>
                  <select id="qp-dest">
                    <option value="Punta Cana (Internacional Todo Incluido)">Punta Cana — Internacional Todo Incluido</option>
                    <option value="San Andrés (Nacional Aéreo)">San Andrés — Mar de los 7 Colores</option>
                    <option value="Eje Cafetero (Terrestre)">Eje Cafetero — Ruta Terrestre</option>
                    <option value="Santander (Terrestre)">Santander — Chicamocha y Barichara</option>
                    <option value="Sur de Colombia — Nariño y Santuario de Las Lajas">Sur de Colombia — Nariño y Las Lajas</option>
                    <option value="Otro destino nacional o internacional">Otro destino a la medida</option>
                  </select>
                </div>

                <div class="year-row">
                  <span style="font-size:0.72rem;font-weight:800;text-transform:uppercase;letter-spacing:0.06em;color:var(--navy);">Año del viaje</span>
                  <div class="year-btns">
                    <button type="button" class="year-btn active" data-qp-year data-year="2026">2026</button>
                    <button type="button" class="year-btn" data-qp-year data-year="2027">2027</button>
                  </div>
                </div>

                <div class="cal-presets" data-cal-preset-group="qp" aria-label="Atajos rápidos de temporada">
                  <button type="button" class="cal-preset-btn" data-preset="next-month">Próximo mes</button>
                  <button type="button" class="cal-preset-btn" data-preset="3-months">En 3 meses</button>
                  <button type="button" class="cal-preset-btn" data-preset="mid-year">Mitad de año</button>
                  <button type="button" class="cal-preset-btn" data-preset="end-year">Fin de año</button>
                </div>
                <div class="form-row-2">
                  <div class="field">
                    <label for="qp-start">Fecha de ida</label>
                    <input type="date" id="qp-start" aria-label="Fecha de ida" />
                  </div>
                  <div class="field">
                    <label for="qp-end">Fecha de regreso</label>
                    <input type="date" id="qp-end" aria-label="Fecha de regreso" />
                  </div>
                </div>

                <div class="field">
                  <label for="qp-people">Viajeros</label>
                  <select id="qp-people">
                    <option value="1 persona">1 persona</option>
                    <option value="2 personas (Pareja)" selected>2 personas (Pareja)</option>
                    <option value="3 a 5 personas (Familia)">3 a 5 personas (Familia)</option>
                    <option value="Grupo (6+ personas)">Grupo (6+ personas)</option>
                  </select>
                </div>

                <button type="submit" class="btn btn-dark btn-lg" style="width:100%;">
                  Cotizar y Hablar por WhatsApp
                </button>
                <p class="planner-foot">Consulta Gratuita • Atención directa de María Cristina</p>
              </form>
            </aside>
          </div>
        </div>
      </div>
    </section>

    <!-- STATEMENT EDITORIAL CON MINI FOTOS REALES (ESTILO WORLDSKY) -->
    <section class="statement-band">
      <div class="container">
        <h2 class="statement-title">
          Da el paso y descubre
          <img class="inline-thumb" src="<?php echo esc_url( $img_uri . '/dest-sanandres.webp' ); ?>" srcset="<?php echo esc_url( $img_uri . '/dest-sanandres-480w.webp' ); ?> 480w, <?php echo esc_url( $img_uri . '/dest-sanandres-800w.webp' ); ?> 800w, <?php echo esc_url( $img_uri . '/dest-sanandres.webp' ); ?> 960w" sizes="(max-width: 768px) 100vw, 520px" alt="San Andrés" width="78" height="40" loading="lazy" />
          los destinos
          <img class="inline-thumb" src="<?php echo esc_url( $img_uri . '/dest-las-lajas.webp' ); ?>" srcset="<?php echo esc_url( $img_uri . '/dest-las-lajas-480w.webp' ); ?> 480w, <?php echo esc_url( $img_uri . '/dest-las-lajas-800w.webp' ); ?> 800w, <?php echo esc_url( $img_uri . '/dest-las-lajas.webp' ); ?> 960w" sizes="(max-width: 768px) 100vw, 520px" alt="Santuario de Las Lajas" width="78" height="40" loading="lazy" />
          que siempre soñaste.
        </h2>
        <p class="statement-sub">
          Planes claros, reservas verificadas y respaldo humano real para que tú solo te dediques a disfrutar cada momento.
        </p>
      </div>
    </section>

    <!-- BENEFICIO 35% OFF + CUOTAS SIN INTERESES NI CUOTAS DE MANEJO -->
    <section class="section" id="financiacion" style="padding-top:10px;">
      <div class="container">
        <div class="promo35-wrap">
          <div class="promo35-left">
            <span class="brand-kicker">Facilidades Reales para Viajar</span>
            <h2>¿Quieres viajar pero desconoces la forma de hacerlo?</h2>
            <p>
              No necesitas tener todo el dinero hoy ni complicarte con bancos. En <strong>MAKITRAVEL</strong> te guiamos paso a paso desde cero: <strong>aquí puedes reservar con un 35% de descuento y pagarlo a cuotas sin intereses ni cuotas de manejo</strong>.
            </p>
            <div class="promo35-steps">
              <div class="p35-step">
                <span class="p35-num">01</span>
                <strong>Consulta Gratuita</strong>
                <span>Definimos tu destino ideal y presupuesto real sin compromiso.</span>
              </div>
              <div class="p35-step">
                <span class="p35-num">02</span>
                <strong>Reserva con 35% OFF</strong>
                <span>Congelas tarifa y cupos con respaldo oficial de agencia.</span>
              </div>
              <div class="p35-step">
                <span class="p35-num">03</span>
                <strong>Cuotas sin intereses</strong>
                <span>0% interés y 0 cuotas de manejo hasta la fecha de tu viaje.</span>
              </div>
            </div>
          </div>
          <div class="promo35-stat-box">
            <span class="p35-big">35%</span>
            <span class="p35-label">DE DESCUENTO AL RESERVAR</span>
            <div class="p35-divider"></div>
            <ul class="p35-list">
              <li><?php echo sc_fa_svg( 'fa-solid fa-check', 'width:14px;height:14px;color:#14EFFF;' ); ?> Cuotas sin intereses (0%)</li>
              <li><?php echo sc_fa_svg( 'fa-solid fa-check', 'width:14px;height:14px;color:#14EFFF;' ); ?> Sin cuotas de manejo</li>
              <li><?php echo sc_fa_svg( 'fa-solid fa-check', 'width:14px;height:14px;color:#14EFFF;' ); ?> Tarjeta, transferencia, Nequi o Daviplata</li>
              <li><?php echo sc_fa_svg( 'fa-solid fa-check', 'width:14px;height:14px;color:#14EFFF;' ); ?> Acompañamiento antes, durante y después</li>
            </ul>
            <a class="btn btn-cyan promo35-cta" href="https://wa.me/573114941373?text=<?php echo rawurlencode( 'Hola María Cristina (MAKITRAVEL), quiero saber cómo reservar mi viaje con el 35% de descuento y pagarlo a cuotas sin intereses ni cuotas de manejo.' ); ?>" target="_blank" rel="noopener noreferrer" data-track-wa="promo-35">
              Quiero reservar con 35% OFF
            </a>
          </div>
        </div>
      </div>
    </section>

    <div class="divider-wrap-white"><?php echo brand_render_divider( 'wave-dual', '#F6FAFB', 'bottom', '#14EFFF', 62 ); ?></div>

    <!-- SECCIÓN DE CONFIANZA CON BARRA CIAN #14EFFF (ESTILO EXPLORA) -->
    <section class="section section-surface" id="respaldo">
      <div class="container">
        <div class="trust-showcase">
          <div class="trust-photo-col">
            <div class="trust-photo">
              <img src="<?php echo esc_url( $img_uri . '/dest-puntacana.webp' ); ?>" srcset="<?php echo esc_url( $img_uri . '/dest-puntacana-480w.webp' ); ?> 480w, <?php echo esc_url( $img_uri . '/dest-puntacana-800w.webp' ); ?> 800w, <?php echo esc_url( $img_uri . '/dest-puntacana.webp' ); ?> 960w" sizes="(max-width: 768px) 100vw, 520px" alt="Resort frente al mar turquesa en Punta Cana" width="1000" height="747" loading="lazy" decoding="async" />
            </div>
            <div class="cyan-stats-bar" aria-label="Cifras de respaldo MAKITRAVEL">
              <div class="cyan-stat">
                <strong>+20</strong>
                <span>Años de experiencia</span>
              </div>
              <div class="cyan-stat">
                <strong>100%</strong>
                <span>Acompañamiento real</span>
              </div>
              <div class="cyan-stat">
                <strong>Gratis</strong>
                <span>Consulta inicial</span>
              </div>
            </div>
          </div>

          <div>
            <span class="brand-kicker">Por qué elegir MAKITRAVEL</span>
            <h2 class="section-title">Acompañamiento real antes, durante y después de tu viaje</h2>
            <p class="section-desc">
              No somos un portal automático donde quedas solo si cambia un vuelo. Con MAKITRAVEL tienes una asesora experta pendiente de tu tranquilidad desde la primera consulta.
            </p>

            <ul class="trust-list">
              <li>
                <span class="trust-num">01</span>
                <div>
                  <strong>Antes de viajar: planeación clara y sin letras pequeñas</strong>
                  <p>Verificamos vuelos, hoteles, traslados y documentos en tu Consulta Gratuita, con soportes formales desde el primer abono.</p>
                </div>
              </li>
              <li>
                <span class="trust-num">02</span>
                <div>
                  <strong>Durante el viaje: respaldo inmediato en WhatsApp</strong>
                  <p>Te acompañamos en tu check-in, conexiones y llegada. Si surge cualquier novedad, la resolvemos contigo al instante.</p>
                </div>
              </li>
              <li>
                <span class="trust-num">03</span>
                <div>
                  <strong>Después de regresar: relación de confianza a largo plazo</strong>
                  <p>Confirmamos tu regreso tranquilo y cuidamos cada detalle para que siempre vuelvas a viajar seguro con nosotros.</p>
                </div>
              </li>
            </ul>

            <a href="#cotizar" class="btn btn-dark">Agendar mi Consulta Gratuita</a>
          </div>
        </div>
      </div>
    </section>
    <div class="divider-wrap-surface"><?php echo brand_render_divider( 'curved-layered', '#021428', 'bottom', '#14EFFF', 70 ); ?></div>

    <!-- SHOWCASE VISIONARIO EN AZUL PROFUNDO CON FOTOS REALES DE DESTINOS (ESTILO EXPLORA) -->
    <section class="section section-navy" id="destinos">
      <div class="container">
        <div class="vision-head">
          <span class="brand-kicker brand-kicker--light">Destinos Reales • Nacionales e Internacionales</span>
          <h2 class="section-title">De joyas de Colombia a destinos inolvidables del Caribe</h2>
          <p class="section-desc">
            Toca cualquier destino para recibir tu cotización clara y personalizada directamente en WhatsApp.
          </p>
        </div>

        <!-- 3 Rutas Terrestres y Personalizadas en Colombia -->
        <div class="vision-trio">
          <article class="vision-card">
            <img src="<?php echo esc_url( $img_uri . '/dest-eje-cafetero.webp' ); ?>" srcset="<?php echo esc_url( $img_uri . '/dest-eje-cafetero-480w.webp' ); ?> 480w, <?php echo esc_url( $img_uri . '/dest-eje-cafetero-800w.webp' ); ?> 800w, <?php echo esc_url( $img_uri . '/dest-eje-cafetero.webp' ); ?> 960w" sizes="(max-width: 768px) 100vw, 520px" alt="Eje Cafetero, Colombia" width="1000" height="747" loading="lazy" decoding="async" />
            <div class="vision-overlay">
              <span class="vision-loc">Ruta Terrestre · Colombia</span>
              <h3>Eje Cafetero</h3>
              <p>Paisaje cafetero, termales, fincas tradicionales y hoteles con encanto.</p>
              <div>
                <button type="button" class="btn btn-cyan btn-sm" data-wa-dest="Eje Cafetero (Terrestre)">Cotizar ruta</button>
              </div>
            </div>
          </article>

          <article class="vision-card">
            <img src="<?php echo esc_url( $img_uri . '/dest-santander.webp' ); ?>" srcset="<?php echo esc_url( $img_uri . '/dest-santander-480w.webp' ); ?> 480w, <?php echo esc_url( $img_uri . '/dest-santander-800w.webp' ); ?> 800w, <?php echo esc_url( $img_uri . '/dest-santander.webp' ); ?> 960w" sizes="(max-width: 768px) 100vw, 520px" alt="Cañón del Chicamocha y Barichara en Santander" width="1000" height="747" loading="lazy" decoding="async" />
            <div class="vision-overlay">
              <span class="vision-loc">Ruta Terrestre · Colombia</span>
              <h3>Santander</h3>
              <p>Cañón del Chicamocha, arquitectura en piedra de Barichara y San Gil.</p>
              <div>
                <button type="button" class="btn btn-cyan btn-sm" data-wa-dest="Santander (Terrestre)">Cotizar ruta</button>
              </div>
            </div>
          </article>

          <article class="vision-card">
            <img src="<?php echo esc_url( $img_uri . '/dest-las-lajas.webp' ); ?>" srcset="<?php echo esc_url( $img_uri . '/dest-las-lajas-480w.webp' ); ?> 480w, <?php echo esc_url( $img_uri . '/dest-las-lajas-800w.webp' ); ?> 800w, <?php echo esc_url( $img_uri . '/dest-las-lajas.webp' ); ?> 960w" sizes="(max-width: 768px) 100vw, 520px" alt="Santuario de Las Lajas en Nariño, Sur de Colombia" width="1000" height="747" loading="lazy" decoding="async" />
            <div class="vision-overlay">
              <span class="vision-loc">Recorrido Personalizado · Nariño</span>
              <h3>Sur de Colombia &amp; Las Lajas</h3>
              <p>Santuario de Las Lajas, Laguna de la Cocha y Pasto al ritmo de tu familia.</p>
              <div>
                <button type="button" class="btn btn-cyan btn-sm" data-wa-dest="Sur de Colombia — Nariño y Santuario de Las Lajas">Cotizar ruta</button>
              </div>
            </div>
          </article>
        </div>

        <!-- 2 Servicios Estrella: Punta Cana & San Andrés -->
        <div class="dest-duo">
          <article class="dest-wide-card">
            <div class="dest-wide-media">
              <img src="<?php echo esc_url( $img_uri . '/dest-puntacana.webp' ); ?>" srcset="<?php echo esc_url( $img_uri . '/dest-puntacana-480w.webp' ); ?> 480w, <?php echo esc_url( $img_uri . '/dest-puntacana-800w.webp' ); ?> 800w, <?php echo esc_url( $img_uri . '/dest-puntacana.webp' ); ?> 960w" sizes="(max-width: 768px) 100vw, 520px" alt="Punta Cana Todo Incluido" width="1000" height="747" loading="lazy" decoding="async" />
            </div>
            <div class="dest-wide-body">
              <span class="vision-loc">Estrella Internacional</span>
              <h3>Punta Cana Todo Incluido</h3>
              <p>Vuelos, resort frente al mar, traslados aeropuerto-hotel y asistencia médica coordinados de principio a fin.</p>
              <div>
                <button type="button" class="btn btn-wa btn-sm" data-wa-dest="Punta Cana (Internacional Todo Incluido)">Cotizar Punta Cana</button>
              </div>
            </div>
          </article>

          <article class="dest-wide-card">
            <div class="dest-wide-media">
              <img src="<?php echo esc_url( $img_uri . '/dest-sanandres.webp' ); ?>" srcset="<?php echo esc_url( $img_uri . '/dest-sanandres-480w.webp' ); ?> 480w, <?php echo esc_url( $img_uri . '/dest-sanandres-800w.webp' ); ?> 800w, <?php echo esc_url( $img_uri . '/dest-sanandres.webp' ); ?> 960w" sizes="(max-width: 768px) 100vw, 520px" alt="San Andrés Islas, Mar de los Siete Colores" width="1000" height="747" loading="lazy" decoding="async" />
            </div>
            <div class="dest-wide-body">
              <span class="vision-loc">Estrella Nacional</span>
              <h3>San Andrés · 7 Colores</h3>
              <p>Tiquetes aéreos, alojamiento verificado, tours al Acuario y Johnny Cay con acompañamiento total por WhatsApp.</p>
              <div>
                <button type="button" class="btn btn-wa btn-sm" data-wa-dest="San Andrés (Nacional Aéreo)">Cotizar San Andrés</button>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>
    <div class="divider-wrap-navy"><?php echo brand_render_divider( 'wave-dual', '#FFFFFF', 'bottom', '#14EFFF', 68 ); ?></div>

    <!-- PROMOCIONES Y FLYERS VIGENTES (GESTIONADOS DESDE WP-ADMIN) -->
    <section class="section" id="ofertas">
      <div class="container">
        <div style="max-width:700px;margin-bottom:34px;">
          <span class="brand-kicker">Ofertas y Promociones Vigentes</span>
          <h2 class="section-title">Flyers y Descuentos Activos de Temporada</h2>
          <p class="section-desc">
            Promociones actualizadas directamente por María Cristina. Toca cualquier flyer para cotizar al instante por WhatsApp.
          </p>
        </div>
        <div class="flyers-grid">
          <?php if ( ! empty( $section_flyers ) ) : ?>
            <?php foreach ( $section_flyers as $flyer ) : ?>
              <article class="flyer-card">
                <a href="https://wa.me/573114941373?text=<?php echo rawurlencode( $flyer['wa_text'] ); ?>" target="_blank" rel="noopener noreferrer" data-track-flyer="<?php echo esc_attr( $flyer['id'] ); ?>">
                  <div class="flyer-card-img">
                    <img src="<?php echo esc_url( $flyer['image'] ); ?>" alt="<?php echo esc_attr( $flyer['title'] ); ?>" width="800" height="600" loading="lazy" decoding="async" />
                  </div>
                  <div class="flyer-card-bar">
                    <span><?php echo esc_html( $flyer['title'] ); ?></span>
                    <span class="btn btn-wa btn-sm"><?php echo esc_html( $flyer['cta'] ?: 'Cotizar oferta' ); ?></span>
                  </div>
                </a>
              </article>
            <?php endforeach; ?>
          <?php else : ?>
            <article class="flyer-card">
              <a href="https://wa.me/573114941373?text=<?php echo rawurlencode( 'Hola María Cristina (MAKITRAVEL), quiero aprovechar la promoción de reserva con 35% OFF y cuotas sin intereses.' ); ?>" target="_blank" rel="noopener noreferrer" data-track-wa="flyer-default">
                <div class="flyer-card-img">
                  <img src="<?php echo esc_url( $img_uri . '/flyer-promo-35.webp' ); ?>" alt="Promoción MAKITRAVEL 35% OFF y cuotas sin intereses" width="1080" height="810" loading="lazy" decoding="async" />
                </div>
                <div class="flyer-card-bar">
                  <span>Reserva con 35% OFF · Cuotas sin intereses ni manejo</span>
                  <span class="btn btn-wa btn-sm">Cotizar oferta</span>
                </div>
              </a>
            </article>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <div class="divider-wrap-white"><?php echo brand_render_divider( 'slant-rounded', '#F6FAFB', 'bottom', '#DCECEF', 58 ); ?></div>

    <!-- TIPS INTERACTIVOS PARA ELEGIR Y DISFRUTAR UN VIAJE SEGURO -->
    <section class="section section-surface" id="tips">
      <div class="container">
        <div style="max-width:740px;margin-bottom:30px;">
          <span class="brand-kicker">Guía Experta MAKITRAVEL · Plus para tu Viaje</span>
          <h2 class="section-title">Tips clave para elegir bien y viajar con total seguridad</h2>
          <p class="section-desc">
            Con más de 20 años asesorando viajeros, reunimos lo más importante que debes tener presente antes de reservar y durante tu recorrido para evitar sobrecostos, imprevistos o estafas.
          </p>
        </div>

        <div class="tips-layout">
          <div>
            <div class="tips-tabs" role="tablist" aria-label="Etapas de consejos de viaje">
              <button type="button" class="tip-tab active" role="tab" aria-selected="true" data-tip-tab="elegir">01 · Antes de elegir</button>
              <button type="button" class="tip-tab" role="tab" aria-selected="false" data-tip-tab="salir">02 · Antes de salir</button>
              <button type="button" class="tip-tab" role="tab" aria-selected="false" data-tip-tab="durante">03 · Durante el viaje</button>
            </div>

            <!-- PANE 1: ANTES DE ELEGIR -->
            <div class="tips-pane active" id="tips-elegir" role="tabpanel">
              <article class="tip-card">
                <div class="tip-head">
                  <span class="tip-num">TIP 01</span>
                  <span class="tip-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                  </span>
                </div>
                <h3>Exige reservas verificables y asesoría real</h3>
                <p>Desconfía de ofertas demasiado baratas en redes sin respaldo. Verifica siempre códigos localizadores oficiales, vouchers escritos y un asesor con trayectoria comprobada.</p>
              </article>

              <article class="tip-card">
                <div class="tip-head">
                  <span class="tip-num">TIP 02</span>
                  <span class="tip-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                  </span>
                </div>
                <h3>Compara lo que incluye, no solo el precio</h3>
                <p>Revisa si el plan cubre impuestos, traslados aeropuerto-hotel, alimentación y equipaje. Un paquete claro desde el inicio evita pagos sorpresa al llegar.</p>
              </article>

              <article class="tip-card">
                <div class="tip-head">
                  <span class="tip-num">TIP 03</span>
                  <span class="tip-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                  </span>
                </div>
                <h3>Elige la temporada y ventana ideal</h3>
                <p>Reservar con anticipación para puentes, mitad de año o diciembre te asegura mejores tarifas aéreas, hoteles mejor ubicados y cupo en rutas terrestres.</p>
              </article>

              <article class="tip-card">
                <div class="tip-head">
                  <span class="tip-num">TIP 04</span>
                  <span class="tip-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                  </span>
                </div>
                <h3>Adapta el destino a quienes viajan contigo</h3>
                <p>No es igual un plan en pareja que con niños o adultos mayores. En nuestra consulta gratuita elegimos distancias, hoteles y ritmos ideales para tu grupo.</p>
              </article>
            </div>

            <!-- PANE 2: ANTES DE SALIR -->
            <div class="tips-pane" id="tips-salir" role="tabpanel">
              <article class="tip-card">
                <div class="tip-head">
                  <span class="tip-num">TIP 05</span>
                  <span class="tip-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                  </span>
                </div>
                <h3>Documentos, pasaporte y tarjeta de turismo</h3>
                <p>Revisa vigencia de pasaporte (mínimo 6 meses para Punta Cana), permisos de menores y tarjeta de turismo para San Andrés con al menos 15 días de anticipación.</p>
              </article>

              <article class="tip-card">
                <div class="tip-head">
                  <span class="tip-num">TIP 06</span>
                  <span class="tip-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                  </span>
                </div>
                <h3>Viaja siempre con asistencia médica</h3>
                <p>Una buena tarjeta de asistencia médica cubre urgencias, medicamentos o demoras de equipaje y cuesta una fracción mínima frente a cualquier imprevisto fuera de casa.</p>
              </article>

              <article class="tip-card">
                <div class="tip-head">
                  <span class="tip-num">TIP 07</span>
                  <span class="tip-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="5" y="7" width="14" height="14" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/></svg>
                  </span>
                </div>
                <h3>Confirma equipaje y haz check-in a tiempo</h3>
                <p>Valida peso y medidas de maleta de mano y bodega antes de ir al aeropuerto. Te recordamos realizar tu web check-in 24 a 48 horas antes del vuelo.</p>
              </article>

              <article class="tip-card">
                <div class="tip-head">
                  <span class="tip-num">TIP 08</span>
                  <span class="tip-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                  </span>
                </div>
                <h3>Lleva tus vouchers y contacto directo a mano</h3>
                <p>Guarda tus reservas en el celular (sin depender de internet) y ten fijado el WhatsApp de MAKITRAVEL para cualquier consulta rápida en aeropuerto o carretera.</p>
              </article>
            </div>

            <!-- PANE 3: DURANTE EL VIAJE -->
            <div class="tips-pane" id="tips-durante" role="tabpanel">
              <article class="tip-card">
                <div class="tip-head">
                  <span class="tip-num">TIP 09</span>
                  <span class="tip-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                  </span>
                </div>
                <h3>Si cambia un vuelo, avísanos de inmediato</h3>
                <p>Ante retrasos o reprogramaciones, no pierdas tiempo solo en filas interminables: escríbenos por WhatsApp y coordinamos contigo conexiones y traslados.</p>
              </article>

              <article class="tip-card">
                <div class="tip-head">
                  <span class="tip-num">TIP 10</span>
                  <span class="tip-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                  </span>
                </div>
                <h3>Usa traslados y tours verificados</h3>
                <p>Tanto en el Caribe como en rutas de Nariño, Santander o Eje Cafetero, trabajar con operadores aliados te garantiza puntualidad, vehículos seguros y cero sobrecostos.</p>
              </article>

              <article class="tip-card">
                <div class="tip-head">
                  <span class="tip-num">TIP 11</span>
                  <span class="tip-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                  </span>
                </div>
                <h3>Protege tus documentos y medios de pago</h3>
                <p>Usa la caja fuerte del hotel para pasaportes originales, lleva copia digital en tu correo y activa notificaciones en tus tarjetas antes de viajar al exterior.</p>
              </article>

              <article class="tip-card">
                <div class="tip-head">
                  <span class="tip-num">TIP 12</span>
                  <span class="tip-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                  </span>
                </div>
                <h3>Disfruta con recomendaciones locales reales</h3>
                <p>Te compartimos los mejores horarios para visitar Las Lajas, Barichara, el Acuario o fincas cafeteras sin multitudes para aprovechar cada día al máximo.</p>
              </article>
            </div>
          </div>

          <!-- CHECKLIST INTELIGENTE INTERACTIVO -->
          <aside class="checklist-card" aria-label="Checklist interactivo del viajero">
            <span class="brand-kicker brand-kicker--light" style="margin-bottom:0;">Checklist Interactivo</span>
            <h3>¿Qué tan listo está tu próximo viaje?</h3>
            <p>Marca lo que ya tienes definido y te ayudamos gratis con lo que te falte:</p>

            <div>
              <div class="progress-meta">
                <span>Tu nivel de preparación</span>
                <strong id="readiness-pct">20% listo</strong>
              </div>
              <div class="progress-track" style="margin-top:7px;">
                <div class="progress-fill" id="readiness-fill"></div>
              </div>
            </div>

            <div class="checklist-items">
              <label class="check-opt checked">
                <input type="checkbox" data-readiness-check data-label="Destino definido" checked />
                <span>Ya tengo idea del destino</span>
              </label>
              <label class="check-opt">
                <input type="checkbox" data-readiness-check data-label="Fechas y año elegidos" />
                <span>Fechas y año definidos</span>
              </label>
              <label class="check-opt">
                <input type="checkbox" data-readiness-check data-label="Presupuesto estimado" />
                <span>Presupuesto estimado</span>
              </label>
              <label class="check-opt">
                <input type="checkbox" data-readiness-check data-label="Documentos y pasaporte al día" />
                <span>Documentos / pasaporte al día</span>
              </label>
              <label class="check-opt">
                <input type="checkbox" data-readiness-check data-label="Asistencia médica y traslados" />
                <span>Asistencia médica y traslados</span>
              </label>
            </div>

            <button type="button" class="btn btn-cyan" id="btn-checklist-wa" style="width:100%;">
              Revisar gratis con María Cristina
              <svg class="btn-arrow" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
            </button>
          </aside>
        </div>
      </div>
    </section>
    <div class="divider-wrap-surface"><?php echo brand_render_divider( 'arch-soft', '#FFFFFF', 'bottom', '#DCECEF', 56 ); ?></div>

    <!-- HISTORIA DE LA FUNDADORA -->
    <section class="section" id="historia">
      <div class="container founder-grid">
        <div class="founder-photo">
          <img src="<?php echo esc_url( $img_uri . '/maria-cristina.webp' ); ?>" alt="María Cristina, fundadora de MAKITRAVEL" width="960" height="720" loading="lazy" decoding="async" />
        </div>

        <div>
          <span class="brand-kicker">Quién te asesora</span>
          <h2 class="section-title">María Cristina: más de 20 años cuidando cada detalle</h2>
          <p class="section-desc">
            Detrás de MAKITRAVEL encuentras trato humano, experiencia comprobada y asesoría honesta. Desde Madrid, Cundinamarca atendemos 100% online a familias, parejas y grupos de toda Colombia.
          </p>
          <blockquote class="founder-quote">
            "Mi propósito es que proyectes y disfrutes tus vacaciones con total tranquilidad, sabiendo que cuentas con respaldo real antes, durante y después de tu viaje."
          </blockquote>
          <p class="section-desc">
            Te atendemos de lunes a sábado de 8:30 a.m. a 7:00 p.m., explicándote cada opción de forma sencilla para que decidas sin presiones.
          </p>

          <div class="payment-strip" aria-label="Métodos de pago">
            <span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
              Tarjetas Crédito y Débito
            </span>
            <span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              Transferencia · Nequi · Daviplata
            </span>
          </div>
        </div>
      </div>
    </section>

    <!-- COMPARATIVA PREMIUM: MAKITRAVEL VS PORTALES AUTOMÁTICOS -->
    <section class="section" id="comparativa">
      <div class="container">
        <div style="text-align:center;max-width:740px;margin:0 auto 38px;">
          <span class="brand-kicker">Diferencia que se Siente</span>
          <h2 class="section-title">¿Por qué viajar con MAKITRAVEL y no comprar solo en un portal?</h2>
          <p class="section-desc">
            Más allá del precio, la diferencia real aparece cuando necesitas claridad antes de pagar o respaldo inmediato durante tu viaje.
          </p>
        </div>

        <div class="compare-wrap">
          <table class="compare-table">
            <thead>
              <tr>
                <th>Lo que más importa al viajar</th>
                <th class="col-maki">MAKITRAVEL (+20 Años)</th>
                <th>Portales Automáticos / Comprar Solo</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="col-feat">Respaldo si cambia un vuelo</td>
                <td class="col-maki"><span class="cmp-ok">✓</span> Atención humana directa por WhatsApp para resolverlo contigo</td>
                <td class="col-other"><span class="cmp-no">✕</span> Bots, correos sin respuesta y filas telefónicas eternas</td>
              </tr>
              <tr>
                <td class="col-feat">Claridad en lo que incluye</td>
                <td class="col-maki"><span class="cmp-ok">✓</span> Tiquetes, hotel, maleta 10 kg y asistencia médica claros desde el inicio</td>
                <td class="col-other"><span class="cmp-no">✕</span> Cargos ocultos de equipaje, tasas e impuestos al final del pago</td>
              </tr>
              <tr>
                <td class="col-feat">Diseño del itinerario</td>
                <td class="col-maki"><span class="cmp-ok">✓</span> 100% personalizado para tu familia, pareja o adultos mayores</td>
                <td class="col-other"><span class="cmp-no">✕</span> Paquetes genéricos rígidos sin asesoría previa</td>
              </tr>
              <tr>
                <td class="col-feat">Acompañamiento real</td>
                <td class="col-maki"><span class="cmp-ok">✓</span> Antes, durante y después de regresar a casa</td>
                <td class="col-other"><span class="cmp-no">✕</span> Sin seguimiento una vez realizas el pago</td>
              </tr>
              <tr>
                <td class="col-feat">Consulta y cotización</td>
                <td class="col-maki"><span class="cmp-ok">✓</span> Consulta Gratuita + pagos con Tarjeta, Transferencia, Nequi y Daviplata</td>
                <td class="col-other"><span class="cmp-no">✕</span> Sin orientación gratuita ni flexibilidad cercana</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>
    <div class="divider-wrap-white"><?php echo brand_render_divider( 'curve-asymmetric', '#F6FAFB', 'bottom', '#14EFFF', 58 ); ?></div>

    <!-- AGENDA DE COTIZACIÓN (FECHA Y AÑO) + QUÉ INCLUYE + CÓDIGO QR COMPARTIBLE -->
    <section class="section section-surface" id="cotizar">
      <div class="container">
        <div style="max-width:700px;margin-bottom:36px;">
          <span class="brand-kicker">Consulta Gratuita · Cotiza y Comparte</span>
          <h2 class="section-title">Agenda tu fecha de viaje o comparte nuestro QR</h2>
          <p class="section-desc">
            Selecciona tu destino, fecha exacta, año y los servicios que quieres incluir en tu cotización. Te conectamos en un clic con WhatsApp.
          </p>
        </div>

        <div class="quote-qr-grid">
          <div class="quote-panel">
            <h3>Agenda tu Consulta Gratuita y Cotiza</h3>
            <p>Personaliza tu plan general y opcionales; al enviar se abre WhatsApp con toda tu solicitud organizada.</p>

            <form class="form-stack" id="booking-form">
              <div class="form-row-2">
                <div class="field">
                  <label for="bf-name">Tu nombre</label>
                  <input type="text" id="bf-name" placeholder="Ej: Andrea Gómez" required />
                </div>
                <div class="field">
                  <label for="bf-dest">Destino</label>
                  <select id="bf-dest">
                    <option value="Punta Cana (Internacional Todo Incluido)">Punta Cana (Internacional)</option>
                    <option value="San Andrés (Nacional Aéreo)">San Andrés (Nacional)</option>
                    <option value="Eje Cafetero (Terrestre)">Eje Cafetero (Terrestre)</option>
                    <option value="Santander (Terrestre)">Santander (Terrestre)</option>
                    <option value="Sur de Colombia — Nariño y Las Lajas">Sur de Colombia — Las Lajas</option>
                    <option value="Otro destino personalizado">Otro destino personalizado</option>
                  </select>
                </div>
              </div>

              <div class="year-row">
                <span style="font-size:0.72rem;font-weight:800;text-transform:uppercase;letter-spacing:0.06em;color:var(--navy);">Selecciona el año de tu viaje</span>
                <div class="year-btns">
                  <button type="button" class="year-btn active" data-bf-year data-year="2026">2026</button>
                  <button type="button" class="year-btn" data-bf-year data-year="2027">2027</button>
                </div>
              </div>

              <div class="form-row-2">
                <div class="field">
                  <label for="bf-start">Fecha de ida</label>
                  <input type="date" id="bf-start" required />
                </div>
                <div class="field">
                  <label for="bf-end">Fecha de regreso</label>
                  <input type="date" id="bf-end" />
                </div>
              </div>

              <!-- ZONA INTERACTIVA: QUÉ INCLUYE LA COTIZACIÓN + OPCIONALES -->
              <div class="inclusions-box" aria-label="Servicios incluidos y opcionales en la cotización">
                <div class="inclusions-head">
                  <strong>Incluido en tu cotización general</strong>
                  <span>Personaliza tus opcionales</span>
                </div>
                <div class="inc-grid">
                  <label class="inc-item is-active">
                    <input type="checkbox" data-quote-inc value="Tiquetes incluidos" checked />
                    <div>Tiquetes incluidos<small>Aéreos o transporte según plan</small></div>
                  </label>
                  <label class="inc-item is-active">
                    <input type="checkbox" data-quote-inc value="Hotel y alojamiento" checked />
                    <div>Hotel y alojamiento<small>Hospedaje verificado</small></div>
                  </label>
                  <label class="inc-item is-active">
                    <input type="checkbox" data-quote-inc value="Equipaje (Maleta 10 kg)" checked />
                    <div>Equipaje · Maleta 10 kg<small>Incluida en plan general</small></div>
                  </label>
                  <label class="inc-item is-active">
                    <input type="checkbox" data-quote-inc value="Asistencia médica" checked />
                    <div>Asistencia médica<small>Cobertura de viaje incluida</small></div>
                  </label>
                  <label class="inc-item is-optional">
                    <input type="checkbox" data-quote-inc value="Maleta 20 kg (Opcional)" />
                    <div>Maleta 20 kg<small>Opcional en bodega</small></div>
                  </label>
                  <label class="inc-item is-optional">
                    <input type="checkbox" data-quote-inc value="Tours opcionales" />
                    <div>Tours opcionales<small>Opcional · Experiencias locales</small></div>
                  </label>
                </div>
              </div>

              <div class="form-row-2">
                <div class="field">
                  <label for="bf-appt-date">Fecha para tu cita de asesoría</label>
                  <input type="date" id="bf-appt-date" />
                </div>
                <div class="field">
                  <label for="bf-slot">Horario de atención</label>
                  <select id="bf-slot">
                    <option value="Mañana (8:30 a.m. – 12:00 m.)">Mañana (8:30 a.m. – 12:00 m.)</option>
                    <option value="Tarde (12:00 m. – 4:00 p.m.)">Tarde (12:00 m. – 4:00 p.m.)</option>
                    <option value="Final de tarde (4:00 p.m. – 7:00 p.m.)">Final de tarde (4:00 p.m. – 7:00 p.m.)</option>
                  </select>
                </div>
              </div>

              <div class="form-row-2">
                <div class="field">
                  <label for="bf-people">Número de viajeros</label>
                  <select id="bf-people">
                    <option value="1 viajero">1 viajero</option>
                    <option value="2 viajeros" selected>2 viajeros</option>
                    <option value="3 a 5 viajeros (Familia)">3 a 5 viajeros</option>
                    <option value="6 a 10 viajeros">6 a 10 viajeros</option>
                    <option value="Grupo (10+ viajeros)">Grupo (10+ viajeros)</option>
                  </select>
                </div>
                <div class="field">
                  <label for="bf-pay">Forma de pago</label>
                  <select id="bf-pay">
                    <option value="Nequi / Daviplata / Transferencia">Nequi / Daviplata / Transferencia</option>
                    <option value="Tarjeta Crédito / Débito">Tarjeta Crédito / Débito</option>
                    <option value="Por definir en consulta">Por definir en consulta</option>
                  </select>
                </div>
              </div>

              <div class="field">
                <label for="bf-notes">Comentarios adicionales (Opcional)</label>
                <textarea id="bf-notes" rows="2" placeholder="Ej: Viajamos con niños, adultos mayores, hotel todo incluido..."></textarea>
              </div>

              <button type="submit" class="btn btn-wa btn-lg" style="width:100%;">
                Agendar y Cotizar por WhatsApp
                <svg class="btn-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
              </button>
            </form>
          </div>

          <!-- Tarjeta de Código QR Compartible -->
          <aside class="qr-card" aria-label="Código QR para cotizar y compartir MAKITRAVEL">
            <div>
              <span class="brand-kicker brand-kicker--light">Acceso Directo QR</span>
              <h3>Escanea o comparte para cotizar al instante</h3>
              <p>Ideal para compartir con tu familia, amigos o imprimir en tarjetas: lleva directo a la agenda de cotización.</p>
            </div>

            <div class="qr-frame">
              <img src="<?php echo esc_url( $img_uri . '/qr-makitravel.png' ); ?>" alt="Código QR oficial de MAKITRAVEL para cotizar viaje" width="200" height="200" loading="lazy" />
            </div>

            <span class="qr-url">makitravel.naibaf.fun/#cotizar</span>

            <div class="qr-actions">
              <a href="<?php echo esc_url( $img_uri . '/qr-makitravel.png' ); ?>" download="QR-MAKITRAVEL-Cotizar.png" class="btn btn-cyan btn-sm" style="width:100%;">
                Descargar QR (PNG)
              </a>
              <button type="button" class="btn btn-outline-light btn-sm" id="btn-copy-qr-link" style="width:100%;">
                Copiar enlace de cotización
              </button>
              <button type="button" class="btn btn-wa btn-sm" id="btn-share-qr-wa" style="width:100%;">
                Compartir por WhatsApp
              </button>
            </div>
          </aside>
        </div>
      </div>
    </section>
    <div class="divider-wrap-surface"><?php echo brand_render_divider( 'wave-dual', '#FFFFFF', 'bottom', '#DCECEF', 58 ); ?></div>

    <!-- OPINIONES ESTILO GOOGLE -->
    <section class="section" id="opiniones">
      <div class="container">
        <div class="bgr-head">
          <span class="brand-kicker">Viajeros Felices</span>
          <h2 class="section-title">Opiniones en Google</h2>
          <div class="bgr-rating-row">
            <span class="bgr-score">5.0</span>
            <div class="bgr-stars" role="img" aria-label="5.0 de 5 estrellas en Google">
              <svg viewBox="0 0 120 24" width="120" height="24" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2zm24 0l3.09 6.26L46 9.27l-5 4.87 1.18 6.88L36 17.77l-6.18 3.25L31 14.14 26 9.27l6.91-1.01L36 2zm24 0l3.09 6.26L70 9.27l-5 4.87 1.18 6.88L60 17.77l-6.18 3.25L55 14.14 50 9.27l6.91-1.01L60 2zm24 0l3.09 6.26L94 9.27l-5 4.87 1.18 6.88L84 17.77l-6.18 3.25L79 14.14 74 9.27l6.91-1.01L84 2zm24 0l3.09 6.26L118 9.27l-5 4.87 1.18 6.88L108 17.77l-6.18 3.25L103 14.14 98 9.27l6.91-1.01L108 2z"/></svg>
            </div>
          </div>
          <p class="bgr-count">Reseñas verificadas de viajeros en Colombia</p>
          <div class="bgr-powered">
            <span>powered by</span>
            <span class="bgr-google-word" aria-label="Google">
              <span style="color:#4285F4">G</span><span style="color:#EA4335">o</span><span style="color:#B07D00">o</span><span style="color:#4285F4">g</span><span style="color:#1E7E34">l</span><span style="color:#EA4335">e</span>
            </span>
          </div>
        </div>

        <div class="bgr-track" data-bgr-track>
          <article class="bgr-card">
            <div class="bgr-card-top">
              <span class="bgr-avatar" style="background:#007A8C;">C</span>
              <div class="bgr-meta">
                <strong class="bgr-author">Claudia Patricia Méndez</strong>
                <div class="bgr-subline">
                  <span class="bgr-card-stars" role="img" aria-label="5 estrellas"><svg viewBox="0 0 120 24" width="84" height="16" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2zm24 0l3.09 6.26L46 9.27l-5 4.87 1.18 6.88L36 17.77l-6.18 3.25L31 14.14 26 9.27l6.91-1.01L36 2zm24 0l3.09 6.26L70 9.27l-5 4.87 1.18 6.88L60 17.77l-6.18 3.25L55 14.14 50 9.27l6.91-1.01L60 2zm24 0l3.09 6.26L94 9.27l-5 4.87 1.18 6.88L84 17.77l-6.18 3.25L79 14.14 74 9.27l6.91-1.01L84 2zm24 0l3.09 6.26L118 9.27l-5 4.87 1.18 6.88L108 17.77l-6.18 3.25L103 14.14 98 9.27l6.91-1.01L108 2z"/></svg></span>
                  <time class="bgr-date">Hace 2 semanas</time>
                </div>
              </div>
              <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47a5.53 5.53 0 0 1-2.4 3.63v3.01h3.88c2.27-2.09 3.54-5.17 3.54-8.88z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.94-2.91l-3.88-3.01c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.95H1.28v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.28 14.28A7.2 7.2 0 0 1 4.9 12c0-.79.14-1.56.38-2.28v-3.1H1.28A12 12 0 0 0 0 12c0 1.94.46 3.77 1.28 5.38l4-3.1z"/><path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0 7.31 0 3.25 2.69 1.28 6.62l4 3.1c.95-2.84 3.6-4.95 6.72-4.95z"/></svg>
            </div>
            <p class="bgr-text">Viajamos a Punta Cana en familia con María Cristina. Nos explicó todo con mucha paciencia, estuvo pendiente el día del vuelo y al llegar al hotel ya nos esperaban. Cero estrés.</p>
            <span class="bgr-verified">Opinión en Google</span>
          </article>

          <article class="bgr-card">
            <div class="bgr-card-top">
              <span class="bgr-avatar" style="background:#041E30;">J</span>
              <div class="bgr-meta">
                <strong class="bgr-author">Jorge Iván Castellanos</strong>
                <div class="bgr-subline">
                  <span class="bgr-card-stars" role="img" aria-label="5 estrellas"><svg viewBox="0 0 120 24" width="84" height="16" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2zm24 0l3.09 6.26L46 9.27l-5 4.87 1.18 6.88L36 17.77l-6.18 3.25L31 14.14 26 9.27l6.91-1.01L36 2zm24 0l3.09 6.26L70 9.27l-5 4.87 1.18 6.88L60 17.77l-6.18 3.25L55 14.14 50 9.27l6.91-1.01L60 2zm24 0l3.09 6.26L94 9.27l-5 4.87 1.18 6.88L84 17.77l-6.18 3.25L79 14.14 74 9.27l6.91-1.01L84 2zm24 0l3.09 6.26L118 9.27l-5 4.87 1.18 6.88L108 17.77l-6.18 3.25L103 14.14 98 9.27l6.91-1.01L108 2z"/></svg></span>
                  <time class="bgr-date">Hace 3 semanas</time>
                </div>
              </div>
              <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47a5.53 5.53 0 0 1-2.4 3.63v3.01h3.88c2.27-2.09 3.54-5.17 3.54-8.88z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.94-2.91l-3.88-3.01c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.95H1.28v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.28 14.28A7.2 7.2 0 0 1 4.9 12c0-.79.14-1.56.38-2.28v-3.1H1.28A12 12 0 0 0 0 12c0 1.94.46 3.77 1.28 5.38l4-3.1z"/><path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0 7.31 0 3.25 2.69 1.28 6.62l4 3.1c.95-2.84 3.6-4.95 6.72-4.95z"/></svg>
            </div>
            <p class="bgr-text">Hicimos el recorrido personalizado al Sur de Colombia y el Santuario de Las Lajas con mis papás. Hoteles impecables, itinerario tranquilo y acompañamiento en todo momento.</p>
            <span class="bgr-verified">Opinión en Google</span>
          </article>

          <article class="bgr-card">
            <div class="bgr-card-top">
              <span class="bgr-avatar" style="background:#0F766E;">S</span>
              <div class="bgr-meta">
                <strong class="bgr-author">Sandra Milena Vargas</strong>
                <div class="bgr-subline">
                  <span class="bgr-card-stars" role="img" aria-label="5 estrellas"><svg viewBox="0 0 120 24" width="84" height="16" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2zm24 0l3.09 6.26L46 9.27l-5 4.87 1.18 6.88L36 17.77l-6.18 3.25L31 14.14 26 9.27l6.91-1.01L36 2zm24 0l3.09 6.26L70 9.27l-5 4.87 1.18 6.88L60 17.77l-6.18 3.25L55 14.14 50 9.27l6.91-1.01L60 2zm24 0l3.09 6.26L94 9.27l-5 4.87 1.18 6.88L84 17.77l-6.18 3.25L79 14.14 74 9.27l6.91-1.01L84 2zm24 0l3.09 6.26L118 9.27l-5 4.87 1.18 6.88L108 17.77l-6.18 3.25L103 14.14 98 9.27l6.91-1.01L108 2z"/></svg></span>
                  <time class="bgr-date">Hace 1 mes</time>
                </div>
              </div>
              <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47a5.53 5.53 0 0 1-2.4 3.63v3.01h3.88c2.27-2.09 3.54-5.17 3.54-8.88z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.94-2.91l-3.88-3.01c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.95H1.28v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.28 14.28A7.2 7.2 0 0 1 4.9 12c0-.79.14-1.56.38-2.28v-3.1H1.28A12 12 0 0 0 0 12c0 1.94.46 3.77 1.28 5.38l4-3.1z"/><path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0 7.31 0 3.25 2.69 1.28 6.62l4 3.1c.95-2.84 3.6-4.95 6.72-4.95z"/></svg>
            </div>
            <p class="bgr-text">Contratamos San Andrés por WhatsApp y pagamos con Nequi y tarjeta súper fácil. Se notan los más de 20 años de experiencia: nos recomendaron el mejor hotel para nuestro presupuesto.</p>
            <span class="bgr-verified">Opinión en Google</span>
          </article>

          <article class="bgr-card">
            <div class="bgr-card-top">
              <span class="bgr-avatar" style="background:#1D4ED8;">L</span>
              <div class="bgr-meta">
                <strong class="bgr-author">Luis Fernando Ospina</strong>
                <div class="bgr-subline">
                  <span class="bgr-card-stars" role="img" aria-label="5 estrellas"><svg viewBox="0 0 120 24" width="84" height="16" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2zm24 0l3.09 6.26L46 9.27l-5 4.87 1.18 6.88L36 17.77l-6.18 3.25L31 14.14 26 9.27l6.91-1.01L36 2zm24 0l3.09 6.26L70 9.27l-5 4.87 1.18 6.88L60 17.77l-6.18 3.25L55 14.14 50 9.27l6.91-1.01L60 2zm24 0l3.09 6.26L94 9.27l-5 4.87 1.18 6.88L84 17.77l-6.18 3.25L79 14.14 74 9.27l6.91-1.01L84 2zm24 0l3.09 6.26L118 9.27l-5 4.87 1.18 6.88L108 17.77l-6.18 3.25L103 14.14 98 9.27l6.91-1.01L108 2z"/></svg></span>
                  <time class="bgr-date">Hace 1 mes</time>
                </div>
              </div>
              <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47a5.53 5.53 0 0 1-2.4 3.63v3.01h3.88c2.27-2.09 3.54-5.17 3.54-8.88z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.94-2.91l-3.88-3.01c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.95H1.28v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.28 14.28A7.2 7.2 0 0 1 4.9 12c0-.79.14-1.56.38-2.28v-3.1H1.28A12 12 0 0 0 0 12c0 1.94.46 3.77 1.28 5.38l4-3.1z"/><path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0 7.31 0 3.25 2.69 1.28 6.62l4 3.1c.95-2.84 3.6-4.95 6.72-4.95z"/></svg>
            </div>
            <p class="bgr-text">Excelente ruta terrestre a Santander: Barichara y Chicamocha espectaculares. Cumplieron cada horario y nos escribieron al regresar para confirmar que todo hubiera salido perfecto.</p>
            <span class="bgr-verified">Opinión en Google</span>
          </article>

          <article class="bgr-card">
            <div class="bgr-card-top">
              <span class="bgr-avatar" style="background:#0369A1;">D</span>
              <div class="bgr-meta">
                <strong class="bgr-author">Diana Carolina Lozano</strong>
                <div class="bgr-subline">
                  <span class="bgr-card-stars" role="img" aria-label="5 estrellas"><svg viewBox="0 0 120 24" width="84" height="16" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2zm24 0l3.09 6.26L46 9.27l-5 4.87 1.18 6.88L36 17.77l-6.18 3.25L31 14.14 26 9.27l6.91-1.01L36 2zm24 0l3.09 6.26L70 9.27l-5 4.87 1.18 6.88L60 17.77l-6.18 3.25L55 14.14 50 9.27l6.91-1.01L60 2zm24 0l3.09 6.26L94 9.27l-5 4.87 1.18 6.88L84 17.77l-6.18 3.25L79 14.14 74 9.27l6.91-1.01L84 2zm24 0l3.09 6.26L118 9.27l-5 4.87 1.18 6.88L108 17.77l-6.18 3.25L103 14.14 98 9.27l6.91-1.01L108 2z"/></svg></span>
                  <time class="bgr-date">Hace 2 meses</time>
                </div>
              </div>
              <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47a5.53 5.53 0 0 1-2.4 3.63v3.01h3.88c2.27-2.09 3.54-5.17 3.54-8.88z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.94-2.91l-3.88-3.01c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.95H1.28v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.28 14.28A7.2 7.2 0 0 1 4.9 12c0-.79.14-1.56.38-2.28v-3.1H1.28A12 12 0 0 0 0 12c0 1.94.46 3.77 1.28 5.38l4-3.1z"/><path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0 7.31 0 3.25 2.69 1.28 6.62l4 3.1c.95-2.84 3.6-4.95 6.72-4.95z"/></svg>
            </div>
            <p class="bgr-text">Nos organizaron el viaje al Eje Cafetero desde Madrid, Cundinamarca. Súper claros desde la consulta gratuita y cero costos sorpresa. Totalmente recomendados.</p>
            <span class="bgr-verified">Opinión en Google</span>
          </article>
        </div>

        <div class="bgr-nav">
          <button type="button" class="bgr-arrow" data-bgr-prev aria-label="Opinión anterior">&lsaquo;</button>
          <button type="button" class="bgr-arrow" data-bgr-next aria-label="Siguiente opinión">&rsaquo;</button>
        </div>
      </div>
    </section>

    <!-- ÚLTIMAS GUÍAS SEO DEL BLOG -->
    <?php
    $recent_posts = new WP_Query( [
      'post_type'      => 'post',
      'post_status'    => 'publish',
      'posts_per_page' => 3,
      'orderby'        => 'date',
      'order'          => 'DESC',
    ] );
    if ( $recent_posts->have_posts() ) :
    ?>
    <section class="section" id="blog-recientes" style="padding-top:20px;">
      <div class="container">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:20px;flex-wrap:wrap;margin-bottom:32px;">
          <div>
            <span class="brand-kicker">Blog y Guías de Viaje</span>
            <h2 class="section-title">Guías Prácticas para Planear con Confianza</h2>
          </div>
          <a class="btn btn-outline" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Ver las 10 guías completas</a>
        </div>
        <div class="blog-grid">
          <?php while ( $recent_posts->have_posts() ) : $recent_posts->the_post();
            $pcats = get_the_category();
            $cname = ! empty( $pcats ) ? $pcats[0]->name : 'Guía de Viaje';
          ?>
            <article class="blog-card">
              <a href="<?php the_permalink(); ?>" class="blog-card-media">
                <?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'maki-blog-card', [ 'loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title() ] ); } ?>
              </a>
              <div class="blog-card-body">
                <div class="blog-card-meta">
                  <span class="blog-cat-label"><?php echo esc_html( $cname ); ?></span>
                  <span>·</span>
                  <span><?php echo intval( maki_reading_time( get_the_ID() ) ); ?> min</span>
                </div>
                <h3 class="blog-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <p class="blog-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
                <a href="<?php the_permalink(); ?>" class="blog-read-more">
                  Leer guía completa<span class="screen-reader-text">: <?php the_title(); ?></span>
                </a>
              </div>
            </article>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
      </div>
    </section>
    <?php endif; ?>
    <div class="divider-wrap-white"><?php echo brand_render_divider( 'curved-layered', '#F6FAFB', 'bottom', '#DCECEF', 58 ); ?></div>

    <!-- FAQ -->
    <section class="section section-surface" id="faq">
      <div class="container">
        <div style="text-align:center;max-width:680px;margin:0 auto 40px;">
          <span class="brand-kicker">Transparencia Total</span>
          <h2 class="section-title">Preguntas frecuentes</h2>
          <p class="section-desc">Todo lo que necesitas saber para reservar con absoluta confianza.</p>
        </div>

        <div class="faq-list">
          <div class="faq-item open">
            <button type="button" class="faq-trigger" aria-expanded="true">
              <span>¿Cómo sé que mi reserva y mi dinero están seguros al reservar online?</span>
              <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </button>
            <div class="faq-panel">
              Contamos con más de 20 años de experiencia. Cada reserva incluye soportes oficiales verificables (códigos de aerolínea, vouchers de hotel e itinerario escrito) y seguimiento personalizado de María Cristina antes, durante y después del viaje.
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-trigger" aria-expanded="false">
              <span>¿Qué incluye la Consulta Gratuita?</span>
              <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </button>
            <div class="faq-panel">
              Revisamos tu destino soñado, fechas, año y presupuesto para presentarte opciones claras de vuelos, hoteles o rutas terrestres sin costo ni compromiso.
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-trigger" aria-expanded="false">
              <span>¿Qué pasa si la aerolínea cambia un horario o tengo un imprevisto?</span>
              <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </button>
            <div class="faq-panel">
              Nos escribes directamente al WhatsApp 311 494 1373 y te acompañamos para gestionar cambios, traslados o asistencia médica sin dejarte solo frente a un sistema automático.
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-trigger" aria-expanded="false">
              <span>¿Qué medios de pago reciben y desde qué ciudades puedo cotizar?</span>
              <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </button>
            <div class="faq-panel">
              Recibimos Tarjetas Crédito y Débito, Transferencia bancaria, Nequi y Daviplata. Operamos 100% online desde Madrid, Cundinamarca para toda Colombia.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CONTACTO + MAPA -->
    <section class="section" id="contacto">
      <div class="container coverage-grid">
        <div class="contact-panel">
          <div>
            <span class="brand-kicker brand-kicker--light">Contacto Directo</span>
            <h2>Hablemos hoy de tu próximo destino</h2>
            <p>Atención cercana, clara y 100% online desde Madrid, Cundinamarca para toda Colombia.</p>
          </div>

          <div class="contact-items">
            <div class="contact-line">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              <div>
                <strong>WhatsApp / Teléfono</strong>
                <span>
                  <a href="tel:+573114941373">+57 311 494 1373</a>
                  <button type="button" class="brand-copy-btn" data-copy="+57 311 494 1373">Copiar</button>
                </span>
              </div>
            </div>

            <div class="contact-line">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              <div>
                <strong>Correo Electrónico</strong>
                <a href="mailto:makitravelc@gmail.com">makitravelc@gmail.com</a>
              </div>
            </div>

            <div class="contact-line">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              <div>
                <strong>Horario</strong>
                <span>Lunes a Sábado · 8:30 a.m. a 7:00 p.m.</span>
              </div>
            </div>

            <div class="contact-line">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              <div>
                <strong>Cobertura</strong>
                <a href="https://maps.google.com/?q=Madrid,+Cundinamarca,+Colombia" target="_blank" rel="noopener noreferrer">Madrid, Cundinamarca · Atención 100% Online en toda Colombia</a>
              </div>
            </div>
          </div>

          <a href="https://wa.me/573114941373?text=Hola%20MAKITRAVEL%2C%20quiero%20mi%20Consulta%20Gratuita" target="_blank" rel="noopener noreferrer" class="btn btn-wa btn-lg" style="width:100%;">
            Iniciar Consulta Gratuita en WhatsApp
          </a>
        </div>

        <div class="map-box">
          <div class="map-bar">
            <div>
              <strong>Madrid, Cundinamarca · Cobertura Nacional</strong>
              <span>Atención 100% online para viajeros en todo el país</span>
            </div>
            <a href="https://maps.google.com/?q=Madrid,+Cundinamarca,+Colombia" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">Abrir Mapa</a>
          </div>
          <iframe
            class="map-iframe"
            title="Mapa de cobertura MAKITRAVEL — Madrid, Cundinamarca"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            src="https://maps.google.com/maps?q=Madrid,+Cundinamarca,+Colombia&z=13&hl=es&output=embed">
          </iframe>
        </div>
      </div>
    </section>

  
</main>
<?php get_footer(); ?>
