<?php

namespace Horsavia\FoalCoat;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const EDITOR_SCRIPT = 'horsavia-foal-coat-editor';

add_action(
	'init',
	function () {
		wp_register_script( EDITOR_SCRIPT, plugins_url( 'block/index.js', FILE ), array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element' ), VERSION, true );
		register_block_type( dirname( FILE ) . '/block' );
	}
);

add_action(
	'enqueue_block_editor_assets',
	function () {
		$settings = array(
			'stallions' => array_map(
				function ( $stallion ) {
					return array(
						'id'   => $stallion->ID,
						'name' => $stallion->post_title,
					);
				},
				stallions()
			),
			'modes'     => array_map(
				function ( $value, $label ) {
					return array(
						'value' => $value,
						'label' => $label,
					);
				},
				array_keys( modes() ),
				modes()
			),
			'labels'    => array(
				'title'        => __( 'Foal coat calculator', 'horsavia-foal-coat' ),
				'mode'         => __( 'Mode', 'horsavia-foal-coat' ),
				'stallion'     => __( 'Stallion selected on load', 'horsavia-foal-coat' ),
				'pageStallion' => __( 'Stallion of the page, otherwise the first one', 'horsavia-foal-coat' ),
				'preview'      => __( 'Visitors see the calculator on the published page.', 'horsavia-foal-coat' ),
				'empty'        => __( 'Add a stallion under Foal coat in the admin menu first.', 'horsavia-foal-coat' ),
			),
		);
		wp_add_inline_script( EDITOR_SCRIPT, 'window.horsaviaFoalCoat = ' . wp_json_encode( $settings ) . ';', 'before' );
	}
);
