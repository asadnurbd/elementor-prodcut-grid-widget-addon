<?php
/**
 * Plugin Name: My Elementor Product Grid
 * Description: Custom Elementor widget displaying a WooCommerce product grid.
 * Version: 0.1
 * Author: You
 */

if ( ! defined( 'ABSPATH' ) ) exit;


/**
 * Register Elementor test widgets.
 */

function product_grid_widget( $widgets_manager ) {

	require_once( __DIR__ . '/includes/product-grid-widget.php' );
	require_once( __DIR__ . '/includes/widget-product-grid-color.php' );
	$widgets_manager->register( new \MEPG_Product_Grid_Widget( ));
    $widgets_manager->register( new \Elementor_Product_Grid_Color() );

}
add_action( 'elementor/widgets/register', 'product_grid_widget' );


/**
 * Register scripts and styles for Elementor test widgets.
 */
function mepg_enqueue_assets() {

	/* Scripts */
	wp_register_script( 'mepg-grid-script', plugins_url( 'assets/js/product-grid.js', __FILE__ ) );

	/* Styles */
	wp_register_style( 'mepg-grid-style', plugins_url( 'assets/css/product-grid.css', __FILE__ ) );
	
}
add_action( 'wp_enqueue_scripts', 'mepg_enqueue_assets' );

// function  product_grid_widget() {
//     // Make sure Elementor and its base class are loaded
//     if ( ! did_action('elementor/loaded') || ! class_exists('\Elementor\Widget_Base') ) {
//         return;
//     }

//     require_once __DIR__ . '/includes/product-grid-widget.php';

//     	\Elementor\Plugin::instance()->widgets_manager->register( new \MEPG_Product_Grid_Widget() );

//     // \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \MEPG_Product_Grid_Widget() );
// }
// add_action( 'elementor/widgets/register', 'product_grid_widget' );

// Enqueue styles only if needed for frontend
// function mepg_enqueue_assets() {
//     wp_enqueue_style( 'mepg-grid-style', plugins_url('assets/css/product-grid.css', __FILE__) );
// }
// add_action( 'wp_enqueue_scripts', 'mepg_enqueue_assets' );


add_action('wp_enqueue_scripts', function() {
    wp_enqueue_script(
        'color-switch',
        plugins_url('/assets/js/color-switch.js', __FILE__),
        ['jquery'],
        '1.0',
        true
    );
});