<?php

namespace Horsavia\FoalCoat;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function robes() {
	return array(
		'chestnut'          => __( 'Chestnut', 'horsavia-foal-coat' ),
		'bay'               => __( 'Bay', 'horsavia-foal-coat' ),
		'black'             => __( 'Black', 'horsavia-foal-coat' ),
		'grey'              => __( 'Grey', 'horsavia-foal-coat' ),
		'pie'               => __( 'Tobiano pinto', 'horsavia-foal-coat' ),
		'palomino'          => __( 'Palomino', 'horsavia-foal-coat' ),
		'isabelle'          => __( 'Buckskin', 'horsavia-foal-coat' ),
		'souris'            => __( 'Grullo', 'horsavia-foal-coat' ),
		'aubere'            => __( 'Red roan', 'horsavia-foal-coat' ),
		'rouan'             => __( 'Bay roan', 'horsavia-foal-coat' ),
		'rouan-noir'        => __( 'Blue roan', 'horsavia-foal-coat' ),
		'bay-dun'           => __( 'Bay dun', 'horsavia-foal-coat' ),
		'chestnut-dun'      => __( 'Red dun', 'horsavia-foal-coat' ),
		'pie-overo'         => __( 'Frame overo pinto', 'horsavia-foal-coat' ),
		'cremello'          => __( 'Cremello', 'horsavia-foal-coat' ),
		'perlino'           => __( 'Perlino', 'horsavia-foal-coat' ),
		'smoky-black'       => __( 'Smoky black', 'horsavia-foal-coat' ),
		'smoky-cream'       => __( 'Smoky cream', 'horsavia-foal-coat' ),
		'gold-champagne'    => __( 'Gold champagne', 'horsavia-foal-coat' ),
		'amber-champagne'   => __( 'Amber champagne', 'horsavia-foal-coat' ),
		'classic-champagne' => __( 'Classic champagne', 'horsavia-foal-coat' ),
		'bay-silver'        => __( 'Silver bay', 'horsavia-foal-coat' ),
		'black-silver'      => __( 'Silver black', 'horsavia-foal-coat' ),
	);
}

function underlying_robes() {
	return array_intersect_key(
		robes(),
		array_flip( array( 'chestnut', 'bay', 'black', 'palomino', 'isabelle', 'cremello', 'perlino', 'smoky-black' ) )
	);
}

function loci() {
	return array(
		'E'  => array( __( 'Extension', 'horsavia-foal-coat' ), 'e', 'E' ),
		'A'  => array( __( 'Agouti', 'horsavia-foal-coat' ), 'a', 'A' ),
		'Cr' => array( __( 'Cream', 'horsavia-foal-coat' ), 'n', 'Cr' ),
		'Ch' => array( __( 'Champagne', 'horsavia-foal-coat' ), 'n', 'Ch' ),
		'Z'  => array( __( 'Silver', 'horsavia-foal-coat' ), 'n', 'Z' ),
		'D'  => array( __( 'Dun', 'horsavia-foal-coat' ), 'n', 'D' ),
		'G'  => array( __( 'Grey', 'horsavia-foal-coat' ), 'n', 'G' ),
		'Rn' => array( __( 'Roan', 'horsavia-foal-coat' ), 'n', 'Rn' ),
		'TO' => array( __( 'Tobiano', 'horsavia-foal-coat' ), 'n', 'TO' ),
		'O'  => array( __( 'Frame overo', 'horsavia-foal-coat' ), 'n', 'O' ),
	);
}

function notation( $recessive, $dominant, $copies ) {
	if ( 2 === $copies ) {
		return "$dominant/$dominant";
	}
	return 1 === $copies ? "$dominant/$recessive" : "$recessive/$recessive";
}

function coat_of( $post_id ) {
	$coat = get_post_meta( $post_id, COAT_META, true );
	return is_array( $coat ) ? $coat : array();
}

function sanitize_coat( $input ) {
	$robes      = robes();
	$underlying = underlying_robes();
	$pick       = function ( $key, $allowed ) use ( $input ) {
		$value = isset( $input[ $key ] ) ? sanitize_key( $input[ $key ] ) : '';
		return isset( $allowed[ $value ] ) ? $value : '';
	};
	$tests      = array();
	foreach ( array_keys( loci() ) as $locus ) {
		$copies = isset( $input['tests'][ $locus ] ) ? $input['tests'][ $locus ] : '';
		if ( in_array( $copies, array( '0', '1', '2' ), true ) ) {
			$tests[ $locus ] = (int) $copies;
		}
	}
	$booking    = isset( $input['booking'] ) ? esc_url_raw( trim( $input['booking'] ), array( 'http', 'https' ) ) : '';
	return array(
		'booking'    => $booking,
		'robe'       => $pick( 'robe', $robes ),
		'underlying' => $pick( 'underlying', $underlying ),
		'sire'       => $pick( 'sire', $robes ),
		'dam'        => $pick( 'dam', $robes ),
		'tests'      => $tests,
	);
}
