<?php
/**
 * POWERCode Admin - Master Lifecycle Orchestrator
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class PowerCode_Admin {

    /**
     * Instancia única (Singleton)
     *
     * @var PowerCode_Admin|null
     */
    private static $instance = null;

    /**
     * Obtiene la instancia singleton
     *
     * @return PowerCode_Admin
     */
    public static function instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Inicialización del sistema
     */
    public static function init() {
        $self = self::instance();
        $self->setup();
    }

    /**
     * Constructor privado
     */
    private function __construct() {}

    /**
     * Configuración y registro ordenado de subsistemas
     */
    private function setup() {
        // 1. Migración y Settings Base
        PowerCode_Settings::init();

        // 2. Sistema de Enrutamiento (/pc-admin) - antes de que WP tome decisiones de auth
        PowerCode_Router::init();

        // 3. Sistema de Tokens y Motor de Tema
        PowerCode_Tokens::init();
        PowerCode_Theme_Engine::init();

        // 4. Roles y Seguridad Server-Side
        PowerCode_Roles_Registry::init();
        PowerCode_Permission_Guard::init();

        // 5. Interfaz de Usuario y Navegación
        PowerCode_Navigation::init();
        PowerCode_Topbar::init();
        PowerCode_Command_Palette::init();
        PowerCode_Notice_Center::init();
        PowerCode_Dashboard::init();
        PowerCode_UX_Enhancer::init();

        // 6. Autenticación y Login
        PowerCode_Login_Engine::init();
        PowerCode_PC_Admin_Handler::init();

        // 7. Marca Blanca, Anti-Detección y Protección de Actualizaciones
        PowerCode_Brand_Autosync::init();
        PowerCode_Brand_Replacer::init();
        PowerCode_Update_Shield::init();
        PowerCode_Ghost_Shield::init();

        // 8. Optimizador de Rendimiento
        PowerCode_Optimizer::init();

        // 9. Builders y Paneles Administrativos
        PowerCode_Theme_Builder::init();
        PowerCode_Roles_UI::init();

        // 10. Encolado Inteligente de Assets
        PowerCode_Assets::init();

        // 11. Panel Premium, PIFA, Rachas y Shell unificado del admin
        PowerCode_Admin_Shell::init();
        PowerCode_Experience::init();
        PowerCode_Activity::init();

        // 12. Analítica de Tráfico & Visitantes Verídicos
        PowerCode_Analytics_DB::init();
        PowerCode_Analytics_Tracker::init();
        PowerCode_Analytics_UI::init();
    }
}
