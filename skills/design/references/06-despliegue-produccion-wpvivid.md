# Protocolo de Despliegue en Producción con WPvivid Backup & Migration

> [!IMPORTANT]
> **REGLA DE ORO DE DESPLIEGUE:** Ningún sitio web corporativo debe desplegarse en producción sin ejecutar previamente el script `prepare_wpvivid_export.py` y verificar la activación del **Blindaje Anti-"Hello World"** en `mu-plugins` y en el tema activo.

---

## 1. Diagnóstico de la Causa Raíz: ¿Por qué aparecía "Hello World" o alternaba entre la web y la página básica?

Cuando un sitio restaurado mediante **WPvivid Backup & Migration** muestra la entrada por defecto *"Hello World"* o "flapea" (a veces se ve la web real, al recargar sale "Hello World" y al rato vuelve a verse), el origen del problema **NO era únicamente el prefijo de la base de datos (`wp_` vs `sc_` o `pipe_`)**.

El fallo ocurre por la interacción de **4 causas técnicas simultáneas**:

### Causa 1: Desincronización del Object Cache (Redis / Memcached en el Hosting)
* Los hostings modernos (Hostinger, SiteGround, Cloudways, cPanel con Redis) activan caché de objetos en memoria RAM.
* Al instalar el WordPress en blanco en el hosting, Redis almacena en memoria la clave `alloptions`:
  - `show_on_front = 'posts'` (muestra entradas de blog).
  - `page_on_front = 0`.
  - La consulta de la entrada ID 1: *"Hello World!"*.
* Cuando WPvivid restaura la base de datos, ejecuta sentencias SQL directas (`RENAME TABLE`, `DROP TABLE`). **Estas sentencias no invalidan la memoria RAM de Redis en el servidor**.
* Como resultado: los procesos PHP que leen de Redis muestran *"Hello World"*, mientras que los que consultan MariaDB muestran la web real. Al recargar, cada petición es atendida por un worker distinto, produciendo el parpadeo o alternancia.

### Causa 2: Caché de Servidor / Proxy Reverso (Hostinger Cache / LiteSpeed / Cloudflare)
* Antes de la restauración, alguien abrió `https://tudominio.com` y el servidor LiteSpeed / Nginx o Cloudflare guardó una copia estática HTML de la página inicial de bienvenida ("Hello World").
* Mientras el usuario está conectado en `/wp-admin`, la caché se desactiva y ve la web real. Al abrir la web en ventana privada o en el móvil, el servidor entrega el HTML estático en caché de *"Hello World"*.

### Causa 3: Rutas de Caché de Windows Embebidas en el Backup Local (`wp-optimize`)
* En desarrollo local en Windows, plugins como `WP-Optimize` escriben rutas absolutas en `wp-content/advanced-cache.php` (ej. `C:\Users\...\wp-content\plugins\...`) y en `wp-content/wpo-cache/config/config-127.0.0.1-port8090.php`.
* Si se empaqueta con `define('WP_CACHE', true)`, el servidor Linux de producción intenta cargar archivos de rutas `C:\` que no existen, provocando fallos en cadena y forzando a WordPress a recurrir al bucle de blog por defecto.

### Causa 4: Existencia del Post Residual ID 1 ("Hello World!") en la BD Limpia del Hosting
* La instalación nueva de WordPress en el hosting crea por defecto el post *"Hello world!"*. Si en algún momento la opción `page_on_front` no resuelve inmediatamente, WordPress cae en fallback y muestra el post 1.

---

## 2. El Sistema de Defensa en 3 Capas (Solución Definitiva)

Para erradicar este fallo de por vida, implementamos un sistema indestructible de tres niveles:

### Capa 1: Blindaje en Código (Filtros en `mu-plugins` y Tema Starter)
En el MU-plugin (`mu-brand-bridge.php` / `<slug>-brand-bridge.php`) y en `functions.php`:

```php
// 1. Forzar show_on_front = 'page' ANTES de consultar base de datos o Redis
add_filter( 'pre_option_show_on_front', function( $pre ) {
	return 'page';
}, 9999 );

// 2. Auto-resolución dinámica del ID de la página Home/Inicio
add_filter( 'pre_option_page_on_front', function( $pre ) {
	if ( ! empty( $pre ) && is_numeric( $pre ) && 'publish' === get_post_status( (int) $pre ) ) {
		return (int) $pre;
	}
	global $wpdb;
	if ( ! $wpdb ) return $pre;

	$cached_front = wp_cache_get( 'brand_front_page_id', 'options' );
	if ( false !== $cached_front && is_numeric( $cached_front ) && (int) $cached_front > 0 ) {
		return (int) $cached_front;
	}
	$front_id = (int) $wpdb->get_var( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND (post_name IN ('inicio', 'home', 'portada') OR post_title IN ('Inicio', 'Home', 'Portada')) ORDER BY ID ASC LIMIT 1" );
	if ( ! $front_id ) {
		$front_id = (int) $wpdb->get_var( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' ORDER BY ID ASC LIMIT 1" );
	}
	if ( $front_id > 0 ) {
		wp_cache_set( 'brand_front_page_id', $front_id, 'options', 86400 );
		return $front_id;
	}
	return $pre;
}, 9999 );

// 3. Eliminación permanente del post 'Hello World' y 'Página de ejemplo' en init
add_action( 'init', function() {
	if ( ! get_transient( 'brand_hello_world_purged' ) ) {
		global $wpdb;
		if ( $wpdb ) {
			$wpdb->query( "DELETE FROM {$wpdb->posts} WHERE post_type = 'post' AND (post_name = 'hello-world' OR post_title IN ('Hello world!', '¡Hola mundo!', 'Hello World'))" );
			$wpdb->query( "DELETE FROM {$wpdb->posts} WHERE post_type = 'page' AND post_name IN ('sample-page', 'pagina-ejemplo')" );
			set_transient( 'brand_hello_world_purged', 1, 86400 * 30 );
		}
	}
}, 1 );
```

* **Resultado:** Aunque Redis tenga basura o `show_on_front` esté corrupto, el hook intercepta la petición a nivel de memoria PHP y entrega la página `Inicio`. Además, el post "Hello world" es borrado de la base de datos.

### Capa 2: Script Automatizado de Pre-Vuelo (`prepare_wpvivid_export.py`)
Antes de crear la copia de seguridad, se ejecuta:
```powershell
python "skills/web-corporativa-conversion-wp/scripts/prepare_wpvivid_export.py" --site-dir "webs/<nombre-del-sitio>"
```
El script realiza automáticamente:
1. Purga total de `wp-content/cache/*` y `wp-content/wpo-cache/*`.
2. Cambio de `WP_CACHE` a `false` en `wp-config.php` para neutralizar rutas locales de Windows.
3. Verificación e inyección del Blindaje Anti-Hello World si faltara.

### Capa 3: Protocolo Post-Restauración en el Hosting (Las 3 Reglas de Oro)
Tras completar la restauración con WPvivid en el servidor de destino:
1. **Regla 1 (Enlaces permanentes):** Ir a **Ajustes > Enlaces permanentes** y pulsar **"Guardar cambios"** (esto regenera el archivo `.htaccess` en Linux y vacía las reglas de reescritura en memoria).
2. **Regla 2 (Purgar Caché de Servidor):** En la barra superior de WordPress o en el panel del hosting (Hostinger / cPanel), pulsar **"Purgar Todo"** (Purge All) en LiteSpeed Cache o Caché de Hostinger.
3. **Regla 3 (Vaciar Object Cache):** Si el hosting tiene activo **Redis Cache** o **Memcached**, ir al panel de Hostinger o al plugin de Redis y pulsar **"Flush Object Cache"**.

---

## 3. Guía Paso a Paso para el Usuario

### Paso 1: En tu Entorno Local
1. Asegúrate de tener la web completa y funcional.
2. Abre la terminal y ejecuta:
   ```powershell
   python "skills/web-corporativa-conversion-wp/scripts/prepare_wpvivid_export.py" --site-dir "webs/<tu-web>"
   ```
3. Ingresa al WP-Admin local del sitio (`/pc-admin` o `/wp-admin`).
4. Ve a **WPvivid Backup Plugin** > pestaña **Copia de seguridad y restauración**.
5. Selecciona:
   - **Base de datos + Archivos de WordPress** (o Temas + Plugins + Subidas + Base de datos).
6. Haz clic en **Hacer copia de seguridad ahora**.
7. Una vez terminada, descarga el archivo `.zip` resultante a tu equipo.

### Paso 2: En tu Hosting de Producción
1. Crea una instalación limpia de WordPress en blanco desde el panel de tu hosting (Hostinger, cPanel, etc.).
2. Accede al WP-Admin de esa instalación nueva.
3. Ve a **Plugins > Añadir nuevo**, busca e instala **WPvivid Backup & Migration**, y actívalo.
4. En WPvivid, ve a la pestaña **Subir copia de seguridad** (Upload Backup) y sube el archivo `.zip` descargado en el Paso 1.
5. Una vez subido, en la lista inferior de backups haz clic en **Restaurar** (Restore).
6. Confirma la restauración y espera a que la barra llegue al 100% y diga "Restore completed successfully".

### Paso 3: Protocolo de Cierre (1 Minuto)
1. Inicia sesión en el WP-Admin restaurado.
2. Ve a **Ajustes > Enlaces permanentes** y haz clic en **Guardar cambios**.
3. Si estás en Hostinger, haz clic en el icono de rayo superior **LiteSpeed / Hostinger Cache** > **Purgar todo**.
4. ¡Listo! Abre una pestaña en modo incógnito o en tu celular: la web corporativa cargará perfectamente, de forma persistente y nunca más volverá a mostrar "Hello World".
