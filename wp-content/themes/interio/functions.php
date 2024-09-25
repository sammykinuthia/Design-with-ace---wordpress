<?php
function interio_css() {
	$parent_style = 'decorme-parent-style';
	wp_enqueue_style( $parent_style, get_template_directory_uri() . '/style.css' );
	wp_enqueue_style( 'interio-style', get_stylesheet_uri(), array( $parent_style ));

	wp_enqueue_style('interio-responsive',get_stylesheet_directory_uri().'/assets/css/responsive.css');
	wp_dequeue_style('decorme-responsive');
}
add_action( 'wp_enqueue_scripts', 'interio_css',999);

/**
 * Import Options From Parent Theme
 *
 */
function interio_parent_theme_options() {
	$decorme_mods = get_option( 'theme_mods_decorme' );
	if ( ! empty( $decorme_mods ) ) {
		foreach ( $decorme_mods as $decorme_mod_k => $decorme_mod_v ) {
			set_theme_mod( $decorme_mod_k, $decorme_mod_v );
		}
	}
}
add_action( 'after_switch_theme', 'interio_parent_theme_options' );

require( get_stylesheet_directory() . '/inc/customizer/customizer-pro/class-customize.php');