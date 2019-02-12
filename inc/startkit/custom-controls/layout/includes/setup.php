<?php
/**
 * Setup
**/

/* === Load front end styles === */
add_action( 'wp_enqueue_scripts', 'specia_layout_scripts' );

/**
 * Enqueue Scripts
 */
function specia_layout_scripts(){
	wp_enqueue_style( 'fx-share-icon', specia_layout_URL . 'assets/fx-share-icons/fx-share-icons.css' );
	wp_enqueue_style( 'fx-share', specia_layout_URL . 'assets/fx-share.css', array( 'fx-share-icon' ) );
}

/* === Add share buttons in excerpt and content === */
if( apply_filters( 'specia_layout_display', true ) ){
	add_filter( 'the_excerpt', 'specia_layout_filter_excerpt', 99 );
	add_filter( 'the_content', 'specia_layout_filter_content', 99 );
}


/**
 * Add sharing button by filtering content on singular pages.
 */
function specia_layout_filter_excerpt( $excerpt ){

	/* Check settings. */
	$data = get_option( 'fx_share' );
	$options = array();
	if( isset( $data['options'] ) || ! empty( $data['options'] ) ){
		$options = explode( ',', $data['options'] );
	};

	/* filter excerpt. */
	$current_post_type = get_post_type();
	if( !is_singular() && in_array( 'index', $options ) && is_main_query() && 'attachment' != $current_post_type ){
		$excerpt .= fx_share();
	}
	return $excerpt;
}

/**
 * Add sharing button by filtering content on singular pages.
 */
function specia_layout_filter_content( $content ){

	/* Check settings. */
	$data = get_option( 'fx_share' );
	$options = array();
	if( isset( $data['options'] ) || ! empty( $data['options'] ) ){
		$options = explode( ',', $data['options'] );
	};
	$display = in_array( 'index', $options ) ? true : is_singular();

	/* Filter content. */
	if( $display && is_main_query() ){
		$content .= fx_share();
	}
	return $content;
}
