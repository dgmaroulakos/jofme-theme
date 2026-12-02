<?php
/**
 * Cart + checkout layout (WoodMart jewellery-inspired, Jofme tokens).
 *
 * @package Jofme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue cart/checkout styles on relevant screens.
 */
function jofme_checkout_assets() {
	if ( ! function_exists( 'is_cart' ) || ( ! is_cart() && ! is_checkout() ) ) {
		return;
	}

	wp_enqueue_style(
		'jofme-checkout',
		JOFME_URI . '/assets/css/checkout.css',
		array( 'jofme-woocommerce' ),
		JOFME_VERSION
	);

	wp_enqueue_script(
		'jofme-checkout',
		JOFME_URI . '/assets/js/checkout.js',
		array(),
		JOFME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'jofme_checkout_assets', 40 );

/**
 * Body class for cart / checkout / order-received.
 *
 * @param array $classes Classes.
 * @return array
 */
function jofme_checkout_body_class( $classes ) {
	if ( ! function_exists( 'is_cart' ) ) {
		return $classes;
	}
	if ( is_cart() || is_checkout() ) {
		$classes[] = 'jofme-checkout-layout';
	}
	return $classes;
}
add_filter( 'body_class', 'jofme_checkout_body_class' );

/**
 * Cart → Checkout → Complete progress strip.
 *
 * @param string $current cart|checkout|complete.
 */
function jofme_checkout_progress( $current = '' ) {
	if ( ! $current ) {
		if ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) {
			$current = 'complete';
		} elseif ( function_exists( 'is_checkout' ) && is_checkout() ) {
			$current = 'checkout';
		} else {
			$current = 'cart';
		}
	}

	$steps = array(
		'cart'     => array(
			'label' => __( 'Καλάθι', 'jofme' ),
			'url'   => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
		),
		'checkout' => array(
			'label' => __( 'Ολοκλήρωση αγοράς', 'jofme' ),
			'url'   => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '',
		),
		'complete' => array(
			'label' => __( 'Ολοκληρώθηκε', 'jofme' ),
			'url'   => '',
		),
	);

	$order = array_keys( $steps );
	$pos   = array_search( $current, $order, true );
	if ( false === $pos ) {
		$pos = 0;
	}

	echo '<nav class="jofme-checkout-progress" aria-label="' . esc_attr__( 'Checkout progress', 'jofme' ) . '">';
	foreach ( $order as $index => $key ) {
		$step    = $steps[ $key ];
		$classes = array( 'jofme-checkout-progress__step' );
		if ( $index < $pos ) {
			$classes[] = 'is-done';
		}
		if ( $index === $pos ) {
			$classes[] = 'is-current';
		}

		if ( $index > 0 ) {
			echo '<span class="jofme-checkout-progress__sep" aria-hidden="true">→</span>';
		}

		echo '<span class="' . esc_attr( implode( ' ', $classes ) ) . '">';
		if ( $index < $pos && $step['url'] ) {
			echo '<a href="' . esc_url( $step['url'] ) . '">' . esc_html( $step['label'] ) . '</a>';
		} else {
			echo esc_html( $step['label'] );
		}
		echo '</span>';
	}
	echo '</nav>';
}

/**
 * Progress on cart.
 */
function jofme_cart_progress() {
	jofme_checkout_progress( 'cart' );
}
add_action( 'woocommerce_before_cart', 'jofme_cart_progress', 3 );

/**
 * Progress on checkout (not thank-you).
 */
function jofme_checkout_form_progress() {
	if ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) {
		return;
	}
	jofme_checkout_progress( 'checkout' );
}
add_action( 'woocommerce_before_checkout_form', 'jofme_checkout_form_progress', 3 );

/**
 * Progress on thank-you.
 */
function jofme_order_received_progress() {
	jofme_checkout_progress( 'complete' );
}
add_action( 'woocommerce_before_thankyou', 'jofme_order_received_progress', 3 );

/**
 * Move payment under customer details (left column); keep order table sticky on the right.
 */
function jofme_checkout_relocate_payment() {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_order_received_page() ) {
		return;
	}
	remove_action( 'woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );
	add_action( 'woocommerce_checkout_after_customer_details', 'woocommerce_checkout_payment', 20 );
}
add_action( 'wp', 'jofme_checkout_relocate_payment' );

/**
 * Cross-sells under the full cart layout, not inside the sticky totals column.
 */
function jofme_cart_relocate_cross_sells() {
	remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
	add_action( 'woocommerce_after_cart', 'woocommerce_cross_sell_display', 20 );
}
add_action( 'wp', 'jofme_cart_relocate_cross_sells' );

/**
 * Quantity steppers on cart / checkout quantity fields.
 */
function jofme_checkout_quantity_steps() {
	if ( ! function_exists( 'is_cart' ) || ( ! is_cart() && ! is_checkout() ) ) {
		return;
	}
	if ( ! has_action( 'woocommerce_before_quantity_input_field', 'jofme_quantity_minus' ) ) {
		add_action( 'woocommerce_before_quantity_input_field', 'jofme_quantity_minus' );
	}
	if ( ! has_action( 'woocommerce_after_quantity_input_field', 'jofme_quantity_plus' ) ) {
		add_action( 'woocommerce_after_quantity_input_field', 'jofme_quantity_plus' );
	}
}
add_action( 'wp', 'jofme_checkout_quantity_steps' );
