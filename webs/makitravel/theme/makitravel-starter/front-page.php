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
            <picture>
              <source type="image/avif" srcset="<?php echo esc_url( $img_uri . '/hero-real-480w.avif' ); ?> 480w, <?php echo esc_url( $img_uri . '/hero-real-640w.avif' ); ?> 640w, <?php echo esc_url( $img_uri . '/hero-real-800w.avif' ); ?> 800w, <?php echo esc_url( $img_uri . '/hero-real.avif' ); ?> 1200w" sizes="(max-width: 768px) 100vw, 1200px" />
              <img src="<?php echo esc_url( $img_uri . '/hero-real.webp?v=opt2' ); ?>" srcset="<?php echo esc_url( $img_uri . '/hero-real-480w.webp?v=opt2' ); ?> 480w, <?php echo esc_url( $img_uri . '/hero-real-640w.webp?v=opt2' ); ?> 640w, <?php echo esc_url( $img_uri . '/hero-real-800w.webp?v=opt2' ); ?> 800w, <?php echo esc_url( $img_uri . '/hero-real.webp?v=opt2' ); ?> 1200w" sizes="(max-width: 768px) 100vw, 1200px" alt="Destinos de viaje seguros con MAKITRAVEL" width="1200" height="669" fetchpriority="high" loading="eager" decoding="async" />
            </picture>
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
                    <optgroup label="Viajes Aéreos (Nacionales e Internacionales)">
                      <option value="Punta Cana (Aéreo Todo Incluido)">Punta Cana — Internacional Todo Incluido</option>
                      <option value="San Andrés Islas (Aéreo)">San Andrés Islas — Mar de los 7 Colores</option>
                      <option value="Santa Marta (Aéreo)">Santa Marta — Tayrona y Caribe</option>
                      <option value="Cartagena de Indias (Aéreo)">Cartagena de Indias — Ciudad Amurallada</option>
                      <option value="Tolú y Coveñas (Aéreo)">Tolú y Coveñas — Playas Tranquilas</option>
                      <option value="Cancún (Aéreo Internacional)">Cancún — Riviera Maya</option>
                      <option value="La Guajira (Aéreo)">La Guajira — Cabo de la Vela y Dunas</option>
                      <option value="Curazao (Aéreo Internacional)">Curazao — Caribe Holandés</option>
                      <option value="Panamá (Aéreo Internacional)">Panamá — Canal, Ciudad y Playa</option>
                      <option value="Brasil · Río de Janeiro (Aéreo Internacional)">Brasil — Río de Janeiro y Playas</option>
                    </optgroup>
                    <optgroup label="Híbridos (Elige Aéreo o Terrestre)">
                      <option value="Eje Cafetero (Aéreo o Terrestre)">Eje Cafetero — Aéreo o Terrestre</option>
                      <option value="Santander (Aéreo o Terrestre)">Santander — Chicamocha y Barichara (Aéreo o Terrestre)</option>
                      <option value="Hacienda Nápoles · Doradal (Aéreo o Terrestre)">Hacienda Nápoles · Doradal (Aéreo o Terrestre)</option>
                      <option value="Quindío y Cali (Aéreo o Terrestre)">Quindío y Cali (Aéreo o Terrestre)</option>
                    </optgroup>
                    <optgroup label="Recorrido Personalizado">
                      <option value="Sur de Colombia · Nariño y Santuario de Las Lajas">Sur de Colombia — Nariño y Las Lajas</option>
                      <option value="Otro destino nacional o internacional">Otro destino a la medida</option>
                    </optgroup>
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

                <div class="form-row-2">
                  <div class="field">
                    <label for="qp-origin">¿En qué ciudad estás?</label>
                    <select id="qp-origin" data-origin-sync>
                      <option value="Bogotá D.C.">Bogotá D.C.</option>
                      <option value="Madrid / Sabana de Occidente">Madrid / Sabana</option>
                      <option value="Medellín">Medellín</option>
                      <option value="Cali">Cali</option>
                      <option value="Barranquilla">Barranquilla</option>
                      <option value="Bucaramanga">Bucaramanga</option>
                      <option value="Pereira / Eje Cafetero">Pereira / Eje Cafetero</option>
                      <option value="Cartagena">Cartagena</option>
                      <option value="Santa Marta">Santa Marta</option>
                      <option value="Villavicencio">Villavicencio</option>
                      <option value="Ibagué">Ibagué</option>
                      <option value="Manizales">Manizales</option>
                      <option value="Armenia">Armenia</option>
                      <option value="Cúcuta">Cúcuta</option>
                      <option value="Pasto">Pasto</option>
                      <option value="Neiva">Neiva</option>
                      <option value="Tunja">Tunja</option>
                      <option value="Otra ciudad de Colombia">Otra ciudad de Colombia</option>
                    </select>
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
          <picture>
            <source type="image/avif" srcset="<?php echo esc_url( $img_uri . '/dest-sanandres-160w.avif' ); ?> 160w" sizes="(max-width: 768px) 56px, 78px" />
            <img class="inline-thumb" src="<?php echo esc_url( $img_uri . '/dest-sanandres-160w.webp' ); ?>" srcset="<?php echo esc_url( $img_uri . '/dest-sanandres-160w.webp' ); ?> 160w" sizes="(max-width: 768px) 56px, 78px" alt="San Andrés" width="78" height="40" loading="lazy" decoding="async" />
          </picture>
          los destinos
          <picture>
            <source type="image/avif" srcset="<?php echo esc_url( $img_uri . '/dest-las-lajas-160w.avif' ); ?> 160w" sizes="(max-width: 768px) 56px, 78px" />
            <img class="inline-thumb" src="<?php echo esc_url( $img_uri . '/dest-las-lajas-160w.webp' ); ?>" srcset="<?php echo esc_url( $img_uri . '/dest-las-lajas-160w.webp' ); ?> 160w" sizes="(max-width: 768px) 56px, 78px" alt="Santuario de Las Lajas" width="78" height="40" loading="lazy" decoding="async" />
          </picture>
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
              <picture>
                <source type="image/avif" srcset="<?php echo esc_url( $img_uri . '/dest-puntacana-480w.avif' ); ?> 480w, <?php echo esc_url( $img_uri . '/dest-puntacana-600w.avif' ); ?> 600w, <?php echo esc_url( $img_uri . '/dest-puntacana-800w.avif' ); ?> 800w" sizes="(max-width: 768px) calc(100vw - 32px), 520px" />
                <img src="<?php echo esc_url( $img_uri . '/dest-puntacana-800w.webp?v=opt2' ); ?>" srcset="<?php echo esc_url( $img_uri . '/dest-puntacana-480w.webp?v=opt2' ); ?> 480w, <?php echo esc_url( $img_uri . '/dest-puntacana-600w.webp?v=opt2' ); ?> 600w, <?php echo esc_url( $img_uri . '/dest-puntacana-800w.webp?v=opt2' ); ?> 800w" sizes="(max-width: 768px) calc(100vw - 32px), 520px" alt="Resort frente al mar turquesa en Punta Cana" width="800" height="598" loading="lazy" decoding="async" />
              </picture>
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

    <!-- SHOWCASE VISIONARIO EN AZUL PROFUNDO CON 15 DESTINOS, FILTROS AÉREO/HÍBRIDO/TERRESTRE Y SLIDERS REALES -->
    <section class="section section-navy" id="destinos">
      <div class="container">
        <?php
        $ico_plane = '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 16v-2l-8-5V3.5A1.5 1.5 0 0 0 11.5 2 1.5 1.5 0 0 0 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>';
        $ico_car   = '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-1h12v1a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-8l-2.08-5.99zM6.5 16a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm11 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zM5 11l1.5-4.5h11L19 11H5z"/></svg>';

        $dest_catalog = [
          [
            'slug'       => 'puntacana',
            'name'       => 'Punta Cana',
            'region'     => 'Internacional · Todo Incluido',
            'mode'       => 'aereo',
            'badge'      => 'Aéreo',
            'desc'       => 'Resorts todo incluido frente al mar turquesa, tiquetes ida y vuelta, traslados, alimentación ilimitada y asesoría de migración.',
            'meta'       => 'Reserva 35% OFF · Cuotas 0%',
            'slides'     => ['puntacana-1', 'puntacana-2', 'puntacana-3'],
            'headline'   => 'Disfruta un viaje soñado a Punta Cana Todo Incluido',
            'story'      => 'Despierta frente a las palmeras de Playa Bávaro con restaurantes ilimitados, piscinas frente al mar Caribe y cero preocupaciones. Nosotros coordinamos tus vuelos desde tu ciudad más cercana, traslados privados y asistencia migratoria completa.',
            'scarcity'   => 'El 35% OFF por reserva anticipada se agota · Solo quedan 2 cupos preferenciales esta semana',
            'spots'      => 2,
            'best_for'   => 'Parejas, familias y escapadas Todo Incluido',
            'highlights' => ['Playa Bávaro y aguas turquesa todo el año', 'Resorts 4★ y 5★ con alimentación y bebidas ilimitadas', 'Excursión opcional a Isla Saona en catamarán', 'Asesoría de E-Ticket migratorio paso a paso'],
            'includes'   => ['Vuelos ida y vuelta desde tu aeropuerto más cercano', 'Alojamiento Todo Incluido + traslados aeropuerto-hotel', 'Equipaje incluido (10 kg) + asistencia médica internacional', 'Acompañamiento humano 24/7 de María Cristina'],
            'bf_value'   => 'Punta Cana (Aéreo Todo Incluido)',
          ],
          [
            'slug'       => 'sanandres',
            'name'       => 'San Andrés Islas',
            'region'     => 'Nacional · Mar de los 7 Colores',
            'mode'       => 'aereo',
            'badge'      => 'Aéreo',
            'desc'       => 'Vuelos confirmados, hoteles verificados cerca a la playa, guía de tarjeta de turismo y tours opcionales a Johnny Cay y Acuario.',
            'meta'       => 'Asistencia médica incluida',
            'slides'     => ['sanandres-1', 'sanandres-2', 'sanandres-3'],
            'headline'   => 'Disfruta la magia de San Andrés y el Mar de los 7 Colores',
            'story'      => 'Sumérgete en aguas cristalinas, recorre Johnny Cay y El Acuario, y descansa en hoteles verificados a pasos de Spratt Bight. Salimos desde tu ciudad más cercana con todo listo para que solo disfrutes.',
            'scarcity'   => 'Tarifa preferencial 35% OFF por agotarse · Quedan solo 2 cupos para salidas de temporada',
            'spots'      => 2,
            'best_for'   => 'Familias, parejas y grupos de amigos',
            'highlights' => ['Vuelta a la isla, Hoyo Soplador y West View', 'Tour en lancha a Johnny Cay y El Acuario', 'Playas de arena blanca en Spratt Bight y Rocky Cay', 'Guía clara de tarjeta de turismo OCCRE sin sorpresas'],
            'includes'   => ['Tiquetes aéreos ida y vuelta desde tu ciudad', 'Hotel verificado con desayunos o Todo Incluido', 'Maleta de 10 kg + asistencia médica de viaje', 'Soporte personalizado antes y durante todo el viaje'],
            'bf_value'   => 'San Andrés Islas (Aéreo)',
          ],
          [
            'slug'       => 'santamarta',
            'name'       => 'Santa Marta',
            'region'     => 'Nacional · Caribe y Tayrona',
            'mode'       => 'aereo',
            'badge'      => 'Aéreo',
            'desc'       => 'Parque Tayrona, Playa Cristal, Bahía Concha y Rodadero con vuelos, alojamiento verificado y traslados seguros.',
            'meta'       => 'Ideal playa y naturaleza',
            'slides'     => ['santamarta-1', 'santamarta-2', 'santamarta-3'],
            'headline'   => 'Disfruta Santa Marta: donde la Sierra Nevada abraza el Caribe',
            'story'      => 'Vive atardeceres dorados en El Rodadero, camina hacia Cabo San Juan en el Parque Tayrona y navega hasta Playa Cristal. Armamos tu plan completo saliendo desde tu ciudad más cercana.',
            'scarcity'   => 'Cupos con 35% OFF casi agotados · Solo quedan 3 cupos disponibles con tarifa congelada',
            'spots'      => 3,
            'best_for'   => 'Amantes de la naturaleza, familias y parejas',
            'highlights' => ['Cabo San Juan y senderos del Parque Tayrona', 'Playa Cristal, Bahía Concha y Playa Blanca', 'Centro Histórico, Parque de los Novios y Minca', 'Atardeceres frente al mar en El Rodadero o Bello Horizonte'],
            'includes'   => ['Vuelos confirmados ida y vuelta desde tu aeropuerto', 'Hotel verificado cerca a la playa + traslados', 'Equipaje incluido (10 kg) + asistencia médica', 'Atención directa y real de María Cristina por WhatsApp'],
            'bf_value'   => 'Santa Marta (Aéreo)',
          ],
          [
            'slug'       => 'cartagena',
            'name'       => 'Cartagena de Indias',
            'region'     => 'Nacional · Historia y Caribe',
            'mode'       => 'aereo',
            'badge'      => 'Aéreo',
            'desc'       => 'Ciudad Amurallada, Castillo San Felipe, Bocagrande e Islas del Rosario con hoteles seleccionados y respaldo humano 24/7.',
            'meta'       => 'Escapada romántica o familiar',
            'slides'     => ['cartagena-1', 'cartagena-2', 'cartagena-3'],
            'headline'   => 'Disfruta Cartagena de Indias entre murallas, historia e islas',
            'story'      => 'Camina por calles coloniales iluminadas en Getsemaní, navega a las aguas turquesa de Islas del Rosario y relájate en Bocagrande. Todo coordinado desde tu ciudad más cercana con precios claros.',
            'scarcity'   => 'El 35% de descuento se agota rápido · Quedan solo 2 cupos hoteleros con cuotas 0%',
            'spots'      => 2,
            'best_for'   => 'Escapadas románticas, familias y celebraciones',
            'highlights' => ['Ciudad Amurallada, Torre del Reloj y Getsemaní', 'Pasadía en Islas del Rosario y Playa Blanca Barú', 'Castillo de San Felipe y mirador de La Popa', 'Gastronomía caribeña y atardeceres en las murallas'],
            'includes'   => ['Tiquetes aéreos ida y vuelta desde tu ciudad', 'Alojamiento en zona segura (Bocagrande o Centro)', 'Equipaje de 10 kg + asistencia médica incluida', 'Acompañamiento 24/7 sin intermediarios ni bots'],
            'bf_value'   => 'Cartagena de Indias (Aéreo)',
          ],
          [
            'slug'       => 'tolu',
            'name'       => 'Tolú y Coveñas',
            'region'     => 'Nacional · Playas Tranquilas',
            'mode'       => 'aereo',
            'badge'      => 'Aéreo',
            'desc'       => 'Aguas mansas ideales para viajar con niños y adultos mayores, hoteles frente al mar y excursiones al Archipiélago de San Bernardo.',
            'meta'       => 'Favorito para familias',
            'slides'     => ['tolu-1', 'tolu-2', 'tolu-3'],
            'headline'   => 'Disfruta la calma absoluta de Tolú, Coveñas e Isla Múcura',
            'story'      => 'Playas de oleaje suave, brisa cálida y hoteles frente al mar perfectos para descansar en familia sin multitudes. Incluye la opción de conocer las aguas cristalinas del Archipiélago de San Bernardo.',
            'scarcity'   => 'Promoción familiar 35% OFF por cerrar · Solo quedan 3 cupos con alojamiento frente al mar',
            'spots'      => 3,
            'best_for'   => 'Familias con niños, adultos mayores y descanso total',
            'highlights' => ['Playas tranquilas y seguras en Coveñas y Tolú', 'Tour en lancha a Isla Múcura, Tintipán e Islote', 'Ciénaga de la Caimanera y avistamiento natural', 'Gastronomía costeña auténtica frente al mar'],
            'includes'   => ['Tiquetes aéreos + traslados terrestres coordinados', 'Hotel verificado frente a la playa con alimentación', 'Equipaje incluido + asistencia médica de viaje', 'Reserva flexible a cuotas sin intereses ni manejo'],
            'bf_value'   => 'Tolú y Coveñas (Aéreo)',
          ],
          [
            'slug'       => 'cancun',
            'name'       => 'Cancún · Riviera Maya',
            'region'     => 'Internacional · México',
            'mode'       => 'aereo',
            'badge'      => 'Aéreo',
            'desc'       => 'Playas de arena blanca, resorts todo incluido, cenotes, Chichén Itzá y parques Xcaret con asesoría completa de requisitos.',
            'meta'       => 'Reserva 35% OFF · Cuotas 0%',
            'slides'     => ['cancun-1', 'cancun-2', 'cancun-3'],
            'headline'   => 'Disfruta Cancún y Riviera Maya con Todo Incluido',
            'story'      => 'Arena blanca como talco, mar azul eléctrico, cenotes sagrados y resorts espectaculares en la Zona Hotelera. Te guiamos en cada requisito de viaje a México para que ingreses con total tranquilidad.',
            'scarcity'   => 'El 35% OFF internacional se agota · Quedan solo 2 cupos con tarifa congelada esta semana',
            'spots'      => 2,
            'best_for'   => 'Parejas, familias y viajes de ensueño',
            'highlights' => ['Playa Delfines, Zona Hotelera e Isla Mujeres', 'Excursión a Chichén Itzá y cenotes de agua cristalina', 'Parques temáticos Xcaret, Xel-Há o Xplor', 'Resorts Todo Incluido con gastronomía internacional'],
            'includes'   => ['Vuelos ida y vuelta desde tu ciudad más cercana', 'Resort Todo Incluido + traslados aeropuerto-hotel', 'Asistencia médica internacional + asesoría migratoria', 'Pago en cuotas 0% interés sin tarjeta obligatoria'],
            'bf_value'   => 'Cancún (Aéreo Internacional)',
          ],
          [
            'slug'       => 'guajira',
            'name'       => 'La Guajira',
            'region'     => 'Nacional · Desierto y Mar',
            'mode'       => 'aereo',
            'badge'      => 'Aéreo',
            'desc'       => 'Cabo de la Vela, Dunas de Taroa, Punta Gallinas y cultura Wayúu en expedición organizada con guías locales verificados.',
            'meta'       => 'Experiencia inolvidable',
            'slides'     => ['guajira-1', 'guajira-2', 'guajira-3'],
            'headline'   => 'Disfruta La Guajira: el encuentro épico del desierto y el mar',
            'story'      => 'Contempla atardeceres únicos en el Pilón de Azúcar, deslízate por las Dunas de Taroa hasta el Caribe y vive la hospitalidad Wayúu en expedición 4x4 segura y 100% organizada.',
            'scarcity'   => 'Expedición con cupo limitado · Quedan solo 2 cupos en camioneta 4x4 con 35% OFF',
            'spots'      => 2,
            'best_for'   => 'Aventureros, parejas y amantes de paisajes únicos',
            'highlights' => ['Dunas de Taroa y el punto más norte: Punta Gallinas', 'Cabo de la Vela, Pilón de Azúcar y Playa Ojo de Agua', 'Salinas de Manaure y artesanías Wayúu auténticas', 'Transporte 4x4 certificado con guías locales expertos'],
            'includes'   => ['Vuelos a Riohacha desde tu ciudad más cercana', 'Recorrido 4x4 organizado + hospedaje típico verificado', 'Alimentación en ruta + asistencia médica incluida', 'Acompañamiento constante de María Cristina'],
            'bf_value'   => 'La Guajira (Aéreo)',
          ],
          [
            'slug'       => 'curazao',
            'name'       => 'Curazao',
            'region'     => 'Internacional · Caribe Holandés',
            'mode'       => 'aereo',
            'badge'      => 'Aéreo',
            'desc'       => 'Arquitectura colonial de Willemstad, playas cristalinas como Grote Knip y Kenepa, sin visa para colombianos.',
            'meta'       => 'Sin visa para colombianos',
            'slides'     => ['curazao-1', 'curazao-2', 'curazao-3'],
            'headline'   => 'Disfruta Curazao: el Caribe europeo sin necesidad de visa',
            'story'      => 'Enamórate de las casas coloridas de Willemstad, cruza el puente flotante Reina Emma y nada en calas de agua turquesa como Grote Knip y Playa Kenepa. ¡Solo necesitas tu pasaporte vigente!',
            'scarcity'   => 'Solo quedan 2 cupos con 35% OFF · Vuelos directos a Curazao se llenan rápido',
            'spots'      => 2,
            'best_for'   => 'Parejas, viajes sin visa y amantes del snorkel',
            'highlights' => ['Willemstad Patrimonio UNESCO y Puente Reina Emma', 'Playas cristalinas: Grote Knip, Cas Abao y Mambo Beach', 'Snorkel con tortugas marinas en Playa Piskado', 'Sin visa para colombianos · Solo pasaporte vigente'],
            'includes'   => ['Tiquetes aéreos ida y vuelta desde tu ciudad', 'Hotel verificado o Resort Todo Incluido + traslados', 'Asistencia médica internacional + guía Digital Card', 'Cuotas sin intereses ni cuotas de manejo'],
            'bf_value'   => 'Curazao (Aéreo Internacional)',
          ],
          [
            'slug'       => 'panama',
            'name'       => 'Panamá',
            'region'     => 'Internacional · Ciudad y Playa',
            'mode'       => 'aereo',
            'badge'      => 'Aéreo',
            'desc'       => 'Canal de Panamá, Casco Antiguo, compras en Albrook y resorts de playa o San Blas en un paquete súper completo.',
            'meta'       => 'Compras + Canal + Playa',
            'slides'     => ['panama-1', 'panama-2', 'panama-3'],
            'headline'   => 'Disfruta Panamá: Canal, Casco Antiguo, Compras y Playa',
            'story'      => 'Combina la emoción del Canal de Panamá y las mejores tiendas en Albrook Mall con un resort frente al Pacífico o las islas paradisíacas de San Blas. Un viaje internacional súper completo y accesible.',
            'scarcity'   => 'El 35% OFF en paquete Ciudad + Playa se agota · Quedan solo 3 cupos esta semana',
            'spots'      => 3,
            'best_for'   => 'Familias, compradores y parejas',
            'highlights' => ['Esclusas de Miraflores en el Canal de Panamá', 'Casco Antiguo, Cinta Costera y Causeway de Amador', 'Tour de compras en Albrook Mall y Multiplaza', 'Opción de resort en Playa Blanca o pasadía a San Blas'],
            'includes'   => ['Vuelos internacionales desde tu ciudad más cercana', 'Hotel en Ciudad de Panamá y/o Resort de Playa', 'Traslados aeropuerto-hotel + asistencia médica', 'Plan de cuotas 0% interés con asesoría personal'],
            'bf_value'   => 'Panamá (Aéreo Internacional)',
          ],
          [
            'slug'       => 'brasil',
            'name'       => 'Brasil · Río de Janeiro',
            'region'     => 'Internacional · Sudamérica',
            'mode'       => 'aereo',
            'badge'      => 'Aéreo',
            'desc'       => 'Cristo Redentor, Pan de Azúcar, Copacabana, Ipanema y escapada a Búzios con vuelos, hotel y asistencia médica internacional.',
            'meta'       => 'Reserva 35% OFF · Cuotas 0%',
            'slides'     => ['brasil-1', 'brasil-2', 'brasil-3'],
            'headline'   => 'Disfruta Brasil: Río de Janeiro, Copacabana, Ipanema y Búzios',
            'story'      => 'Sube al Cristo Redentor y al teleférico del Pan de Azúcar, vibra con la alegría de Copacabana e Ipanema y relájate en las playas cristalinas de Búzios. ¡Viaja solo con tu cédula o pasaporte!',
            'scarcity'   => 'Tarifa internacional 35% OFF por agotarse · Solo quedan 2 cupos preferenciales',
            'spots'      => 2,
            'best_for'   => 'Parejas, grupos de amigos y viajeros culturales',
            'highlights' => ['Cristo Redentor en el Corcovado y Pan de Azúcar', 'Playas icónicas de Copacabana e Ipanema', 'Escapada opcional a Búzios y Arraial do Cabo', 'Escaleras de Selarón, samba y gastronomía brasileña'],
            'includes'   => ['Vuelos ida y vuelta desde tu aeropuerto más cercano', 'Hoteles seleccionados en Zona Sur (Copacabana/Ipanema)', 'Asistencia médica internacional + traslados', 'Separa tu cupo hoy a cuotas 0% sin tarjeta'],
            'bf_value'   => 'Brasil · Río de Janeiro (Aéreo Internacional)',
          ],
          [
            'slug'       => 'ejecafetero',
            'name'       => 'Eje Cafetero',
            'region'     => 'Híbrido · Elige Avión o Carretera',
            'mode'       => 'hibrido',
            'badge'      => 'Aéreo o Terrestre',
            'desc'       => 'Salento, Valle del Cocora, fincas cafeteras auténticas, termales y Parque del Café. Tú eliges si viajas en avión o transporte terrestre.',
            'meta'       => 'Elige Aéreo o Terrestre',
            'slides'     => ['ejecafetero-1', 'ejecafetero-2', 'ejecafetero-3'],
            'headline'   => 'Disfruta el Eje Cafetero: Salento, Cocora y fincas mágicas',
            'story'      => 'Respira aire puro entre las palmas de cera del Valle del Cocora, pasea por las calles coloridas de Salento, disfruta el Parque del Café y relájate en termales naturales. Tú decides si vas en avión o carretera.',
            'scarcity'   => 'Fincas cafeteras con 35% OFF casi llenas · Solo quedan 3 cupos para este mes',
            'spots'      => 3,
            'best_for'   => 'Familias, parejas y escapadas de puente o vacaciones',
            'highlights' => ['Valle del Cocora y Calle Real de Salento', 'Parque del Café y PANACA con entradas gestionadas', 'Termales de Santa Rosa de Cabal o San Vicente', 'Experiencia cafetera auténtica en finca tradicional'],
            'includes'   => ['Opción Aérea o Terrestre saliendo desde tu ciudad', 'Alojamiento en finca hotel o hotel campestre verificado', 'Alimentación según plan + asistencia médica incluida', 'Cuotas sin intereses y acompañamiento de María Cristina'],
            'bf_value'   => 'Eje Cafetero (Aéreo o Terrestre)',
          ],
          [
            'slug'       => 'santander',
            'name'       => 'Santander',
            'region'     => 'Híbrido · Elige Avión o Carretera',
            'mode'       => 'hibrido',
            'badge'      => 'Aéreo o Terrestre',
            'desc'       => 'Cañón del Chicamocha, Barichara pueblo patrimonio y aventura en San Gil. Disponible con tiquetes aéreos o recorrido terrestre.',
            'meta'       => 'Elige Aéreo o Terrestre',
            'slides'     => ['santander-1', 'santander-2', 'santander-3'],
            'headline'   => 'Disfruta Santander: Chicamocha, Barichara y aventura en San Gil',
            'story'      => 'Sobrevuela el imponente Cañón del Chicamocha en teleférico, camina las calles empedradas de Barichara —el pueblo más lindo de Colombia— y vive la aventura de San Gil en avión o por carretera.',
            'scarcity'   => 'El 35% OFF se cierra pronto · Quedan solo 2 cupos para salidas de temporada',
            'spots'      => 2,
            'best_for'   => 'Familias, parejas y amantes de pueblos patrimonio',
            'highlights' => ['Parque Nacional del Chicamocha (PANACHI) y teleférico', 'Barichara y Guane: arquitectura colonial inolvidable', 'San Gil: rafting, parapente o Parque El Gallineral', 'Gastronomía santandereana y hoteles boutique'],
            'includes'   => ['Transporte Aéreo o Terrestre desde tu ciudad más cercana', 'Hoteles seleccionados en San Gil, Barichara o Bucaramanga', 'Desayunos/cenas según plan + asistencia médica', 'Pago flexible en cuotas 0% sin tarjeta obligatoria'],
            'bf_value'   => 'Santander (Aéreo o Terrestre)',
          ],
          [
            'slug'       => 'doradal',
            'name'       => 'Hacienda Nápoles · Doradal',
            'region'     => 'Híbrido · Antioquia y Río Claro',
            'mode'       => 'hibrido',
            'badge'      => 'Aéreo o Terrestre',
            'desc'       => 'Parque Temático Hacienda Nápoles, La Aldea de Doradal ("Santorini Colombiano") y Reserva Río Claro, por aire o tierra.',
            'meta'       => 'Ideal niños y familias',
            'slides'     => ['doradal-1', 'doradal-2', 'doradal-3'],
            'headline'   => 'Disfruta Hacienda Nápoles, Doradal y Reserva Río Claro',
            'story'      => 'El plan favorito de los niños y familias: parques acuáticos y safari en Hacienda Nápoles, fotos espectaculares en La Aldea de Doradal ("Santorini Colombiano") y aguas cristalinas en Río Claro.',
            'scarcity'   => 'Alta demanda familiar · Solo quedan 3 cupos con 35% OFF y pasaporte Safari',
            'spots'      => 3,
            'best_for'   => 'Familias con niños, colegios y grupos',
            'highlights' => ['Parque Temático Hacienda Nápoles y parques acuáticos', 'La Aldea de Doradal ("Santorini Colombiano")', 'Reserva Natural Cañón de Río Claro', 'Clima cálido perfecto para piscina todo el año'],
            'includes'   => ['Salida Aérea o Terrestre desde tu ciudad más cercana', 'Hotel con piscina en Doradal o zona Hacienda Nápoles', 'Pasaportes de ingreso + asistencia médica de viaje', 'Financiación directa a cuotas sin intereses'],
            'bf_value'   => 'Hacienda Nápoles · Doradal (Aéreo o Terrestre)',
          ],
          [
            'slug'       => 'quindiocali',
            'name'       => 'Quindío y Cali',
            'region'     => 'Híbrido · Café y Capital de la Salsa',
            'mode'       => 'hibrido',
            'badge'      => 'Aéreo o Terrestre',
            'desc'       => 'Combina la magia cafetera del Quindío con San Antonio, Cristo Rey, gastronomía y cultura caleña en vuelo o ruta terrestre.',
            'meta'       => 'Elige Aéreo o Terrestre',
            'slides'     => ['quindiocali-1', 'quindiocali-2', 'quindiocali-3'],
            'headline'   => 'Disfruta Quindío y Cali: paisajes cafeteros + sabor de la Salsa',
            'story'      => 'Dos mundos increíbles en un solo viaje: la naturaleza verde del Quindío y el Parque del Café combinados con la alegría de Cali, el barrio San Antonio, Cristo Rey y su deliciosa gastronomía.',
            'scarcity'   => 'Últimos 2 cupos con 35% OFF en ruta combinada Quindío + Cali',
            'spots'      => 2,
            'best_for'   => 'Familias, parejas y grupos culturales',
            'highlights' => ['Parque del Café, Filandia y miradores del Quindío', 'Barrio San Antonio, Boulevard del Río y Cristo Rey en Cali', 'Show de salsa opcional y gastronomía vallecaucana', 'Ruta flexible en avión o transporte terrestre cómodo'],
            'includes'   => ['Transporte Aéreo o Terrestre desde tu ciudad', 'Hoteles verificados en Quindío y Cali', 'Asistencia médica incluida + itinerario optimizado', 'Atención directa de María Cristina sin sobrecostos'],
            'bf_value'   => 'Quindío y Cali (Aéreo o Terrestre)',
          ],
          [
            'slug'       => 'laslajas',
            'name'       => 'Sur de Colombia · Nariño y Las Lajas',
            'region'     => 'Recorrido Personalizado',
            'mode'       => 'terrestre',
            'badge'      => 'Terrestre / Personalizado',
            'desc'       => 'Santuario de Las Lajas, Laguna de la Cocha y paisajes del sur colombiano con itinerario tranquilo adaptado a tu ritmo.',
            'meta'       => '100% personalizado',
            'slides'     => ['laslajas-1', 'laslajas-2', 'laslajas-3'],
            'headline'   => 'Disfruta el Sur de Colombia: Santuario de Las Lajas y La Cocha',
            'story'      => 'Maravíllate ante una de las iglesias más hermosas del mundo sobre el cañón del río Guáitara, navega la mística Laguna de la Cocha y disfruta un recorrido tranquilo diseñado totalmente a tu ritmo.',
            'scarcity'   => 'Recorrido personalizado con 35% OFF · Solo quedan 2 cupos para la próxima salida',
            'spots'      => 2,
            'best_for'   => 'Familias, turismo espiritual, fotógrafos y adultos mayores',
            'highlights' => ['Santuario de Nuestra Señora de Las Lajas e Ipiales', 'Laguna de la Cocha e Isla La Corota en lancha', 'Pasto, artesanías en barniz y miradores andinos', 'Opción de cruzar a Tulcán (Ecuador) en tu ruta'],
            'includes'   => ['Ruta terrestre o combinación aérea a Pasto/Ipiales desde tu ciudad', 'Hoteles confortables + traslados privados seguros', 'Asistencia médica de viaje + itinerario sin afanes', 'Asesoría cercana y cuotas 0% sin tarjeta'],
            'bf_value'   => 'Sur de Colombia · Nariño y Santuario de Las Lajas',
          ],
        ];
        ?>

        <div class="dest-header-row">
          <div>
            <span class="brand-kicker brand-kicker--light">Catálogo Completo de Vacaciones · Fotos 100% Reales</span>
            <h2 class="section-title" style="color:#FFFFFF;">Elige tu Próximo Destino: Aéreo, Terrestre o Híbrido</h2>
            <p class="section-desc" style="color:rgba(255,255,255,0.84);max-width:700px;">
              <strong>Toca cualquier foto real</strong> para desplegar el plan detallado, los cupos disponibles con <strong>35% OFF</strong> y cotizar desde tu ciudad más cercana con cuotas sin intereses ni cuotas de manejo.
            </p>
          </div>
          <div class="dest-origin-bar">
            <label for="dest-origin-select">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 0 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
              <span>¿En qué ciudad estás? (más cercana)</span>
            </label>
            <select id="dest-origin-select" data-origin-sync aria-label="Selecciona tu ciudad más cercana para cotizar">
              <option value="Bogotá D.C.">Bogotá D.C.</option>
              <option value="Madrid / Sabana de Occidente">Madrid / Sabana de Occidente</option>
              <option value="Medellín">Medellín</option>
              <option value="Cali">Cali</option>
              <option value="Barranquilla">Barranquilla</option>
              <option value="Bucaramanga">Bucaramanga</option>
              <option value="Pereira / Eje Cafetero">Pereira / Eje Cafetero</option>
              <option value="Cartagena">Cartagena</option>
              <option value="Santa Marta">Santa Marta</option>
              <option value="Villavicencio">Villavicencio</option>
              <option value="Ibagué">Ibagué</option>
              <option value="Manizales">Manizales</option>
              <option value="Armenia">Armenia</option>
              <option value="Cúcuta">Cúcuta</option>
              <option value="Pasto">Pasto</option>
              <option value="Neiva">Neiva</option>
              <option value="Tunja">Tunja</option>
              <option value="Otra ciudad de Colombia">Otra ciudad de Colombia</option>
            </select>
          </div>
        </div>

        <!-- Interactive Modality Filter Tabs (Accessible role="tablist") -->
        <div class="dest-filter-bar" role="tablist" aria-label="Filtrar destinos por modalidad de viaje">
          <button type="button" class="dest-filter-btn active" role="tab" aria-selected="true" data-dest-filter="all">
            Todos los destinos (15)
          </button>
          <button type="button" class="dest-filter-btn" role="tab" aria-selected="false" data-dest-filter="aereo">
            <?php echo $ico_plane; ?>
            <span>Viajes Aéreos (10)</span>
          </button>
          <button type="button" class="dest-filter-btn" role="tab" aria-selected="false" data-dest-filter="hibrido">
            <?php echo $ico_plane; ?><?php echo $ico_car; ?>
            <span>Híbridos · Aéreo o Terrestre (4)</span>
          </button>
          <button type="button" class="dest-filter-btn" role="tab" aria-selected="false" data-dest-filter="terrestre">
            <?php echo $ico_car; ?>
            <span>Recorrido Personalizado (1)</span>
          </button>
        </div>

        <div class="dest-catalog-grid" id="dest-catalog-grid">
          <?php foreach ( $dest_catalog as $d ) :
            $mode_icons = ( 'aereo' === $d['mode'] )
              ? $ico_plane
              : ( ( 'hibrido' === $d['mode'] ) ? ( $ico_plane . '<span class="mode-plus">+</span>' . $ico_car ) : $ico_car );
          ?>
            <article class="dest-slider-card" data-mode="<?php echo esc_attr( $d['mode'] ); ?>" data-reveal>
              <div class="dslider" data-dslider>
                <div
                  class="dslider-track"
                  data-open-dest="<?php echo esc_attr( $d['slug'] ); ?>"
                  role="button"
                  tabindex="0"
                  aria-label="Toca la foto de <?php echo esc_attr( $d['name'] ); ?> para ver el plan completo, cupos con 35% OFF y cotizar por WhatsApp"
                >
                  <?php foreach ( $d['slides'] as $sidx => $sl ) : ?>
                    <div class="dslider-slide<?php echo 0 === $sidx ? ' is-active' : ''; ?>">
                      <img
                        src="<?php echo esc_url( $img_uri . '/dest/' . $sl . '.webp?v=real2' ); ?>"
                        srcset="<?php echo esc_url( $img_uri . '/dest/' . $sl . '-480w.webp?v=real2' ); ?> 480w, <?php echo esc_url( $img_uri . '/dest/' . $sl . '.webp?v=real2' ); ?> 960w"
                        sizes="(max-width: 768px) 100vw, 400px"
                        alt="<?php echo esc_attr( $d['name'] . ' — fotografía real ' . ( $sidx + 1 ) . ' con MAKITRAVEL' ); ?>"
                        width="960"
                        height="540"
                        loading="lazy"
                        decoding="async"
                      />
                    </div>
                  <?php endforeach; ?>
                  <span class="dslider-tap-hint" aria-hidden="true">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/><path d="M11 8v6M8 11h6"/></svg>
                    Ver plan y cupos
                  </span>
                </div>

                <span class="dslider-mode-tag dslider-mode-tag--<?php echo esc_attr( $d['mode'] ); ?>">
                  <?php echo $mode_icons; ?>
                  <span><?php echo esc_html( $d['badge'] ); ?></span>
                </span>

                <?php if ( count( $d['slides'] ) > 1 ) : ?>
                  <button type="button" class="dslider-arrow dslider-prev" data-ds-prev aria-label="Foto anterior de <?php echo esc_attr( $d['name'] ); ?>">&lsaquo;</button>
                  <button type="button" class="dslider-arrow dslider-next" data-ds-next aria-label="Siguiente foto de <?php echo esc_attr( $d['name'] ); ?>">&rsaquo;</button>
                  <div class="dslider-dots" aria-hidden="true">
                    <?php foreach ( $d['slides'] as $sidx => $sl ) : ?>
                      <button type="button" class="dslider-dot<?php echo 0 === $sidx ? ' is-active' : ''; ?>" data-ds-dot="<?php echo intval( $sidx ); ?>" tabindex="-1"></button>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>

              <div class="dslider-body">
                <span class="dslider-region"><?php echo esc_html( $d['region'] ); ?></span>
                <h3><?php echo esc_html( $d['name'] ); ?></h3>
                <p><?php echo esc_html( $d['desc'] ); ?></p>
                <div class="dslider-scarcity">
                  <span class="dslider-scarcity-dot" aria-hidden="true"></span>
                  <span>Quedan solo <strong><?php echo intval( $d['spots'] ); ?> cupos</strong> con 35% OFF esta semana</span>
                </div>
                <div class="dslider-foot">
                  <span class="dslider-meta"><?php echo esc_html( $d['meta'] ); ?></span>
                  <button type="button" class="btn btn-cyan btn-sm" data-wa-dest="<?php echo esc_attr( $d['name'] . ' (' . $d['badge'] . ')' ); ?>">
                    Cotizar
                  </button>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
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
                    <optgroup label="Viajes Aéreos (Nacionales e Internacionales)">
                      <option value="Punta Cana (Aéreo Todo Incluido)">Punta Cana — Internacional Todo Incluido</option>
                      <option value="San Andrés Islas (Aéreo)">San Andrés Islas — Mar de los 7 Colores</option>
                      <option value="Santa Marta (Aéreo)">Santa Marta — Tayrona y Caribe</option>
                      <option value="Cartagena de Indias (Aéreo)">Cartagena de Indias — Ciudad Amurallada</option>
                      <option value="Tolú y Coveñas (Aéreo)">Tolú y Coveñas — Playas Tranquilas</option>
                      <option value="Cancún (Aéreo Internacional)">Cancún — Riviera Maya</option>
                      <option value="La Guajira (Aéreo)">La Guajira — Cabo de la Vela y Dunas</option>
                      <option value="Curazao (Aéreo Internacional)">Curazao — Caribe Holandés</option>
                      <option value="Panamá (Aéreo Internacional)">Panamá — Canal, Ciudad y Playa</option>
                      <option value="Brasil · Río de Janeiro (Aéreo Internacional)">Brasil — Río de Janeiro y Playas</option>
                    </optgroup>
                    <optgroup label="Híbridos (Elige Aéreo o Terrestre)">
                      <option value="Eje Cafetero (Aéreo o Terrestre)">Eje Cafetero — Aéreo o Terrestre</option>
                      <option value="Santander (Aéreo o Terrestre)">Santander — Chicamocha y Barichara (Aéreo o Terrestre)</option>
                      <option value="Hacienda Nápoles · Doradal (Aéreo o Terrestre)">Hacienda Nápoles · Doradal (Aéreo o Terrestre)</option>
                      <option value="Quindío y Cali (Aéreo o Terrestre)">Quindío y Cali (Aéreo o Terrestre)</option>
                    </optgroup>
                    <optgroup label="Recorrido Personalizado">
                      <option value="Sur de Colombia · Nariño y Santuario de Las Lajas">Sur de Colombia — Nariño y Las Lajas</option>
                      <option value="Otro destino nacional o internacional">Otro destino a la medida</option>
                    </optgroup>
                  </select>
                </div>
              </div>

              <div class="field">
                <label for="bf-origin">¿En qué ciudad estás? (ciudad más cercana de salida)</label>
                <select id="bf-origin" data-origin-sync>
                  <option value="Bogotá D.C.">Bogotá D.C.</option>
                  <option value="Madrid / Sabana de Occidente">Madrid / Sabana de Occidente</option>
                  <option value="Medellín">Medellín</option>
                  <option value="Cali">Cali</option>
                  <option value="Barranquilla">Barranquilla</option>
                  <option value="Bucaramanga">Bucaramanga</option>
                  <option value="Pereira / Eje Cafetero">Pereira / Eje Cafetero</option>
                  <option value="Cartagena">Cartagena</option>
                  <option value="Santa Marta">Santa Marta</option>
                  <option value="Villavicencio">Villavicencio</option>
                  <option value="Ibagué">Ibagué</option>
                  <option value="Manizales">Manizales</option>
                  <option value="Armenia">Armenia</option>
                  <option value="Cúcuta">Cúcuta</option>
                  <option value="Pasto">Pasto</option>
                  <option value="Neiva">Neiva</option>
                  <option value="Tunja">Tunja</option>
                  <option value="Otra ciudad de Colombia">Otra ciudad de Colombia</option>
                </select>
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

    <!-- POPUP INTERACTIVO DE DESTINO (SE ABRE SOLO AL TOCAR UNA FOTO DEL CATÁLOGO) -->
    <div id="maki-dest-modal" class="mdm-backdrop" role="dialog" aria-modal="true" aria-labelledby="mdm-title" hidden>
      <div class="mdm-dialog" role="document">
        <button type="button" class="mdm-close" id="mdm-close" aria-label="Cerrar ventana de destino">&times;</button>

        <div class="mdm-layout">
          <!-- Columna Visual: Fotografía Real HD + Miniaturas -->
          <div class="mdm-media">
            <div class="mdm-stage">
              <img id="mdm-main-img" src="" alt="" width="960" height="540" decoding="async" />
              <span class="mdm-badge" id="mdm-badge">Aéreo</span>
            </div>
            <div class="mdm-thumbs" id="mdm-thumbs" aria-label="Galería de fotos reales del destino"></div>
            <div class="mdm-trust-strip">
              <span>✓ 35% OFF Reserva Anticipada</span>
              <span>✓ Cuotas 0% Interés ni Manejo</span>
              <span>✓ Sin Tarjeta Obligatoria</span>
              <span>✓ Asesoría Directa María Cristina</span>
            </div>
          </div>

          <!-- Columna Conversión: Historia + Gatillos + Ciudad Más Cercana + CTA WhatsApp -->
          <div class="mdm-content">
            <div class="mdm-scarcity-bar" id="mdm-scarcity">
              <span class="mdm-pulse" aria-hidden="true"></span>
              <span id="mdm-scarcity-text">El 35% OFF por reserva anticipada se agota · Quedan solo 2 cupos esta semana</span>
            </div>

            <span class="mdm-region" id="mdm-region"></span>
            <h3 class="mdm-title" id="mdm-title">Disfruta un viaje inolvidable</h3>
            <p class="mdm-story" id="mdm-story"></p>

            <div class="mdm-lists">
              <div class="mdm-list-card">
                <h4>Lo que vas a vivir</h4>
                <ul id="mdm-highlights"></ul>
              </div>
              <div class="mdm-list-card">
                <h4>Incluido en tu cotización</h4>
                <ul id="mdm-includes"></ul>
              </div>
            </div>

            <div class="mdm-quote-box">
              <div class="mdm-quote-head">
                <strong>Personaliza tu cotización ahora</strong>
                <span>Te respondemos en minutos por WhatsApp</span>
              </div>

              <div class="mdm-form-grid">
                <div class="mdm-field">
                  <label for="mdm-origin">¿En qué ciudad estás? (más cercana)</label>
                  <select id="mdm-origin" data-origin-sync>
                    <option value="Bogotá D.C.">Bogotá D.C.</option>
                    <option value="Madrid / Sabana de Occidente">Madrid / Sabana de Occidente</option>
                    <option value="Medellín">Medellín</option>
                    <option value="Cali">Cali</option>
                    <option value="Barranquilla">Barranquilla</option>
                    <option value="Bucaramanga">Bucaramanga</option>
                    <option value="Pereira / Eje Cafetero">Pereira / Eje Cafetero</option>
                    <option value="Cartagena">Cartagena</option>
                    <option value="Santa Marta">Santa Marta</option>
                    <option value="Villavicencio">Villavicencio</option>
                    <option value="Ibagué">Ibagué</option>
                    <option value="Manizales">Manizales</option>
                    <option value="Armenia">Armenia</option>
                    <option value="Cúcuta">Cúcuta</option>
                    <option value="Pasto">Pasto</option>
                    <option value="Neiva">Neiva</option>
                    <option value="Tunja">Tunja</option>
                    <option value="Otra ciudad de Colombia">Otra ciudad de Colombia</option>
                  </select>
                </div>

                <div class="mdm-field">
                  <label for="mdm-people">¿Cuántos viajan?</label>
                  <select id="mdm-people">
                    <option value="1 persona">1 persona</option>
                    <option value="2 personas (Pareja)" selected>2 personas (Pareja)</option>
                    <option value="3 a 5 personas (Familia)">3 a 5 personas (Familia)</option>
                    <option value="Grupo (6+ personas)">Grupo (6+ personas)</option>
                  </select>
                </div>
              </div>

              <div class="mdm-field" id="mdm-origin-custom-wrap" hidden>
                <label for="mdm-origin-custom">Escribe tu ciudad o municipio más cercano</label>
                <input type="text" id="mdm-origin-custom" placeholder="Ej: Tunja, Facatativá, Sogamoso, Palmira..." />
              </div>

              <div class="mdm-field" id="mdm-mode-wrap" hidden>
                <label for="mdm-mode-select">¿Cómo prefieres viajar? (Destino Híbrido)</label>
                <select id="mdm-mode-select">
                  <option value="Aéreo (Avión)">En Avión (Aéreo)</option>
                  <option value="Terrestre (Carretera)">Por Carretera (Terrestre)</option>
                  <option value="Aéreo o Terrestre (cotizar ambas opciones)">Cotizar ambas opciones (Aéreo y Terrestre)</option>
                </select>
              </div>

              <p class="mdm-wa-preview" id="mdm-wa-preview"></p>

              <div class="mdm-actions">
                <a id="mdm-wa-cta" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-wa btn-lg mdm-wa-btn">
                  Asegurar mi Cupo 35% OFF por WhatsApp
                </a>
                <button type="button" id="mdm-goto-form" class="btn btn-outline btn-sm mdm-sec-btn">
                  Elegir fechas exactas en Agenda
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script type="application/json" id="maki-dest-data"><?php
      echo wp_json_encode( [
        'imgBase' => $img_uri . '/dest/',
        'ver'     => 'real2',
        'items'   => $dest_catalog,
      ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
    ?></script>

</main>
<?php get_footer(); ?>
