<?php
/**
 * MAKITRAVEL — Front Page Template
 *
 * @package MAKITRAVEL_Starter
 */
get_header();

$img_uri        = MAKI_THEME_URI . '/assets/img';
$section_flyers = function_exists( 'maki_get_section_flyers' ) ? maki_get_section_flyers() : [];
$cur_year       = (int) date( 'Y' );
$next_year      = $cur_year + 1;

// Helper for compact 5-star SVG (Accessibility 100: role="img", single SVG node)
$five_stars_svg = '<span class="bgr-stars-svg" role="img" aria-label="Calificación 5 de 5 estrellas"><svg width="92" height="16" viewBox="0 0 92 16" fill="#F59E0B" aria-hidden="true"><path d="M8 0l2.4 4.9 5.4.8-3.9 3.8.9 5.4L8 12.3 3.2 14.9l.9-5.4L.2 5.7l5.4-.8L8 0zm19 0l2.4 4.9 5.4.8-3.9 3.8.9 5.4-4.8-2.6-4.8 2.6.9-5.4-3.9-3.8 5.4-.8L27 0zm19 0l2.4 4.9 5.4.8-3.9 3.8.9 5.4-4.8-2.6-4.8 2.6.9-5.4-3.9-3.8 5.4-.8L46 0zm19 0l2.4 4.9 5.4.8-3.9 3.8.9 5.4-4.8-2.6-4.8 2.6.9-5.4-3.9-3.8 5.4-.8L65 0zm19 0l2.4 4.9 5.4.8-3.9 3.8.9 5.4-4.8-2.6-4.8 2.6.9-5.4-3.9-3.8 5.4-.8L84 0z"/></svg></span>';
?>
<main id="main-content">

<!-- ======================================================================
     1. HERO — BRIGHT FULL-BLEED ROUNDED CANVAS + PRACTICAL QUICK PLANNER
     ====================================================================== -->
<section class="hero-outer" id="inicio">
	<div class="container">
		<div class="hero-card">
			<div class="hero-bg">
				<?php echo maki_img( 'hero-real', 'Viaja con seguridad y confianza con MAKITRAVEL desde Colombia', 1600, 900, '', true, '(max-width: 768px) 100vw, 1220px' ); ?>
			</div>

			<div class="hero-grid">
				<div class="hero-copy">
					<span class="brand-kicker brand-kicker--light">Seguridad y Confianza al Viajar · +20 Años</span>
					<h1>Tu próximo gran destino, planeado con <span>respaldo humano</span></h1>
					<p class="hero-lead">
						¿Quieres viajar pero desconoces la forma de hacerlo? Con <strong>MAKITRAVEL</strong> puedes <strong>reservar con un 35% de descuento y pagarlo a cuotas sin intereses ni cuotas de manejo</strong>, con acompañamiento real antes, durante y después de tu viaje.
					</p>
					<div class="hero-actions">
						<a class="btn btn-cyan btn-lg" href="#cotizar">
							Reservar con 35% OFF
							<?php echo sc_fa_svg( 'fa-solid fa-arrow-right', 'width:15px;height:15px;', 'btn-arrow' ); ?>
						</a>
						<a class="btn btn-outline-light btn-lg" href="#destinos">
							Explorar Destinos
						</a>
					</div>
				</div>

				<!-- Floating Quick Planner with Practical Calendar Presets -->
				<div class="hero-planner">
					<div class="planner-tabs" role="tablist" aria-label="Tipo de viaje">
						<button type="button" class="planner-tab active" role="tab" aria-selected="true" data-mode="Todo Incluido">Todo Incluido</button>
						<button type="button" class="planner-tab" role="tab" aria-selected="false" data-mode="Aéreo">Aéreo</button>
						<button type="button" class="planner-tab" role="tab" aria-selected="false" data-mode="Terrestre">Terrestre</button>
					</div>

					<form id="quick-planner-form" class="planner-form">
						<div class="pf-field">
							<label for="qp-dest">¿Hacia dónde quieres viajar?</label>
							<select id="qp-dest" name="dest">
								<option value="Punta Cana (Internacional Todo Incluido)">Punta Cana — Internacional Todo Incluido</option>
								<option value="San Andrés (Nacional Aéreo)">San Andrés Islas — Nacional Aéreo</option>
								<option value="Eje Cafetero (Terrestre)">Eje Cafetero — Recorrido Terrestre</option>
								<option value="Santander (Terrestre)">Santander — Recorrido Terrestre</option>
								<option value="Sur de Colombia · Nariño y Las Lajas">Sur de Colombia — Nariño y Las Lajas</option>
								<option value="Otro destino nacional o internacional">Otro destino nacional o internacional</option>
							</select>
						</div>

						<div class="pf-field">
							<span class="pf-label-row">
								<label for="qp-start">Elige rápido tu temporada (máx. 2 años)</label>
							</span>
							<div class="cal-presets" data-cal-preset-group="qp">
								<button type="button" class="cal-preset-btn" data-preset="next-month">Próximo mes</button>
								<button type="button" class="cal-preset-btn" data-preset="3-months">En 3 meses</button>
								<button type="button" class="cal-preset-btn" data-preset="mid-year">Mitad de año</button>
								<button type="button" class="cal-preset-btn" data-preset="end-year">Fin de año</button>
								<button type="button" class="cal-preset-btn" data-preset="next-year"><?php echo intval( $next_year ); ?></button>
							</div>
						</div>

						<div class="pf-row-2">
							<div class="pf-field">
								<label for="qp-start">Fecha de ida</label>
								<input type="date" id="qp-start" name="start" required />
							</div>
							<div class="pf-field">
								<label for="qp-end">Fecha de regreso</label>
								<input type="date" id="qp-end" name="end" required />
							</div>
						</div>

						<div class="pf-row-2">
							<div class="pf-field">
								<label for="qp-people">Viajeros</label>
								<select id="qp-people" name="people">
									<option value="2 personas (Pareja)">2 personas (Pareja)</option>
									<option value="1 persona">1 persona</option>
									<option value="3 a 4 personas (Familia)">3 a 4 personas (Familia)</option>
									<option value="5 o más personas (Grupo)">5 o más personas (Grupo)</option>
								</select>
							</div>
							<div class="pf-field">
								<span class="pf-mini-label">Beneficio activo</span>
								<div class="pf-promo-tag">35% OFF · Cuotas 0%</div>
							</div>
						</div>

						<button type="submit" class="btn btn-wa planner-submit">
							<?php echo sc_fa_svg( 'fa-brands fa-whatsapp', 'width:18px;height:18px;' ); ?>
							Cotizar Gratis por WhatsApp
						</button>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ======================================================================
     2. FINANCING HIGHLIGHT — 35% OFF + CUOTAS SIN INTERESES NI MANEJO
     ====================================================================== -->
<section class="promo35-sec" id="financiacion">
	<div class="container">
		<div class="promo35-card">
			<div class="promo35-left">
				<span class="brand-kicker">Facilidades reales para viajar sin endeudarte</span>
				<h2>¿Quieres viajar pero desconoces la forma de hacerlo?</h2>
				<p>
					No necesitas tener todo el dinero hoy ni complicarte con bancos. En <strong>MAKITRAVEL</strong> te guiamos paso a paso desde cero: <strong>reserva hoy tu viaje con un 35% de descuento y págalo a cuotas sin intereses ni cuotas de manejo</strong>.
				</p>
				<div class="promo35-steps">
					<div class="p35-step">
						<span class="p35-num">01</span>
						<div>
							<strong>Consulta Gratuita</strong>
							<span>Cuéntanos tu destino soñado y tu presupuesto real.</span>
						</div>
					</div>
					<div class="p35-step">
						<span class="p35-num">02</span>
						<div>
							<strong>Reserva con 35% OFF</strong>
							<span>Congelas tarifa y cupos con respaldo oficial de agencia.</span>
						</div>
					</div>
					<div class="p35-step">
						<span class="p35-num">03</span>
						<div>
							<strong>Cuotas sin intereses</strong>
							<span>0% interés y 0 cuotas de manejo hasta la fecha de tu viaje.</span>
						</div>
					</div>
				</div>
			</div>
			<div class="promo35-right">
				<div class="promo35-stat-box">
					<span class="p35-big">35%</span>
					<span class="p35-label">DE DESCUENTO AL RESERVAR</span>
					<div class="p35-divider"></div>
					<ul class="p35-list">
						<li><?php echo sc_fa_svg( 'fa-solid fa-check', 'width:15px;height:15px;color:#14EFFF;' ); ?> Cuotas sin intereses (0%)</li>
						<li><?php echo sc_fa_svg( 'fa-solid fa-check', 'width:15px;height:15px;color:#14EFFF;' ); ?> Sin cuotas de manejo</li>
						<li><?php echo sc_fa_svg( 'fa-solid fa-check', 'width:15px;height:15px;color:#14EFFF;' ); ?> Pagos por Nequi, Daviplata, transferencia o tarjeta</li>
						<li><?php echo sc_fa_svg( 'fa-solid fa-check', 'width:15px;height:15px;color:#14EFFF;' ); ?> Acompañamiento humano antes, durante y después</li>
					</ul>
					<a class="btn btn-cyan promo35-cta" href="https://wa.me/573114941373?text=<?php echo rawurlencode( 'Hola María Cristina (MAKITRAVEL), quiero saber cómo reservar mi viaje con el 35% de descuento y pagarlo a cuotas sin intereses ni cuotas de manejo.' ); ?>" target="_blank" rel="noopener noreferrer" data-track-wa="promo-35">
						Quiero reservar con 35% OFF
						<?php echo sc_fa_svg( 'fa-solid fa-arrow-right', 'width:14px;height:14px;', 'btn-arrow' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ======================================================================
     3. EDITORIAL TRUST STATEMENT + CYAN STATS BAR
     ====================================================================== -->
<section class="editorial-sec">
	<div class="container">
		<div class="editorial-top">
			<span class="brand-kicker">Más que vender tiquetes, cuidamos tu tranquilidad</span>
			<h2 class="editorial-headline">
				Viajar con calma empieza por tener a alguien real que te respalda en cada escala, hotel y recorrido.
			</h2>
		</div>

		<div class="trust-showcase">
			<div class="trust-photo">
				<?php echo maki_img( 'dest-puntacana', 'Playas cristalinas de Punta Cana con respaldo MAKITRAVEL', 1200, 675 ); ?>
			</div>
			<div class="trust-stats-bar">
				<div class="tstat">
					<strong>+20 años</strong>
					<span>De trayectoria real en viajes seguros</span>
				</div>
				<div class="tstat">
					<strong>35% OFF</strong>
					<span>Al reservar + cuotas sin intereses</span>
				</div>
				<div class="tstat">
					<strong>100% Online</strong>
					<span>Atención ágil para toda Colombia</span>
				</div>
				<div class="tstat">
					<strong>360° Real</strong>
					<span>Antes, durante y después del viaje</span>
				</div>
			</div>
		</div>
	</div>
	<?php echo brand_render_divider( 'curved-layered', '#041E30', 'bottom', '#14EFFF', 76 ); ?>
</section>

<!-- ======================================================================
     4. DESTINATIONS SHOWCASE (DEEP NAVY)
     ====================================================================== -->
<section class="destinations-sec" id="destinos">
	<div class="container">
		<div class="sec-head sec-head--light">
			<div>
				<span class="brand-kicker brand-kicker--light">Catálogo de Experiencias</span>
				<h2>Destinos Nacionales e Internacionales</h2>
			</div>
			<p>Cada paquete se diseña a tu medida con transparencia total: sabes exactamente qué vuelos, hotel, equipaje y asistencia médica incluye tu cotización.</p>
		</div>

		<div class="dest-grid">
			<!-- Punta Cana -->
			<article class="dest-card dest-card--wide">
				<div class="dest-media">
					<?php echo maki_img( 'dest-puntacana', 'Punta Cana Todo Incluido desde Colombia con MAKITRAVEL', 1200, 675 ); ?>
					<span class="dest-tag">Internacional · Todo Incluido</span>
				</div>
				<div class="dest-body">
					<h3>Punta Cana</h3>
					<p>Resorts todo incluido frente al mar turquesa, tiquetes ida y vuelta, traslados seguros, alimentación ilimitada y asesoría de migración y equipaje.</p>
					<div class="dest-foot">
						<span class="dest-meta">Reserva con 35% OFF · Cuotas 0%</span>
						<button type="button" class="btn btn-cyan btn-sm" data-wa-dest="Punta Cana (Internacional Todo Incluido)">
							Cotizar
							<?php echo sc_fa_svg( 'fa-solid fa-arrow-right', 'width:12px;height:12px;', 'btn-arrow' ); ?>
						</button>
					</div>
				</div>
			</article>

			<!-- San Andrés -->
			<article class="dest-card">
				<div class="dest-media">
					<?php echo maki_img( 'dest-sanandres', 'San Andrés Islas mar de los siete colores con MAKITRAVEL', 1200, 675 ); ?>
					<span class="dest-tag">Nacional · Aéreo</span>
				</div>
				<div class="dest-body">
					<h3>San Andrés Islas</h3>
					<p>El mar de los siete colores con vuelos confirmados, hoteles verificados, tarjeta de turismo explicada y tours opcionales a Johnny Cay y Acuario.</p>
					<div class="dest-foot">
						<span class="dest-meta">Asistencia médica incluida</span>
						<button type="button" class="btn btn-cyan btn-sm" data-wa-dest="San Andrés Islas (Nacional Aéreo)">
							Cotizar
							<?php echo sc_fa_svg( 'fa-solid fa-arrow-right', 'width:12px;height:12px;', 'btn-arrow' ); ?>
						</button>
					</div>
				</div>
			</article>

			<!-- Eje Cafetero -->
			<article class="dest-card">
				<div class="dest-media">
					<?php echo maki_img( 'dest-eje-cafetero', 'Eje Cafetero recorrido terrestre Valle del Cocora y Salento', 1200, 675 ); ?>
					<span class="dest-tag">Terrestre · Naturaleza</span>
				</div>
				<div class="dest-body">
					<h3>Eje Cafetero Terrestre</h3>
					<p>Salento, Valle del Cocora, fincas cafeteras auténticas, termales y parques temáticos en transporte turístico cómodo y seguro.</p>
					<div class="dest-foot">
						<span class="dest-meta">Ideal familias y parejas</span>
						<button type="button" class="btn btn-cyan btn-sm" data-wa-dest="Eje Cafetero (Recorrido Terrestre)">
							Cotizar
							<?php echo sc_fa_svg( 'fa-solid fa-arrow-right', 'width:12px;height:12px;', 'btn-arrow' ); ?>
						</button>
					</div>
				</div>
			</article>

			<!-- Santander -->
			<article class="dest-card">
				<div class="dest-media">
					<?php echo maki_img( 'dest-santander', 'Santander terrestre Cañón del Chicamocha y Barichara', 1200, 675 ); ?>
					<span class="dest-tag">Terrestre · Aventura y Cultura</span>
				</div>
				<div class="dest-body">
					<h3>Santander Terrestre</h3>
					<p>Cañón del Chicamocha, Barichara, San Gil y pueblos patrimonio con alojamiento seleccionado y acompañamiento de principio a fin.</p>
					<div class="dest-foot">
						<span class="dest-meta">Recorrido organizado</span>
						<button type="button" class="btn btn-cyan btn-sm" data-wa-dest="Santander (Recorrido Terrestre)">
							Cotizar
							<?php echo sc_fa_svg( 'fa-solid fa-arrow-right', 'width:12px;height:12px;', 'btn-arrow' ); ?>
						</button>
					</div>
				</div>
			</article>

			<!-- Sur de Colombia / Las Lajas -->
			<article class="dest-card">
				<div class="dest-media">
					<?php echo maki_img( 'dest-las-lajas', 'Santuario de Las Lajas Nariño Sur de Colombia recorrido personalizado', 1200, 675 ); ?>
					<span class="dest-tag">Recorrido Personalizado</span>
				</div>
				<div class="dest-body">
					<h3>Sur de Colombia · Nariño y Las Lajas</h3>
					<p>Visita al imponente Santuario de Las Lajas, Laguna de la Cocha y paisajes del sur colombiano con itinerario personalizado a tu ritmo.</p>
					<div class="dest-foot">
						<span class="dest-meta">100% personalizado</span>
						<button type="button" class="btn btn-cyan btn-sm" data-wa-dest="Sur de Colombia · Nariño y Santuario de Las Lajas">
							Cotizar
							<?php echo sc_fa_svg( 'fa-solid fa-arrow-right', 'width:12px;height:12px;', 'btn-arrow' ); ?>
						</button>
					</div>
				</div>
			</article>
		</div>
	</div>
	<?php echo brand_render_divider( 'wave-dual', '#F6FAFB', 'bottom', '#14EFFF', 74 ); ?>
</section>

<!-- ======================================================================
     5. DYNAMIC PROMO FLYERS SECTION (MANAGED FROM WP-ADMIN)
     ====================================================================== -->
<section class="flyers-sec" id="ofertas">
	<div class="container">
		<div class="sec-head">
			<div>
				<span class="brand-kicker">Ofertas y Promociones Vigentes</span>
				<h2>Flyers y Descuentos Activos de Temporada</h2>
			</div>
			<p>Aprovecha nuestras tarifas preferenciales actualizadas directamente por María Cristina. Toca cualquier flyer para cotizar al instante por WhatsApp.</p>
		</div>

		<div class="flyers-grid">
			<?php if ( ! empty( $section_flyers ) ) : ?>
				<?php foreach ( $section_flyers as $flyer ) : ?>
					<article class="flyer-card">
						<a
							href="https://wa.me/573114941373?text=<?php echo rawurlencode( $flyer['wa_text'] ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							class="flyer-card-link"
							data-track-flyer="<?php echo esc_attr( $flyer['id'] ); ?>"
						>
							<div class="flyer-card-img">
								<img src="<?php echo esc_url( $flyer['image'] ); ?>" alt="<?php echo esc_attr( $flyer['title'] ); ?>" loading="lazy" decoding="async" />
							</div>
							<div class="flyer-card-bar">
								<span><?php echo esc_html( $flyer['title'] ); ?></span>
								<span class="btn btn-wa btn-sm">
									<?php echo sc_fa_svg( 'fa-brands fa-whatsapp', 'width:14px;height:14px;' ); ?>
									<?php echo esc_html( $flyer['cta'] ?: 'Cotizar oferta' ); ?>
								</span>
							</div>
						</a>
					</article>
				<?php endforeach; ?>
			<?php else : ?>
				<article class="flyer-card">
					<a
						href="https://wa.me/573114941373?text=<?php echo rawurlencode( 'Hola María Cristina (MAKITRAVEL), quiero aprovechar la promoción de reserva con 35% OFF y cuotas sin intereses.' ); ?>"
						target="_blank"
						rel="noopener noreferrer"
						class="flyer-card-link"
						data-track-wa="flyer-default"
					>
						<div class="flyer-card-img">
							<img src="<?php echo esc_url( $img_uri . '/flyer-promo-35.webp' ); ?>" alt="Promoción MAKITRAVEL: Reserva con 35% OFF y cuotas sin intereses ni cuotas de manejo" width="1080" height="810" loading="lazy" decoding="async" />
						</div>
						<div class="flyer-card-bar">
							<span>Reserva con 35% OFF · Cuotas sin intereses ni manejo</span>
							<span class="btn btn-wa btn-sm">
								<?php echo sc_fa_svg( 'fa-brands fa-whatsapp', 'width:14px;height:14px;' ); ?>
								Cotizar oferta
							</span>
						</div>
					</a>
				</article>
			<?php endif; ?>
		</div>
	</div>
	<?php echo brand_render_divider( 'slant-rounded', '#ffffff', 'bottom', '#DCECEF', 66 ); ?>
</section>

<!-- ======================================================================
     6. INTERACTIVE TRAVEL TIPS + LIVE TRAVELER CHECKLIST
     ====================================================================== -->
<section class="tips-sec" id="tips">
	<div class="container">
		<div class="sec-head">
			<div>
				<span class="brand-kicker">Valor Agregado MAKITRAVEL</span>
				<h2>Tips Clave para Elegir y Disfrutar tu Viaje Sin Sorpresas</h2>
			</div>
			<p>Con más de 20 años asesorando viajeros, reunimos lo que realmente marca la diferencia antes de reservar, al empacar y durante el recorrido.</p>
		</div>

		<div class="tips-tabs" role="tablist" aria-label="Etapas del viaje">
			<button type="button" class="tip-tab active" role="tab" aria-selected="true" data-tip-tab="elegir">01 · Antes de elegir</button>
			<button type="button" class="tip-tab" role="tab" aria-selected="false" data-tip-tab="salir">02 · Antes de salir</button>
			<button type="button" class="tip-tab" role="tab" aria-selected="false" data-tip-tab="durante">03 · Durante el viaje</button>
		</div>

		<div class="tips-pane active" id="tips-elegir" role="tabpanel">
			<div class="tips-grid">
				<article class="tip-card">
					<span class="tip-num">01</span>
					<h3>Compara el valor total, no solo el tiquete</h3>
					<p>Un vuelo barato suele excluir equipaje de 10 kg o 20 kg, traslados y asistencia médica. En MAKITRAVEL te mostramos todo desglosado desde el primer día.</p>
				</article>
				<article class="tip-card">
					<span class="tip-num">02</span>
					<h3>Aprovecha la reserva con 35% OFF y cuotas 0%</h3>
					<p>Reservar con anticipación de 3 a 8 meses asegura mejores hoteles y tarifas aéreas, permitiéndote pagar cómodamente sin intereses ni cuotas de manejo.</p>
				</article>
				<article class="tip-card">
					<span class="tip-num">03</span>
					<h3>Verifica temporada climática y festivos</h3>
					<p>Elegir la semana correcta en Punta Cana, San Andrés o el Eje Cafetero puede ahorrarte hasta un 30% y darte clima despejado sin aglomeraciones.</p>
				</article>
			</div>
		</div>

		<div class="tips-pane" id="tips-salir" role="tabpanel">
			<div class="tips-grid">
				<article class="tip-card">
					<span class="tip-num">04</span>
					<h3>Revisa vigencia de pasaporte y permisos</h3>
					<p>Para viajes internacionales tu pasaporte debe tener mínimo 6 meses de vigencia. Si viajas con menores, preparamos juntos el checklist de permisos notariales.</p>
				</article>
				<article class="tip-card">
					<span class="tip-num">05</span>
					<h3>Empaca inteligente: 10 kg vs. 20 kg</h3>
					<p>Para escapadas de 3–4 días basta maleta de cabina (10 kg). Para resorts o compras familiares, añade la maleta de 20 kg desde la cotización para pagar menos que en aeropuerto.</p>
				</article>
				<article class="tip-card">
					<span class="tip-num">06</span>
					<h3>Lleva tu asistencia médica activa</h3>
					<p>Una urgencia médica en el exterior puede costar millones. Confirmamos tu póliza activa antes del embarque con canales de atención 24 horas.</p>
				</article>
			</div>
		</div>

		<div class="tips-pane" id="tips-durante" role="tabpanel">
			<div class="tips-grid">
				<article class="tip-card">
					<span class="tip-num">07</span>
					<h3>Check-in y vouchers siempre a la mano</h3>
					<p>Te enviamos tus reservas organizadas en PDF y te recordamos el horario exacto del check-in para evitar cargos extra en aeropuerto.</p>
				</article>
				<article class="tip-card">
					<span class="tip-num">08</span>
					<h3>Respaldo humano ante cambios de vuelo</h3>
					<p>Si una aerolínea reprograma un vuelo o necesitas ajustar un traslado, nos escribes directo por WhatsApp y te ayudamos a resolverlo sin quedarte solo en un call center.</p>
				</article>
				<article class="tip-card">
					<span class="tip-num">09</span>
					<h3>Tours verificados y seguros</h3>
					<p>Solo recomendamos operadores turísticos formales y verificados para que disfrutes cada excursión con total tranquilidad para tu familia.</p>
				</article>
			</div>
		</div>

		<!-- Live Traveler Readiness Checklist -->
		<div class="checklist-box">
			<div class="checklist-head">
				<div>
					<span class="brand-kicker">Herramienta Interactiva</span>
					<h3>Checklist del Viajero: ¿Qué tan listo estás hoy?</h3>
				</div>
				<div class="checklist-meter">
					<span id="readiness-pct">20% listo</span>
					<div class="meter-track"><div class="meter-fill" id="readiness-fill" style="width:20%"></div></div>
				</div>
			</div>
			<div class="checklist-grid">
				<label class="check-opt checked"><input type="checkbox" data-readiness-check data-label="Destino elegido" checked /> <span>Ya tengo destino en mente</span></label>
				<label class="check-opt"><input type="checkbox" data-readiness-check data-label="Fechas aproximadas" /> <span>Tengo fechas aproximadas</span></label>
				<label class="check-opt"><input type="checkbox" data-readiness-check data-label="Documentos vigentes" /> <span>Documentos / pasaporte al día</span></label>
				<label class="check-opt"><input type="checkbox" data-readiness-check data-label="Tipo de equipaje" /> <span>Sé si llevo 10 kg o 20 kg</span></label>
				<label class="check-opt"><input type="checkbox" data-readiness-check data-label="Plan de cuotas sin intereses" /> <span>Quiero reservar con 35% OFF y cuotas 0%</span></label>
			</div>
			<div class="checklist-foot">
				<p>Marca lo que ya tienes y envíalo a WhatsApp: te ayudamos gratis con lo que te falte.</p>
				<button type="button" class="btn btn-wa" id="btn-checklist-wa">
					<?php echo sc_fa_svg( 'fa-brands fa-whatsapp', 'width:17px;height:17px;' ); ?>
					Enviar mi Checklist y Recibir Asesoría Gratis
				</button>
			</div>
		</div>
	</div>
	<?php echo brand_render_divider( 'arch-soft', '#F6FAFB', 'bottom', '#14EFFF', 66 ); ?>
</section>

<!-- ======================================================================
     7. FOUNDER STORY (MARÍA CRISTINA — ZERO LAST NAMES) + PAYMENT METHODS
     ====================================================================== -->
<section class="founder-sec" id="nosotros">
	<div class="container">
		<div class="founder-grid">
			<div class="founder-media">
				<img src="<?php echo esc_url( $img_uri . '/maria-cristina.webp' ); ?>" alt="María Cristina, fundadora y asesora principal de MAKITRAVEL" width="600" height="720" loading="lazy" decoding="async" />
				<div class="founder-exp-tag">
					<strong>+20 años</strong>
					<span>Acompañando viajeros seguros</span>
				</div>
			</div>
			<div class="founder-copy">
				<span class="brand-kicker">Historia y Respaldo Humano</span>
				<h2>Hola, soy María Cristina: te acompaño antes, durante y después de tu viaje</h2>
				<p>
					Durante más de 20 años he ayudado a familias, parejas y grupos en toda Colombia a cumplir su sueño de viajar sin miedos ni letras pequeñas. Sé que muchas personas quieren viajar pero no saben por dónde empezar o temen cometer errores al comprar por internet.
				</p>
				<p>
					En <strong>MAKITRAVEL</strong> trabajamos 100% online desde Madrid, Cundinamarca para todo el país, con atención directa y cercana: te explicamos todo en español claro, reservas con el <strong>35% de descuento y cuotas sin intereses ni cuotas de manejo</strong>, y cuentas conmigo en WhatsApp de principio a fin.
				</p>

				<div class="pay-strip">
					<span class="pay-strip-title">Medios de pago seguros y flexibles:</span>
					<div class="pay-items">
						<span><?php echo sc_fa_svg( 'fa-solid fa-credit-card', 'width:15px;height:15px;color:#007A8C;' ); ?> Tarjetas Crédito / Débito</span>
						<span><?php echo sc_fa_svg( 'fa-solid fa-building-columns', 'width:15px;height:15px;color:#007A8C;' ); ?> Transferencia Bancaria</span>
						<span><?php echo sc_fa_svg( 'fa-solid fa-mobile-screen-button', 'width:15px;height:15px;color:#007A8C;' ); ?> Nequi y Daviplata</span>
						<span><?php echo sc_fa_svg( 'fa-solid fa-percent', 'width:15px;height:15px;color:#007A8C;' ); ?> Cuotas 0% interés</span>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php echo brand_render_divider( 'curve-asymmetric', '#ffffff', 'bottom', '#DCECEF', 64 ); ?>
</section>

<!-- ======================================================================
     8. PREMIUM COMPARISON TABLE (MAKITRAVEL VS PORTALES AUTOMÁTICOS)
     ====================================================================== -->
<section class="compare-sec" id="comparativa">
	<div class="container">
		<div class="sec-head">
			<div>
				<span class="brand-kicker">Por qué elegirnos</span>
				<h2>MAKITRAVEL vs. Comprar solo en portales automáticos</h2>
			</div>
			<p>La diferencia entre quedarte con un número de ticket en un call center o viajar respaldado por una asesora experta.</p>
		</div>

		<div class="compare-table-wrap">
			<table class="compare-table">
				<thead>
					<tr>
						<th scope="col">Criterio clave de tu viaje</th>
						<th scope="col" class="col-maki">MAKITRAVEL (Asesoría Real)</th>
						<th scope="col">Portales Automáticos</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><strong>Reserva con 35% OFF y cuotas sin intereses ni manejo</strong></td>
						<td class="col-maki">Sí, plan de pagos claro sin intereses</td>
						<td>Pago total inmediato o intereses altos</td>
					</tr>
					<tr>
						<td><strong>Acompañamiento antes, durante y después</strong></td>
						<td class="col-maki">Directo por WhatsApp con María Cristina</td>
						<td>Bots o espera larga en call center</td>
					</tr>
					<tr>
						<td><strong>Claridad en equipaje (10 kg / 20 kg) y asistencia médica</strong></td>
						<td class="col-maki">Detallado desde la cotización inicial</td>
						<td>Cargos sorpresa en el último paso</td>
					</tr>
					<tr>
						<td><strong>Consulta previa personalizada</strong></td>
						<td class="col-maki">100% Gratuita y adaptada a tu presupuesto</td>
						<td>Sin asesoría humana personalizada</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
	<?php echo brand_render_divider( 'mountains-peak', '#F6FAFB', 'bottom', '#14EFFF', 72 ); ?>
</section>

<!-- ======================================================================
     9. FULL QUOTE, PRACTICAL CALENDAR (MAX 2 YEARS), INCLUSIONS & QR CARD
     ====================================================================== -->
<section class="quote-sec" id="cotizar">
	<div class="container">
		<div class="sec-head">
			<div>
				<span class="brand-kicker">Cotización y Agenda Práctica</span>
				<h2>Solicita tu Consulta Gratuita y Reserva con 35% OFF</h2>
			</div>
			<p>Elige tu temporada con 1 clic (hasta máximo 2 años), confirma qué incluye tu cotización y envíala directo a WhatsApp.</p>
		</div>

		<div class="quote-layout">
			<form id="booking-form" class="quote-card" novalidate>
				<div class="qf-row-2">
					<div class="pf-field">
						<label for="bf-name">Tu nombre completo</label>
						<input type="text" id="bf-name" name="name" placeholder="Ej. Camila Rodríguez" required />
					</div>
					<div class="pf-field">
						<label for="bf-phone">Tu WhatsApp (opcional)</label>
						<input type="tel" id="bf-phone" name="phone" placeholder="Ej. 311 000 0000" />
					</div>
				</div>

				<div class="qf-row-2">
					<div class="pf-field">
						<label for="bf-dest">Destino deseado</label>
						<select id="bf-dest" name="dest">
							<option value="Punta Cana (Internacional Todo Incluido)">Punta Cana — Internacional Todo Incluido</option>
							<option value="San Andrés (Nacional Aéreo)">San Andrés Islas — Nacional Aéreo</option>
							<option value="Eje Cafetero (Terrestre)">Eje Cafetero — Terrestre</option>
							<option value="Santander (Terrestre)">Santander — Terrestre</option>
							<option value="Sur de Colombia · Nariño y Las Lajas">Sur de Colombia — Nariño y Las Lajas</option>
							<option value="Otro destino a la medida">Otro destino a la medida</option>
						</select>
					</div>
					<div class="pf-field">
						<label for="bf-people">Número de viajeros</label>
						<select id="bf-people" name="people">
							<option value="2 adultos">2 adultos</option>
							<option value="1 adulto">1 adulto</option>
							<option value="Familia (3 a 4 personas)">Familia (3 a 4 personas)</option>
							<option value="Grupo (5 o más personas)">Grupo (5 o más personas)</option>
						</select>
					</div>
				</div>

				<!-- Practical Calendar Bar (Max 2 Years) -->
				<div class="cal-box">
					<div class="cal-box-head">
						<strong>Agenda práctica de tu viaje (máximo 2 años: <?php echo intval( $cur_year ); ?>–<?php echo intval( $next_year ); ?>)</strong>
						<span>Toca una temporada o elige fechas exactas</span>
					</div>
					<div class="cal-presets" data-cal-preset-group="bf">
						<button type="button" class="cal-preset-btn" data-preset="next-month">Próximo mes</button>
						<button type="button" class="cal-preset-btn" data-preset="3-months">En 3 meses</button>
						<button type="button" class="cal-preset-btn" data-preset="mid-year">Mitad de año</button>
						<button type="button" class="cal-preset-btn" data-preset="end-year">Fin de año</button>
						<button type="button" class="cal-preset-btn" data-preset="next-year">Año <?php echo intval( $next_year ); ?></button>
					</div>
					<div class="qf-row-2">
						<div class="pf-field">
							<label for="bf-start">Fecha de ida</label>
							<input type="date" id="bf-start" name="start" required />
						</div>
						<div class="pf-field">
							<label for="bf-end">Fecha de regreso</label>
							<input type="date" id="bf-end" name="end" required />
						</div>
					</div>
				</div>

				<!-- Interactive Quote Inclusions -->
				<div class="inc-box">
					<div class="inc-box-head">
						<strong>Incluido en tu cotización general</strong>
						<span>Activa también tus opcionales</span>
					</div>
					<div class="inc-grid">
						<label class="inc-item is-active"><input type="checkbox" data-quote-inc value="Tiquetes incluidos" checked /> <span>Tiquetes incluidos</span></label>
						<label class="inc-item is-active"><input type="checkbox" data-quote-inc value="Hotel y alojamiento" checked /> <span>Hotel y alojamiento</span></label>
						<label class="inc-item is-active"><input type="checkbox" data-quote-inc value="Equipaje · Maleta 10 kg" checked /> <span>Maleta 10 kg incluida</span></label>
						<label class="inc-item is-active"><input type="checkbox" data-quote-inc value="Asistencia médica" checked /> <span>Asistencia médica</span></label>
						<label class="inc-item"><input type="checkbox" data-quote-inc value="Maleta 20 kg (Opcional)" /> <span>Maleta 20 kg (Opcional)</span></label>
						<label class="inc-item"><input type="checkbox" data-quote-inc value="Tours opcionales" /> <span>Tours opcionales</span></label>
					</div>
				</div>

				<div class="qf-row-2">
					<div class="pf-field">
						<label for="bf-pay">Forma de pago preferida</label>
						<select id="bf-pay" name="pay">
							<option value="Reserva 35% OFF + Cuotas sin intereses">Reserva 35% OFF + Cuotas sin intereses ni manejo</option>
							<option value="Transferencia / Nequi / Daviplata">Transferencia / Nequi / Daviplata</option>
							<option value="Tarjeta Crédito / Débito">Tarjeta Crédito / Débito</option>
						</select>
					</div>
					<div class="pf-field">
						<label for="bf-slot">Horario preferido para tu consulta</label>
						<select id="bf-slot" name="slot">
							<option value="Mañana (8:30 a.m. – 12:30 p.m.)">Mañana (8:30 a.m. – 12:30 p.m.)</option>
							<option value="Tarde (1:30 p.m. – 5:00 p.m.)">Tarde (1:30 p.m. – 5:00 p.m.)</option>
							<option value="Final de la tarde (5:00 p.m. – 7:00 p.m.)">Final de la tarde (5:00 p.m. – 7:00 p.m.)</option>
						</select>
					</div>
				</div>

				<div class="pf-field">
					<label for="bf-notes">Detalles adicionales (opcional)</label>
					<textarea id="bf-notes" name="notes" rows="2" placeholder="Ej. Viajamos con niños, buscamos hotel frente a la playa o salida desde Bogotá..."></textarea>
				</div>

				<!-- Mandatory Unchecked Habeas Data Checkbox (Ley 1581 de 2012) -->
				<label class="habeas-check">
					<input type="checkbox" id="bf-habeas" required />
					<span>Autorizo el tratamiento de mis datos personales para recibir esta cotización conforme a la <a href="<?php echo esc_url( home_url( '/politica-de-privacidad/' ) ); ?>" target="_blank">Política de Privacidad (Ley 1581 de 2012)</a> y la Ley 2300 de 2023.</span>
				</label>

				<button type="submit" class="btn btn-wa btn-lg quote-submit-btn">
					<?php echo sc_fa_svg( 'fa-brands fa-whatsapp', 'width:19px;height:19px;' ); ?>
					Enviar Cotización y Solicitar Consulta Gratuita
				</button>
				<p class="quote-radicado-msg" id="quote-radicado-msg" hidden></p>
			</form>

			<!-- Scannable QR Card -->
			<aside class="qr-card">
				<span class="brand-kicker">Comparte Rápido</span>
				<h3>Escanea o comparte nuestro QR directo al cotizador</h3>
				<p>Guárdalo en tu celular o compártelo con tu familia y grupo de viaje para cotizar juntos en segundos.</p>
				<div class="qr-frame">
					<img src="<?php echo esc_url( $img_uri . '/qr-makitravel.png' ); ?>" alt="Código QR para cotizar en MAKITRAVEL" width="210" height="210" loading="lazy" decoding="async" />
				</div>
				<div class="qr-actions">
					<a class="btn btn-dark btn-sm" href="<?php echo esc_url( $img_uri . '/qr-makitravel.png' ); ?>" download="QR-MAKITRAVEL-Cotizar.png">
						Descargar QR
					</a>
					<button type="button" class="btn btn-outline btn-sm" id="btn-copy-qr-link">Copiar enlace</button>
					<button type="button" class="btn btn-wa btn-sm" id="btn-share-qr-wa">Compartir en WhatsApp</button>
				</div>
				<div class="qr-trust-note">
					<strong>Horario de atención humana:</strong>
					<span>Lunes a Sábado · 8:30 a.m. a 7:00 p.m.</span>
					<span>Cobertura 100% Online · Madrid, Cundinamarca y toda Colombia</span>
				</div>
			</aside>
		</div>
	</div>
	<?php echo brand_render_divider( 'curved-layered', '#ffffff', 'bottom', '#DCECEF', 68 ); ?>
</section>

<!-- ======================================================================
     10. GOOGLE REVIEWS 5-STAR CAROUSEL
     ====================================================================== -->
<section class="reviews-sec" id="opiniones">
	<div class="container">
		<div class="reviews-head">
			<div>
				<span class="brand-kicker">Opiniones Verificadas</span>
				<h2>Lo que dicen quienes ya viajaron con MAKITRAVEL</h2>
			</div>
			<div class="reviews-summary">
				<div class="reviews-score">4.9</div>
				<div>
					<?php echo $five_stars_svg; ?>
					<span class="reviews-powered">Basado en viajeros felices · Reseñas estilo Google</span>
				</div>
			</div>
		</div>

		<div class="bgr-controls">
			<button type="button" class="bgr-arrow" data-bgr-prev aria-label="Reseña anterior"><?php echo sc_fa_svg( 'fa-solid fa-chevron-left', 'width:16px;height:16px;' ); ?></button>
			<button type="button" class="bgr-arrow" data-bgr-next aria-label="Siguiente reseña"><?php echo sc_fa_svg( 'fa-solid fa-chevron-right', 'width:16px;height:16px;' ); ?></button>
		</div>

		<div class="bgr-track" data-bgr-track>
			<article class="bgr-card">
				<div class="bgr-card-top">
					<div class="bgr-avatar">CM</div>
					<div>
						<strong>Carolina Mendoza</strong>
						<span>Viajó a Punta Cana · Hace 2 semanas</span>
					</div>
				</div>
				<?php echo $five_stars_svg; ?>
				<p>"Excelente atención de María Cristina. No sabíamos cómo organizar un viaje internacional y nos ayudó a reservar con el descuento y cuotas sin intereses. Estuvo pendiente hasta que aterrizamos de regreso."</p>
			</article>

			<article class="bgr-card">
				<div class="bgr-card-top">
					<div class="bgr-avatar">JR</div>
					<div>
						<strong>Jorge Ramírez</strong>
						<span>Viajó a San Andrés · Hace 1 mes</span>
					</div>
				</div>
				<?php echo $five_stars_svg; ?>
				<p>"Todo salió exacto a lo cotizado: tiquetes, maleta de 10 kg y 20 kg, hotel muy bien ubicado y asistencia médica. Da muchísima paz viajar con alguien que responde rápido en WhatsApp."</p>
			</article>

			<article class="bgr-card">
				<div class="bgr-card-top">
					<div class="bgr-avatar">LP</div>
					<div>
						<strong>Laura Pardo</strong>
						<span>Sur de Colombia · Las Lajas · Hace 1 mes</span>
					</div>
				</div>
				<?php echo $five_stars_svg; ?>
				<p>"Hicimos el recorrido personalizado al Santuario de Las Lajas con mis papás. María Cristina cuidó cada detalle del transporte y hospedaje. 100% recomendados en Cundinamarca y todo el país."</p>
			</article>

			<article class="bgr-card">
				<div class="bgr-card-top">
					<div class="bgr-avatar">DF</div>
					<div>
						<strong>Diego Fernando Gómez</strong>
						<span>Eje Cafetero Terrestre · Hace 2 meses</span>
					</div>
				</div>
				<?php echo $five_stars_svg; ?>
				<p>"Muy fácil de entender todo desde la consulta gratuita. Nos explicaron cada tour opcional sin presiones y pagamos por Nequi y transferencia con total respaldo."</p>
			</article>
		</div>
	</div>
</section>

<!-- ======================================================================
     11. LATEST SEO BLOG GUIDES (INTERNAL LINKING POWERHOUSE)
     ====================================================================== -->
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
<section class="home-blog-sec" id="blog-recientes">
	<div class="container">
		<div class="sec-head">
			<div>
				<span class="brand-kicker">Blog y Guías SEO</span>
				<h2>Guías Prácticas para Planear tu Próximo Viaje</h2>
			</div>
			<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">
				Ver las 10 guías completas
				<?php echo sc_fa_svg( 'fa-solid fa-arrow-right', 'width:13px;height:13px;', 'btn-arrow' ); ?>
			</a>
		</div>

		<div class="blog-grid">
			<?php
			while ( $recent_posts->have_posts() ) :
				$recent_posts->the_post();
				$pcats = get_the_category();
				$cname = ! empty( $pcats ) ? $pcats[0]->name : 'Guía de Viaje';
				?>
				<article class="blog-card">
					<a href="<?php the_permalink(); ?>" class="blog-card-media">
						<?php
						if ( has_post_thumbnail() ) {
							the_post_thumbnail( 'maki-blog-card', [ 'loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title() ] );
						} else {
							echo maki_img( 'hero-real', get_the_title(), 1200, 675 );
						}
						?>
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
							<?php echo sc_fa_svg( 'fa-solid fa-arrow-right', 'width:13px;height:13px;' ); ?>
						</a>
					</div>
				</article>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
	<?php echo brand_render_divider( 'wave-dual', '#F6FAFB', 'bottom', '#DCECEF', 62 ); ?>
</section>
<?php endif; ?>

<!-- ======================================================================
     12. FAQ ACCORDION + COVERAGE MAP
     ====================================================================== -->
<section class="faq-map-sec" id="faq">
	<div class="container">
		<div class="faq-map-grid">
			<div>
				<span class="brand-kicker">Resolvemos tus dudas</span>
				<h2>Preguntas Frecuentes</h2>

				<div class="faq-list">
					<div class="faq-item open">
						<button type="button" class="faq-trigger" aria-expanded="true">
							<span>¿Cómo funciona la reserva con 35% de descuento y cuotas sin intereses?</span>
							<?php echo sc_fa_svg( 'fa-solid fa-chevron-down', 'width:15px;height:15px;' ); ?>
						</button>
						<div class="faq-panel">
							<p>Durante tu Consulta Gratuita definimos destino y fechas. Puedes separar tu viaje con el beneficio del 35% de descuento y programar cuotas cómodas sin intereses ni cuotas de manejo hasta antes de tu fecha de salida.</p>
						</div>
					</div>

					<div class="faq-item">
						<button type="button" class="faq-trigger" aria-expanded="false">
							<span>¿Qué incluye exactamente una cotización general en MAKITRAVEL?</span>
							<?php echo sc_fa_svg( 'fa-solid fa-chevron-down', 'width:15px;height:15px;' ); ?>
						</button>
						<div class="faq-panel">
							<p>Incluye tiquetes, hotel/alojamiento, equipaje de cabina (maleta de 10 kg) y asistencia médica. Además puedes sumar opcionalmente maleta de 20 kg y tours verificados en destino.</p>
						</div>
					</div>

					<div class="faq-item">
						<button type="button" class="faq-trigger" aria-expanded="false">
							<span>¿Es seguro contratar 100% online si nunca he viajado?</span>
							<?php echo sc_fa_svg( 'fa-solid fa-chevron-down', 'width:15px;height:15px;' ); ?>
						</button>
						<div class="faq-panel">
							<p>Sí. Contamos con más de 20 años de experiencia y te entregamos soportes oficiales de tiquetes, hotel y póliza médica a tu nombre, acompañándote por WhatsApp antes, durante y después del viaje.</p>
						</div>
					</div>

					<div class="faq-item">
						<button type="button" class="faq-trigger" aria-expanded="false">
							<span>¿Con cuánta anticipación puedo agendar mi viaje?</span>
							<?php echo sc_fa_svg( 'fa-solid fa-chevron-down', 'width:15px;height:15px;' ); ?>
						</button>
						<div class="faq-panel">
							<p>Puedes cotizar y agendar salidas desde el próximo mes hasta con máximo 2 años de anticipación (<?php echo intval( $cur_year ); ?>–<?php echo intval( $next_year ); ?>), aprovechando mejores tarifas aéreas y hoteleras.</p>
						</div>
					</div>
				</div>
			</div>

			<div class="map-card">
				<span class="brand-kicker">Cobertura Nacional 100% Online</span>
				<h3>Atención desde Madrid, Cundinamarca para toda Colombia</h3>
				<p>Sin filas ni desplazamientos: cotiza, agenda y recibe todos tus documentos de viaje desde cualquier ciudad.</p>
				<div class="map-frame">
					<iframe
						title="Ubicación de referencia MAKITRAVEL en Madrid, Cundinamarca, Colombia"
						src="https://www.google.com/maps?q=Madrid,+Cundinamarca,+Colombia&output=embed"
						width="600"
						height="280"
						loading="lazy"
						referrerpolicy="no-referrer-when-downgrade"
					></iframe>
				</div>
				<div class="map-actions">
					<a class="btn btn-outline btn-sm" href="https://maps.google.com/?q=Madrid+Cundinamarca+Colombia" target="_blank" rel="noopener noreferrer">Abrir en Google Maps</a>
					<a class="btn btn-wa btn-sm" href="https://wa.me/573114941373?text=<?php echo rawurlencode( 'Hola María Cristina (MAKITRAVEL), quiero mi Consulta Gratuita.' ); ?>" target="_blank" rel="noopener noreferrer" data-track-wa="map-card">
						<?php echo sc_fa_svg( 'fa-brands fa-whatsapp', 'width:15px;height:15px;' ); ?>
						Escribir ahora
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

</main>
<?php get_footer(); ?>
