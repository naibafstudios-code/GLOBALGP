<?php
/**
 * Biblioteca de Separadores de Sección Estilo Divi & Diseños Multicapa Zero-Seam
 *
 * Uso en temas Starter y Divi Child:
 *   echo brand_render_divider( 'curved-layered', '#ffffff', 'bottom' );
 *   echo brand_render_divider( 'slant-rounded', '#f8fafc', 'bottom', '#0f172a' );
 *
 * Estilos disponibles (compatibles con Divi Section Dividers + Variantes Multicapa):
 *   - 'curved-layered'   : Curva doble translúcida (como referencia Divi Curved + capa profundidad)
 *   - 'slant-rounded'    : Corte diagonal asimétrico con esquina redondeada suave y lip traslúcido
 *   - 'wave-dual'        : Onda orgánica de dos capas con cresta suave
 *   - 'arch-soft'        : Arco arquitectónico central limpio
 *   - 'step-editorial'   : Escalón asimétrico limpio estilo editorial
 *   - 'mountains-peak'   : Capas de montaña / horizonte escalonado
 *   - 'diagonal-split'   : Diagonal recta limpia de alto contraste
 *   - 'curve-asymmetric' : Curva orgánica asimétrica para secciones 50/50
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'brand_render_divider' ) ) {
	function brand_render_divider( $style = 'curved-layered', $fill_color = '#ffffff', $position = 'bottom', $accent_layer = '', $height = 78 ) {
		$pos_class  = ( 'top' === $position ) ? 'brand-divider-top' : 'brand-divider-bottom';
		$flip_style = ( 'top' === $position ) ? ' style="transform: rotate(180deg);"' : '';
		$layer_fill = ! empty( $accent_layer ) ? $accent_layer : $fill_color;

		$svg = '';
		switch ( $style ) {
			case 'curved-layered':
				// Curva orgánica con doble banda traslúcida inferior (Estilo Captura 1 Divi)
				$svg = '<svg viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true"' . $flip_style . '>
					<path d="M0,18 C420,108 1020,108 1440,18 L1440,124 L0,124 Z" fill="' . esc_attr( $layer_fill ) . '" fill-opacity="0.28"></path>
					<path d="M0,34 C440,114 1000,114 1440,34 L1440,124 L0,124 Z" fill="' . esc_attr( $layer_fill ) . '" fill-opacity="0.52"></path>
					<path d="M0,52 C460,120 980,120 1440,52 L1440,124 L0,124 Z" fill="' . esc_attr( $fill_color ) . '"></path>
				</svg>';
				break;

			case 'slant-rounded':
				// Corte diagonal asimétrico con esquina suave redondeada + sombra traslúcida (Estilo Captura 2)
				$svg = '<svg viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true"' . $flip_style . '>
					<path d="M0,14 L132,78 C165,93 195,96 245,98 L1215,112 C1265,113 1295,104 1328,84 L1440,16 L1440,124 L0,124 Z" fill="' . esc_attr( $layer_fill ) . '" fill-opacity="0.35"></path>
					<path d="M0,26 L138,88 C170,102 200,105 250,106 L1212,118 C1260,119 1290,110 1324,90 L1440,24 L1440,124 L0,124 Z" fill="' . esc_attr( $fill_color ) . '"></path>
				</svg>';
				break;

			case 'wave-dual':
				// Onda fluida de dos crestas con capa traslúcida superior
				$svg = '<svg viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true"' . $flip_style . '>
					<path d="M0,48 C260,110 520,5 840,54 C1100,94 1280,58 1440,26 L1440,124 L0,124 Z" fill="' . esc_attr( $layer_fill ) . '" fill-opacity="0.28"></path>
					<path d="M0,66 C280,118 540,20 860,68 C1110,104 1290,72 1440,42 L1440,124 L0,124 Z" fill="' . esc_attr( $fill_color ) . '"></path>
				</svg>';
				break;

			case 'arch-soft':
				// Arco limpio central estilo Divi Clouds / Arch
				$svg = '<svg viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true"' . $flip_style . '>
					<path d="M0,100 L0,76 Q720,-20 1440,76 L1440,100 L1440,106 L0,106 Z" fill="' . esc_attr( $layer_fill ) . '" fill-opacity="0.25"></path>
					<path d="M0,100 L0,86 Q720,6 1440,86 L1440,100 L1440,106 L0,106 Z" fill="' . esc_attr( $fill_color ) . '"></path>
				</svg>';
				break;

			case 'step-editorial':
				// Transición escalonada arquitectónica para bloques editoriales o 50/50
				$svg = '<svg viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"' . $flip_style . '>
					<path d="M0,36 L580,36 L630,72 L1440,72 L1440,94 L0,94 Z" fill="' . esc_attr( $layer_fill ) . '" fill-opacity="0.22"></path>
					<path d="M0,48 L572,48 L622,82 L1440,82 L1440,94 L0,94 Z" fill="' . esc_attr( $fill_color ) . '"></path>
				</svg>';
				break;

			case 'mountains-peak':
				// Horizonte escalonado multicapa (ideal turismo, naturaleza, bienestar)
				$svg = '<svg viewBox="0 0 1440 110" preserveAspectRatio="none" aria-hidden="true"' . $flip_style . '>
					<path d="M0,88 L260,38 L540,78 L890,22 L1220,70 L1440,44 L1440,114 L0,114 Z" fill="' . esc_attr( $layer_fill ) . '" fill-opacity="0.26"></path>
					<path d="M0,98 L310,58 L610,88 L930,40 L1260,84 L1440,64 L1440,114 L0,114 Z" fill="' . esc_attr( $fill_color ) . '"></path>
				</svg>';
				break;

			case 'diagonal-split':
				// Corte diagonal arquitectónico limpio (Divi Slant clásico refinado)
				$svg = '<svg viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"' . $flip_style . '>
					<path d="M0,80 L1440,8 L1440,94 L0,94 Z" fill="' . esc_attr( $layer_fill ) . '" fill-opacity="0.24"></path>
					<path d="M0,88 L1440,22 L1440,94 L0,94 Z" fill="' . esc_attr( $fill_color ) . '"></path>
				</svg>';
				break;

			case 'curve-asymmetric':
			default:
				// Curva asimétrica elegante
				$svg = '<svg viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true"' . $flip_style . '>
					<path d="M0,24 C380,96 960,12 1440,68 L1440,104 L0,104 Z" fill="' . esc_attr( $layer_fill ) . '" fill-opacity="0.25"></path>
					<path d="M0,42 C390,102 970,28 1440,78 L1440,104 L0,104 Z" fill="' . esc_attr( $fill_color ) . '"></path>
				</svg>';
				break;
		}

		$h = absint( $height );
		return sprintf(
			'<div class="brand-divider %s brand-divider-%s" style="--divider-h:%dpx;" aria-hidden="true">%s</div>',
			esc_attr( $pos_class ),
			esc_attr( $style ),
			$h,
			$svg
		);
	}
}
