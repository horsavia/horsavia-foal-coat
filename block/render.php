<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

printf(
	'<div %s>%s</div>',
	wp_kses_data( get_block_wrapper_attributes() ),
	wp_kses( \Horsavia\FoalCoat\render( (int) $attributes['stallion'], $attributes['mode'], in_array( $attributes['align'] ?? '', array( 'wide', 'full' ), true ) ), \Horsavia\FoalCoat\allowed_html() )
);
