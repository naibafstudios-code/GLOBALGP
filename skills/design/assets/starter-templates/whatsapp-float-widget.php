<?php
/**
 * NAIBAF STUDIOS — Floating WhatsApp Configurator & Subtle Footer Credit
 *
 * Drop-in starter helper: registers WP-Admin option screen ("Ajustes > WhatsApp Flotante"),
 * exposes `naibaf_render_whatsapp_float()` and `naibaf_render_footer_credit()`, and hooks
 * `wp_footer` automatically when loaded.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('Naibaf_WhatsApp_Float')) {
    class Naibaf_WhatsApp_Float {

        const OPTION_KEY = 'naibaf_whatsapp_settings';

        public static function init() {
            add_action('admin_menu', [__CLASS__, 'register_settings_page']);
            add_action('admin_init', [__CLASS__, 'register_settings']);
            add_action('wp_footer',  [__CLASS__, 'render_widget'], 90);
        }

        public static function get_defaults() {
            return [
                'enabled'      => 1,
                'phone'        => '573001234567',
                'message'      => 'Hola, vengo desde la página web y me gustaría recibir asesoría personalizada.',
                'tooltip_text' => '¿Hablamos por WhatsApp?',
                'position'     => 'right', // right | left
                'accent_color' => '#25D366',
            ];
        }

        public static function get_settings() {
            $saved = get_option(self::OPTION_KEY, []);
            if (!is_array($saved)) {
                $saved = [];
            }
            $merged = wp_parse_args($saved, self::get_defaults());
            return apply_filters('naibaf_whatsapp_settings_resolved', $merged);
        }

        public static function register_settings_page() {
            add_options_page(
                'WhatsApp Flotante',
                'WhatsApp Flotante',
                'manage_options',
                'naibaf-whatsapp-float',
                [__CLASS__, 'render_admin_page']
            );
        }

        public static function register_settings() {
            register_setting('naibaf_whatsapp_group', self::OPTION_KEY, [
                'sanitize_callback' => [__CLASS__, 'sanitize_settings'],
            ]);
        }

        public static function sanitize_settings($input) {
            $defaults = self::get_defaults();
            if (!is_array($input)) {
                return $defaults;
            }
            $pos = (isset($input['position']) && in_array($input['position'], ['right', 'left'], true))
                ? $input['position']
                : 'right';

            return [
                'enabled'      => !empty($input['enabled']) ? 1 : 0,
                'phone'        => isset($input['phone']) ? preg_replace('/[^0-9]/', '', (string) $input['phone']) : '',
                'message'      => isset($input['message']) ? sanitize_text_field($input['message']) : $defaults['message'],
                'tooltip_text' => isset($input['tooltip_text']) ? sanitize_text_field($input['tooltip_text']) : $defaults['tooltip_text'],
                'position'     => $pos,
                'accent_color' => !empty($input['accent_color']) ? (sanitize_hex_color($input['accent_color']) ?: '#25D366') : '#25D366',
            ];
        }

        public static function render_admin_page() {
            if (!current_user_can('manage_options')) {
                return;
            }
            $settings = self::get_settings();
            ?>
            <div class="wrap" style="max-width:720px;">
                <h1>WhatsApp Flotante — NAIBAF STUDIOS</h1>
                <p>Configura el número de destino, mensaje automático y apariencia del botón flotante de contacto directo.</p>
                <form method="post" action="options.php">
                    <?php settings_fields('naibaf_whatsapp_group'); ?>
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row">Mostrar botón flotante</th>
                            <td>
                                <label>
                                    <input type="checkbox" name="<?php echo esc_attr(self::OPTION_KEY); ?>[enabled]" value="1" <?php checked(!empty($settings['enabled'])); ?> />
                                    Activar botón flotante en todo el sitio web
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="naibaf_wa_phone">Número WhatsApp (con indicativo)</label></th>
                            <td>
                                <input id="naibaf_wa_phone" type="text" class="regular-text" placeholder="573001234567" name="<?php echo esc_attr(self::OPTION_KEY); ?>[phone]" value="<?php echo esc_attr($settings['phone']); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="naibaf_wa_msg">Mensaje prellenado</label></th>
                            <td>
                                <input id="naibaf_wa_msg" type="text" class="large-text" name="<?php echo esc_attr(self::OPTION_KEY); ?>[message]" value="<?php echo esc_attr($settings['message']); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="naibaf_wa_tip">Etiqueta al pasar el cursor</label></th>
                            <td>
                                <input id="naibaf_wa_tip" type="text" class="regular-text" name="<?php echo esc_attr(self::OPTION_KEY); ?>[tooltip_text]" value="<?php echo esc_attr($settings['tooltip_text']); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="naibaf_wa_pos">Posición en pantalla</label></th>
                            <td>
                                <select id="naibaf_wa_pos" name="<?php echo esc_attr(self::OPTION_KEY); ?>[position]">
                                    <option value="right" <?php selected($settings['position'], 'right'); ?>>Inferior derecha</option>
                                    <option value="left" <?php selected($settings['position'], 'left'); ?>>Inferior izquierda</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="naibaf_wa_color">Color del botón</label></th>
                            <td>
                                <input id="naibaf_wa_color" type="color" name="<?php echo esc_attr(self::OPTION_KEY); ?>[accent_color]" value="<?php echo esc_attr($settings['accent_color']); ?>" />
                            </td>
                        </tr>
                    </table>
                    <?php submit_button('Guardar WhatsApp'); ?>
                </form>
            </div>
            <?php
        }

        public static function render_widget() {
            if (is_admin()) {
                return;
            }
            $settings = self::get_settings();
            $phone    = preg_replace('/[^0-9]/', '', (string) ($settings['phone'] ?? ''));
            if (empty($settings['enabled']) || empty($phone)) {
                return;
            }

            $href = 'https://wa.me/' . $phone;
            if (!empty($settings['message'])) {
                $href .= '?text=' . rawurlencode($settings['message']);
            }
            $pos_class = ($settings['position'] === 'left') ? 'is-left' : 'is-right';
            $bg_color  = !empty($settings['accent_color']) ? $settings['accent_color'] : '#25D366';
            $tip       = !empty($settings['tooltip_text']) ? $settings['tooltip_text'] : 'Escribir por WhatsApp';
            ?>
            <a
                class="naibaf-wa-float <?php echo esc_attr($pos_class); ?>"
                href="<?php echo esc_url($href); ?>"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="<?php echo esc_attr($tip); ?>"
                style="--wa-bg: <?php echo esc_attr($bg_color); ?>;"
            >
                <span class="naibaf-wa-tooltip"><?php echo esc_html($tip); ?></span>
                <span class="naibaf-wa-icon" aria-hidden="true">
                    <?php
                    if (function_exists('sc_fa_svg')) {
                        echo sc_fa_svg('fa-brands fa-whatsapp', 'width:28px;height:28px;color:#FFFFFF;');
                    } else {
                        echo '<i class="fa-brands fa-whatsapp" style="font-size: 30px; color: #FFFFFF; line-height: 1;"></i>';
                    }
                    ?>
                </span>
            </a>
            <?php
        }
    }

    Naibaf_WhatsApp_Float::init();
}

if (!function_exists('naibaf_render_footer_credit')) {
    /**
     * Renders subtle NAIBAF STUDIOS footer attribution line at the very end of the footer.
     */
    function naibaf_render_footer_credit() {
        ?>
        <div class="naibaf-footer-credit">
            <span>Esta página web fue desarrollada por <a href="https://naibaf.fun" target="_blank" rel="noopener">NAIBAF STUDIOS</a></span>
        </div>
        <?php
    }
}
