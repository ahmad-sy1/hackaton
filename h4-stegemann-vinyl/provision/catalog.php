<?php
/**
 * Genres and the demo catalogue (15 records). Run with: wp eval-file /provision/catalog.php
 * Idempotent: genres are matched on slug, records on SKU.
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::error( 'WooCommerce is not active.' );
}

$log = static function ( $message ) {
	WP_CLI::log( '  ' . $message );
};

/* ------------------------------------------------------------------- genres */

$genres = array(
	'rock'            => 'Rock',
	'jazz'            => 'Jazz',
	'soul-funk'       => 'Soul & funk',
	'hip-hop'         => 'Hip-hop',
	'nederlandstalig' => 'Nederlandstalig',
	'klassiek'        => 'Klassiek',
);

$genre_ids = array();
$position  = 0;
foreach ( $genres as $slug => $name ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	if ( ! $term ) {
		$created = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
		if ( is_wp_error( $created ) ) {
			WP_CLI::error( $created->get_error_message() );
		}
		$term = get_term( $created['term_id'], 'product_cat' );
		$log( sprintf( 'Genre "%s" created.', $name ) );
	}
	$genre_ids[ $slug ] = (int) $term->term_id;
	// Keeps the shop and the menu in the order of the design document.
	update_term_meta( (int) $term->term_id, 'order', ++$position );
}

/* ------------------------------------------------------------------ records */

$records = array(
	array( 'SV-0001', 'Pink Floyd', 'The Dark Side of the Moon', 1973, 'Harvest', 'Nieuw', '32.99', 3, 'rock' ),
	array( 'SV-0002', 'Fleetwood Mac', 'Rumours', 1977, 'Warner Bros.', 'Nieuw', '29.99', 4, 'rock' ),
	array( 'SV-0003', 'The Doors', 'L.A. Woman', 1971, 'Elektra', 'Tweedehands – VG+', '18.50', 1, 'rock' ),
	array( 'SV-0004', 'Nirvana', 'Nevermind', 1991, 'DGC', 'Nieuw', '27.99', 0, 'rock' ),
	array( 'SV-0005', 'Led Zeppelin', 'Led Zeppelin IV', 1971, 'Atlantic', 'Tweedehands – VG', '21.00', 2, 'rock' ),
	array( 'SV-0006', 'Miles Davis', 'Kind of Blue', 1959, 'Columbia', 'Nieuw', '28.50', 2, 'jazz' ),
	array( 'SV-0007', 'John Coltrane', 'A Love Supreme', 1965, 'Impulse!', 'Tweedehands – VG+', '24.00', 2, 'jazz' ),
	array( 'SV-0008', 'Dave Brubeck Quartet', 'Time Out', 1959, 'Columbia', 'Tweedehands – Mint', '26.50', 1, 'jazz' ),
	array( 'SV-0009', 'Marvin Gaye', "What's Going On", 1971, 'Tamla', 'Nieuw', '26.99', 3, 'soul-funk' ),
	array( 'SV-0010', 'Stevie Wonder', 'Innervisions', 1973, 'Tamla', 'Tweedehands – VG+', '22.50', 2, 'soul-funk' ),
	array( 'SV-0011', 'A Tribe Called Quest', 'The Low End Theory', 1991, 'Jive', 'Nieuw', '28.99', 2, 'hip-hop' ),
	array( 'SV-0012', 'Nas', 'Illmatic', 1994, 'Columbia', 'Tweedehands – Mint', '31.00', 1, 'hip-hop' ),
	array( 'SV-0013', 'Doe Maar', 'Skunk', 1981, 'Sky', 'Tweedehands – VG+', '17.50', 2, 'nederlandstalig' ),
	array( 'SV-0014', 'De Dijk', 'Nooit Genoeg', 1987, 'Mercury', 'Tweedehands – VG', '14.95', 1, 'nederlandstalig' ),
	array( 'SV-0015', 'Glenn Gould', 'Bach: The Goldberg Variations', 1981, 'CBS Masterworks', 'Nieuw', '24.99', 2, 'klassiek' ),
);

$format     = 'LP 12"';
$conditions = array( 'Nieuw', 'Tweedehands – Mint', 'Tweedehands – VG+', 'Tweedehands – VG' );

/**
 * Build the six visible product attributes in the order of the design document.
 */
$build_attributes = static function ( array $values ) {
	$attributes = array();
	$position   = 0;
	foreach ( $values as $label => $value ) {
		$attribute = new WC_Product_Attribute();
		$attribute->set_id( 0 );
		$attribute->set_name( $label );
		$attribute->set_options( array( (string) $value ) );
		$attribute->set_position( $position++ );
		$attribute->set_visible( true );
		$attribute->set_variation( false );
		$attributes[] = $attribute;
	}
	return $attributes;
};

foreach ( $records as $record ) {
	list( $sku, $artist, $album, $year, $label, $condition, $price, $stock, $genre ) = $record;

	if ( ! in_array( $condition, $conditions, true ) ) {
		WP_CLI::error( sprintf( '%s has an unknown condition "%s".', $sku, $condition ) );
	}

	$existing_id = wc_get_product_id_by_sku( $sku );
	$product     = $existing_id ? wc_get_product( $existing_id ) : new WC_Product_Simple();

	// The product name is always "Artist – Album", so searching on an artist works
	// without an extra plugin (WooCommerce searches name and description).
	$product->set_name( $artist . ' – ' . $album );
	$product->set_sku( $sku );
	$product->set_status( 'publish' );
	$product->set_catalog_visibility( 'visible' );
	$product->set_regular_price( $price );
	$product->set_tax_status( 'taxable' );
	$product->set_tax_class( '' );
	$product->set_short_description( sprintf( 'Staat: %s · %s', $condition, $format ) );
	$product->set_description(
		sprintf(
			'%s van %s, uitgebracht in %d op %s. Formaat: %s. Staat: %s.',
			$album,
			$artist,
			$year,
			$label,
			$format,
			$condition
		)
	);
	$product->set_manage_stock( true );
	$product->set_stock_quantity( $stock );
	$product->set_backorders( 'no' );
	$product->set_sold_individually( false );
	$product->set_reviews_allowed( false );
	// One genre per record (business rule from the ERD).
	$product->set_category_ids( array( $genre_ids[ $genre ] ) );
	$product->set_attributes(
		$build_attributes(
			array(
				'Artiest' => $artist,
				'Album'   => $album,
				'Jaar'    => $year,
				'Label'   => $label,
				'Formaat' => $format,
				'Staat'   => $condition,
			)
		)
	);
	$product->save();

	$log( sprintf( '%s %s %s (%s, EUR %s, voorraad %d)', $existing_id ? 'updated' : 'created', $sku, $product->get_name(), $genres[ $genre ], $price, $stock ) );
}

wc_delete_product_transients();

WP_CLI::success( sprintf( 'catalog.php done: %d genres, %d records.', count( $genres ), count( $records ) ) );
