<?php
/**
 * Plugin Name: Tienda Core
 * Description: Personalizaciones propias de la tienda.
 * Version: 0.1.0
 * Requires PHP: 8.1
 * Requires Plugins: woocommerce
 */

defined( 'ABSPATH' ) || exit;

// Carga cada archivo de includes/
foreach ( glob( __DIR__ . '/includes/*.php' ) as $archivo ) {
	require_once $archivo;
}
