<?php

namespace Horsavia\FoalCoat;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	function () {
		register_post_type(
			STALLION,
			array(
				'labels'       => array(
					'name'          => __( 'Stallions', 'horsavia-foal-coat' ),
					'singular_name' => __( 'Stallion', 'horsavia-foal-coat' ),
					'add_new_item'  => __( 'Add a stallion', 'horsavia-foal-coat' ),
					'edit_item'     => __( 'Edit stallion', 'horsavia-foal-coat' ),
					'search_items'  => __( 'Search stallions', 'horsavia-foal-coat' ),
					'not_found'     => __( 'No stallion yet.', 'horsavia-foal-coat' ),
					'menu_name'     => __( 'Foal coat', 'horsavia-foal-coat' ),
				),
				'public'       => false,
				'show_ui'      => true,
				'menu_icon'    => 'dashicons-art',
				'supports'     => array( 'title' ),
				'show_in_rest' => false,
			)
		);
	}
);

add_filter(
	'enter_title_here',
	function ( $title, $post ) {
		return STALLION === $post->post_type ? __( 'Stallion name', 'horsavia-foal-coat' ) : $title;
	},
	10,
	2
);

add_action(
	'add_meta_boxes_' . STALLION,
	function () {
		add_meta_box( 'horsavia-foal-coat-genetics', __( 'Coat and genetics', 'horsavia-foal-coat' ), __NAMESPACE__ . '\render_coat_box', STALLION, 'normal', 'high' );
	}
);

function robe_select( $name, $value, $options, $empty_label ) {
	printf( '<select name="%s" id="%s">', esc_attr( "horsavia_foal_coat[$name]" ), esc_attr( "horsavia-foal-coat-$name" ) );
	if ( null !== $empty_label ) {
		printf( '<option value="">%s</option>', esc_html( $empty_label ) );
	}
	foreach ( $options as $id => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $id ), selected( $value, $id, false ), esc_html( $label ) );
	}
	echo '</select>';
}

function render_coat_box( $post ) {
	$coat    = coat_of( $post->ID );
	$value   = function ( $key ) use ( $coat ) {
		return isset( $coat[ $key ] ) ? $coat[ $key ] : '';
	};
	$unknown = __( 'Unknown', 'horsavia-foal-coat' );
	wp_nonce_field( 'horsavia_foal_coat_save', 'horsavia_foal_coat_nonce' );
	?>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row"><label for="horsavia-foal-coat-robe"><?php esc_html_e( 'Coat', 'horsavia-foal-coat' ); ?></label></th>
			<td><?php robe_select( 'robe', $value( 'robe' ), robes(), null ); ?></td>
		</tr>
		<tr>
			<th scope="row"><label for="horsavia-foal-coat-underlying"><?php esc_html_e( 'Coat under the grey or the patches', 'horsavia-foal-coat' ); ?></label></th>
			<td>
				<?php robe_select( 'underlying', $value( 'underlying' ), underlying_robes(), $unknown ); ?>
				<p class="description"><?php esc_html_e( 'Only for a grey (coat at birth) or a pinto (coat of the coloured areas).', 'horsavia-foal-coat' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="horsavia-foal-coat-booking"><?php esc_html_e( 'Booking page', 'horsavia-foal-coat' ); ?></label></th>
			<td>
				<input type="url" class="regular-text" name="horsavia_foal_coat[booking]" id="horsavia-foal-coat-booking" value="<?php echo esc_attr( $value( 'booking' ) ); ?>" placeholder="https://">
				<p class="description"><?php esc_html_e( 'Optional. The "Book a breeding" button opens this page; without it, it shows your contact details.', 'horsavia-foal-coat' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="horsavia-foal-coat-sire"><?php esc_html_e( 'Sire coat', 'horsavia-foal-coat' ); ?></label></th>
			<td><?php robe_select( 'sire', $value( 'sire' ), robes(), $unknown ); ?></td>
		</tr>
		<tr>
			<th scope="row"><label for="horsavia-foal-coat-dam"><?php esc_html_e( 'Dam coat', 'horsavia-foal-coat' ); ?></label></th>
			<td><?php robe_select( 'dam', $value( 'dam' ), robes(), $unknown ); ?></td>
		</tr>
	</table>
	<h3><?php esc_html_e( 'Genetic tests', 'horsavia-foal-coat' ); ?></h3>
	<p class="description"><?php esc_html_e( 'Fill in only the results of a laboratory test. The calculator works out the rest from the coats.', 'horsavia-foal-coat' ); ?></p>
	<table class="form-table" role="presentation">
		<?php
		foreach ( loci() as $locus => list( $label, $recessive, $dominant ) ) :
			$tested = isset( $coat['tests'][ $locus ] ) ? $coat['tests'][ $locus ] : null;
			?>
			<tr>
				<th scope="row"><label for="<?php echo esc_attr( "horsavia-foal-coat-test-$locus" ); ?>"><?php echo esc_html( "$label ($locus)" ); ?></label></th>
				<td>
					<select name="<?php echo esc_attr( "horsavia_foal_coat[tests][$locus]" ); ?>" id="<?php echo esc_attr( "horsavia-foal-coat-test-$locus" ); ?>">
						<option value=""><?php esc_html_e( 'Not tested', 'horsavia-foal-coat' ); ?></option>
						<?php foreach ( array( 0, 1, 2 ) as $copies ) : ?>
							<option value="<?php echo esc_attr( $copies ); ?>"<?php selected( $tested, $copies ); ?>><?php echo esc_html( notation( $recessive, $dominant, $copies ) ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
	<?php
}

add_action(
	'save_post_' . STALLION,
	function ( $post_id ) {
		if ( ! isset( $_POST['horsavia_foal_coat_nonce'], $_POST['horsavia_foal_coat'] ) ) {
			return;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['horsavia_foal_coat_nonce'] ) ), 'horsavia_foal_coat_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$input = map_deep( wp_unslash( (array) $_POST['horsavia_foal_coat'] ), 'sanitize_text_field' );
		update_post_meta( $post_id, COAT_META, sanitize_coat( $input ) );
	}
);

add_filter(
	'manage_' . STALLION . '_posts_columns',
	function ( $columns ) {
		$added = array(
			'horsavia_coat'      => __( 'Coat', 'horsavia-foal-coat' ),
			'horsavia_shortcode' => __( 'Shortcode', 'horsavia-foal-coat' ),
		);
		return array_slice( $columns, 0, 2, true ) + $added + array_slice( $columns, 2, null, true );
	}
);

add_action(
	'manage_' . STALLION . '_posts_custom_column',
	function ( $column, $post_id ) {
		if ( 'horsavia_shortcode' === $column ) {
			printf( '<code>[%s stallion="%d"]</code>', esc_html( SHORTCODE ), (int) $post_id );
			return;
		}
		if ( 'horsavia_coat' !== $column ) {
			return;
		}
		$coat  = coat_of( $post_id );
		$robes = robes();
		echo esc_html( isset( $coat['robe'], $robes[ $coat['robe'] ] ) ? $robes[ $coat['robe'] ] : '' );
	},
	10,
	2
);
