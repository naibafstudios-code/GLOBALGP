<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$img_uri = MAKI_THEME_URI . '/assets/img';
$home    = home_url( '/' );

// Fetch active Popup Flyer if plugin is active
$popup_flyer = function_exists( 'maki_get_active_popup_flyer' ) ? maki_get_active_popup_flyer() : null;
?>

<!-- Footer -->
<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-brand">
				<a href="<?php echo esc_url( $home ); ?>" aria-label="MAKITRAVEL">
					<img src="<?php echo esc_url( $img_uri . '/logo-makitravel-dark-1x.webp?v=hq2' ); ?>" srcset="<?php echo esc_url( $img_uri . '/logo-makitravel-dark-1x.webp?v=hq2' ); ?> 1x, <?php echo esc_url( $img_uri . '/logo-makitravel-dark.webp?v=hq2' ); ?> 2x" alt="MAKITRAVEL — Seguridad y Confianza al Viajar" class="footer-logo" width="208" height="50" loading="lazy" decoding="async" />
				</a>
				<p class="footer-desc">
					Más de 20 años acompañando familias y viajeros en Colombia. Asesoría humana antes, durante y después de tu viaje, con reserva del 35% OFF y cuotas sin intereses ni cuotas de manejo.
				</p>
				<p class="footer-legal-badge">
					Cumplimiento Ley 1581 de 2012 (Habeas Data), Ley 1480 de 2011 (Estatuto del Consumidor), Ley 2300 de 2023 y Ley 679 de 2001 contra la ESCNNA.
				</p>
			</div>

			<div class="footer-col">
				<h2 class="footer-title">Destinos</h2>
				<ul>
					<li><a href="<?php echo esc_url( $home . '#destinos' ); ?>">Punta Cana Todo Incluido</a></li>
					<li><a href="<?php echo esc_url( $home . '#destinos' ); ?>">San Andrés Islas</a></li>
					<li><a href="<?php echo esc_url( $home . '#destinos' ); ?>">Eje Cafetero Terrestre</a></li>
					<li><a href="<?php echo esc_url( $home . '#destinos' ); ?>">Santander Terrestre</a></li>
					<li><a href="<?php echo esc_url( $home . '#destinos' ); ?>">Sur de Colombia · Las Lajas</a></li>
				</ul>
			</div>

			<div class="footer-col">
				<h2 class="footer-title">Explorar</h2>
				<ul>
					<li><a href="<?php echo esc_url( $home . '#ofertas' ); ?>">Promociones y Flyers</a></li>
					<li><a href="<?php echo esc_url( $home . '#tips' ); ?>">Tips y Checklist del Viajero</a></li>
					<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog de Guías de Viaje</a></li>
					<li><a href="<?php echo esc_url( $home . '#cotizar' ); ?>">Cotizar con 35% OFF</a></li>
					<li><a href="<?php echo esc_url( $home . '#faq' ); ?>">Preguntas Frecuentes</a></li>
				</ul>
			</div>

			<div class="footer-col">
				<h2 class="footer-title">Contacto Directo</h2>
				<ul>
					<li>
						<a href="tel:+573114941373">+57 311 494 1373</a>
						<button type="button" class="brand-copy-btn brand-copy-btn--sm" data-copy="+57 311 494 1373">Copiar</button>
					</li>
					<li><a href="mailto:makitravelc@gmail.com">makitravelc@gmail.com</a></li>
					<li><a href="https://maps.google.com/?q=Madrid+Cundinamarca+Colombia" target="_blank" rel="noopener noreferrer">Madrid, Cundinamarca (100% Online)</a></li>
					<li><span>Lun – Sáb: 8:30 a.m. – 7:00 p.m.</span></li>
					<li><span>Asesoría personalizada: María Cristina</span></li>
				</ul>
			</div>
		</div>

		<!-- Legal Strip (Colombia Law + Cookies) -->
		<div class="footer-legal-strip">
			<div class="footer-legal-links">
				<a href="<?php echo esc_url( home_url( '/politica-de-privacidad/' ) ); ?>">Política de Privacidad (Ley 1581/2012)</a>
				<a href="<?php echo esc_url( home_url( '/politica-de-cookies/' ) ); ?>">Política de Cookies</a>
				<a href="<?php echo esc_url( home_url( '/terminos-y-condiciones/' ) ); ?>">Términos y Condiciones</a>
				<a href="<?php echo esc_url( home_url( '/derecho-de-retracto/' ) ); ?>">Derecho de Retracto y Turismo Responsable</a>
				<a href="https://www.sic.gov.co/" target="_blank" rel="noopener noreferrer">Superintendencia de Industria y Comercio (SIC)</a>
				<button type="button" class="footer-cookie-btn" id="open-cookie-settings">Configurar Cookies</button>
			</div>
			<div class="footer-bottom-meta">
				<span>&copy; <?php echo esc_html( date( 'Y' ) ); ?> MAKITRAVEL · Todos los derechos reservados.</span>
				<span class="naibaf-credit">Esta página web fue desarrollada por <a href="https://naibaf.fun" target="_blank" rel="noopener">NAIBAF STUDIOS</a></span>
			</div>
		</div>
	</div>
</footer>

<!-- Floating WhatsApp: Icon-only + periodic attention bounce + "Consulta gratuita" bubble -->
<div class="maki-wa-wrap" id="maki-wa-wrap">
	<span class="maki-wa-bubble" id="maki-wa-bubble" role="status" aria-live="polite"><span class="maki-wa-dot" aria-hidden="true"></span>Consulta gratuita</span>
	<a
		class="maki-wa-btn"
		id="maki-wa-btn"
		href="https://wa.me/573114941373?text=<?php echo rawurlencode( 'Hola María Cristina (MAKITRAVEL), quiero mi Consulta Gratuita para planear mi próximo viaje.' ); ?>"
		target="_blank"
		rel="noopener noreferrer"
		aria-label="Consulta gratuita por WhatsApp con MAKITRAVEL"
		data-track-wa="floating-icon"
	>
		<?php echo sc_fa_svg( 'fa-brands fa-whatsapp', 'width:30px;height:30px;color:#FFFFFF;' ); ?>
	</a>
</div>

<?php if ( $popup_flyer ) : ?>
<!-- Dynamic Promo Flyer Popup (Managed from WP-Admin > Flyers y Popups) -->
<div class="maki-modal" id="maki-flyer-popup" data-flyer-id="<?php echo esc_attr( $popup_flyer['id'] ); ?>" aria-hidden="true" inert role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( $popup_flyer['title'] ); ?>">
	<div class="maki-modal-backdrop" data-close-flyer></div>
	<div class="maki-modal-box maki-flyer-modal-box">
		<button type="button" class="maki-modal-close" data-close-flyer aria-label="Cerrar promoción">
			<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
		</button>
		<div class="maki-flyer-modal-media">
			<img src="<?php echo esc_url( $popup_flyer['image'] ); ?>" alt="<?php echo esc_attr( $popup_flyer['title'] ); ?>" width="800" height="600" loading="lazy" decoding="async" />
		</div>
		<div class="maki-flyer-modal-actions">
			<a
				class="btn btn-wa"
				href="https://wa.me/573114941373?text=<?php echo rawurlencode( $popup_flyer['wa_text'] ); ?>"
				target="_blank"
				rel="noopener noreferrer"
				data-track-flyer="<?php echo esc_attr( $popup_flyer['id'] ); ?>"
			>
				<?php echo sc_fa_svg( 'fa-brands fa-whatsapp', 'width:18px;height:18px;' ); ?>
				<?php echo esc_html( $popup_flyer['cta'] ?: 'Quiero esta promoción' ); ?>
			</a>
			<button type="button" class="btn btn-outline btn-sm" data-close-flyer>Seguir viendo la web</button>
		</div>
	</div>
</div>
<?php endif; ?>

<!-- Non-Intrusive Cookie Banner + Granular Preferences Modal -->
<div class="maki-cookie-banner" id="maki-cookie-banner" role="region" aria-label="Aviso de cookies" hidden>
	<div class="maki-cookie-text">
		<strong>Privacidad y Cookies (Ley 1581 de 2012)</strong>
		<p>Usamos cookies esenciales y analítica propia anónima para mejorar tu experiencia de cotización. Puedes aceptar todas o configurar tus preferencias.</p>
	</div>
	<div class="maki-cookie-actions">
		<button type="button" class="btn btn-outline btn-sm" id="cookie-btn-config">Configurar</button>
		<button type="button" class="btn btn-cyan btn-sm" id="cookie-btn-accept">Aceptar todas</button>
	</div>
</div>

<div class="maki-modal" id="maki-cookie-modal" aria-hidden="true" inert role="dialog" aria-modal="true" aria-labelledby="cookie-modal-title">
	<div class="maki-modal-backdrop" data-close-cookie></div>
	<div class="maki-modal-box maki-cookie-modal-box">
		<div class="maki-cookie-modal-head">
			<h2 id="cookie-modal-title">Preferencias de Cookies</h2>
			<button type="button" class="maki-modal-close-inline" data-close-cookie aria-label="Cerrar preferencias de cookies">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
			</button>
		</div>
		<p class="maki-cookie-intro">Administra qué categorías de cookies autorizas en MAKITRAVEL. Puedes cambiar tu elección en cualquier momento desde el pie de página.</p>
		<div class="maki-cookie-row">
			<div>
				<strong>Cookies Esenciales</strong>
				<span>Necesarias para el funcionamiento del sitio, formularios y seguridad. Siempre activas.</span>
			</div>
			<input type="checkbox" checked disabled aria-label="Cookies esenciales siempre activas" />
		</div>
		<div class="maki-cookie-row">
			<div>
				<strong>Analítica Propia de Mejora</strong>
				<span>Nos ayuda a conocer los destinos más consultados sin compartir tus datos con terceros.</span>
			</div>
			<input type="checkbox" id="cookie-opt-analytics" checked aria-label="Autorizar cookies de analítica" />
		</div>
		<div class="maki-cookie-row">
			<div>
				<strong>Preferencias de Promociones</strong>
				<span>Recuerda si ya viste un flyer promocional para no mostrártelo repetidamente.</span>
			</div>
			<input type="checkbox" id="cookie-opt-promo" checked aria-label="Autorizar cookies de promociones" />
		</div>
		<div class="maki-cookie-modal-foot">
			<button type="button" class="btn btn-outline btn-sm" id="cookie-save-essential">Solo esenciales</button>
			<button type="button" class="btn btn-dark btn-sm" id="cookie-save-prefs">Guardar preferencias</button>
		</div>
	</div>
</div>

<div class="maki-toast" id="toast" role="status" aria-live="polite"></div>

<?php wp_footer(); ?>
</body>
</html>
