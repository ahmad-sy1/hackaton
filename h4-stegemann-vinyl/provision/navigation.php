<?php
/**
 * Menus for Stegemann Vinyl. Run with: wp eval-file /provision/navigation.php
 * Idempotent: an existing menu is emptied and rebuilt, so the order always matches the design.
 */

defined( 'ABSPATH' ) || exit;

$log = static function ( $message ) {
	WP_CLI::log( '  ' . $message );
};

/**
 * Return an empty menu with this name, creating it when needed.
 */
$reset_menu = static function ( $name ) use ( $log ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			WP_CLI::error( $menu_id->get_error_message() );
		}
		$log( sprintf( 'Menu "%s" created (#%d).', $name, $menu_id ) );
		return (int) $menu_id;
	}

	foreach ( wp_get_nav_menu_items( $menu->term_id ) ?: array() as $item ) {
		wp_delete_post( $item->ID, true );
	}
	$log( sprintf( 'Menu "%s" emptied and rebuilt (#%d).', $name, $menu->term_id ) );
	return (int) $menu->term_id;
};

/* -------------------------------------------------------------- main menu */

$main_menu_id = $reset_menu( 'Hoofdmenu' );
$order        = 0;

$shop_page_id      = (int) get_option( 'woocommerce_shop_page_id' );
$myaccount_page_id = (int) get_option( 'woocommerce_myaccount_page_id' );

$shop_item_id = wp_update_nav_menu_item(
	$main_menu_id,
	0,
	array(
		'menu-item-title'     => 'Winkel',
		'menu-item-object'    => 'page',
		'menu-item-object-id' => $shop_page_id,
		'menu-item-type'      => 'post_type',
		'menu-item-status'    => 'publish',
		'menu-item-position'  => ++$order,
	)
);

// The six genres in the order of the design document.
foreach ( array( 'rock', 'jazz', 'soul-funk', 'hip-hop', 'nederlandstalig', 'klassiek' ) as $slug ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	if ( ! $term ) {
		WP_CLI::error( sprintf( 'Genre "%s" not found; run catalog.php first.', $slug ) );
	}
	wp_update_nav_menu_item(
		$main_menu_id,
		0,
		array(
			'menu-item-title'     => $term->name,
			'menu-item-object'    => 'product_cat',
			'menu-item-object-id' => (int) $term->term_id,
			'menu-item-type'      => 'taxonomy',
			'menu-item-status'    => 'publish',
			'menu-item-parent-id' => $shop_item_id,
			'menu-item-position'  => ++$order,
		)
	);
}

wp_update_nav_menu_item(
	$main_menu_id,
	0,
	array(
		'menu-item-title'     => 'Forum',
		'menu-item-url'       => home_url( '/' . bbp_get_root_slug() . '/' ),
		'menu-item-type'      => 'custom',
		'menu-item-status'    => 'publish',
		'menu-item-position'  => ++$order,
	)
);

wp_update_nav_menu_item(
	$main_menu_id,
	0,
	array(
		'menu-item-title'     => 'Mijn account',
		'menu-item-object'    => 'page',
		'menu-item-object-id' => $myaccount_page_id,
		'menu-item-type'      => 'post_type',
		'menu-item-status'    => 'publish',
		'menu-item-position'  => ++$order,
	)
);

$log( 'Main menu: Winkel (6 genres), Forum, Mijn account.' );

/* ------------------------------------------------------------ footer menu */

$footer_menu_id = $reset_menu( 'Footermenu' );
$order          = 0;

foreach ( array(
	'algemene-voorwaarden' => 'Algemene voorwaarden',
	'privacyverklaring'    => 'Privacyverklaring',
	'forumregels'          => 'Forumregels',
	'contact'              => 'Contact',
) as $slug => $title ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	if ( ! $page ) {
		WP_CLI::error( sprintf( 'Page "%s" not found; run pages.php first.', $slug ) );
	}
	wp_update_nav_menu_item(
		$footer_menu_id,
		0,
		array(
			'menu-item-title'     => $title,
			'menu-item-object'    => 'page',
			'menu-item-object-id' => (int) $page->ID,
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-position'  => ++$order,
		)
	);
}
$log( 'Footer menu: 4 pages.' );

/* -------------------------------------------------------- menu locations */

// Storefront locations: primary (desktop header) and handheld (mobile header).
$locations             = (array) get_theme_mod( 'nav_menu_locations', array() );
$locations['primary']  = $main_menu_id;
$locations['handheld'] = $main_menu_id;
set_theme_mod( 'nav_menu_locations', $locations );
$log( 'Main menu placed in the primary and handheld locations.' );

/* ------------------------------------------- footer menu as footer widget */

$widgets = (array) get_option( 'widget_nav_menu', array() );

$instance = 0;
foreach ( $widgets as $key => $value ) {
	if ( is_array( $value ) && isset( $value['nav_menu'] ) && (int) $value['nav_menu'] === $footer_menu_id ) {
		$instance = (int) $key;
		break;
	}
}
if ( ! $instance ) {
	$numeric  = array_filter( array_keys( $widgets ), 'is_numeric' );
	$instance = $numeric ? max( $numeric ) + 1 : 1;
}

$widgets[ $instance ] = array(
	'title'    => '',
	'nav_menu' => $footer_menu_id,
);
$widgets['_multiwidget'] = 1;
update_option( 'widget_nav_menu', $widgets );

$sidebars = (array) get_option( 'sidebars_widgets', array() );
$sidebars['footer-1'] = array( 'nav_menu-' . $instance );
update_option( 'sidebars_widgets', $sidebars );
$log( sprintf( 'Footer menu placed in footer-1 as nav_menu-%d.', $instance ) );

WP_CLI::success( 'navigation.php done.' );
