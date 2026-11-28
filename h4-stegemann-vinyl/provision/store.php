<?php
/**
 * WooCommerce configuration for Stegemann Vinyl. Run with: wp eval-file /provision/store.php
 * Idempotent: every setting is written to its final value, so re-running changes nothing.
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::error( 'WooCommerce is not active.' );
}

$log = static function ( $message ) {
	WP_CLI::log( '  ' . $message );
};

/* ---------------------------------------------------------------- store base */

$options = array(
	// Demo store base; only used for tax base and store details.
	'woocommerce_store_address'                  => 'Grotestraat 1',
	'woocommerce_store_address_2'                => '',
	'woocommerce_store_city'                     => 'Nijmegen',
	'woocommerce_store_postcode'                 => '6511 AA',
	'woocommerce_default_country'                => 'NL',

	// Sell to the Netherlands only (assumption 1 in the design document).
	'woocommerce_allowed_countries'              => 'specific',
	'woocommerce_specific_allowed_countries'     => array( 'NL' ),
	'woocommerce_ship_to_countries'              => '',
	// Customer may enter a different delivery address (wireframe afrekenen).
	'woocommerce_ship_to_destination'            => 'billing',

	// Currency and Dutch number formatting.
	'woocommerce_currency'                       => 'EUR',
	'woocommerce_currency_pos'                   => 'left_space',
	'woocommerce_price_thousand_sep'             => '.',
	'woocommerce_price_decimal_sep'              => ',',
	'woocommerce_price_num_decimals'             => 2,

	// All prices are entered and shown including 21% VAT.
	'woocommerce_calc_taxes'                     => 'yes',
	'woocommerce_prices_include_tax'             => 'yes',
	'woocommerce_tax_based_on'                   => 'shipping',
	'woocommerce_shipping_tax_class'             => 'inherit',
	'woocommerce_tax_round_at_subtotal'          => 'no',
	'woocommerce_tax_display_shop'               => 'incl',
	'woocommerce_tax_display_cart'               => 'incl',
	'woocommerce_price_display_suffix'           => '',
	'woocommerce_tax_total_display'              => 'itemized',

	// Stock: always show the exact number, mail the shop on low/no stock.
	'woocommerce_manage_stock'                   => 'yes',
	'woocommerce_notify_low_stock'               => 'yes',
	'woocommerce_notify_no_stock'                => 'yes',
	'woocommerce_notify_low_stock_amount'        => '1',
	'woocommerce_notify_no_stock_amount'         => '0',
	'woocommerce_stock_email_recipient'          => 'winkel@example.com',
	'woocommerce_hide_out_of_stock_items'        => 'no',
	'woocommerce_stock_format'                   => '',

	// The meeting place is the forum, so product reviews are off.
	'woocommerce_enable_reviews'                 => 'no',
	'woocommerce_review_rating_verification_label' => 'no',
	'woocommerce_enable_review_rating'           => 'no',

	// Accounts: guest checkout allowed, customer picks their own username (privacy).
	'woocommerce_enable_guest_checkout'          => 'yes',
	'woocommerce_enable_checkout_login_reminder' => 'yes',
	'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
	'woocommerce_enable_myaccount_registration'  => 'yes',
	// Discount codes are out of scope (see the design document), so no coupon field.
	'woocommerce_enable_coupons'                 => 'no',
	'woocommerce_registration_generate_username' => 'no',
	'woocommerce_registration_generate_password' => 'no',

	// Checkout fields: data minimisation.
	'woocommerce_checkout_phone_field'           => 'optional',
	'woocommerce_checkout_company_field'         => 'hidden',
	'woocommerce_checkout_address_2_field'       => 'hidden',

	// No tracking, no marketplace suggestions, shop is live.
	'woocommerce_allow_tracking'                 => 'no',
	'woocommerce_show_marketplace_suggestions'   => 'no',
	'woocommerce_coming_soon'                    => 'no',
	'woocommerce_store_pages_only'               => 'no',
	'woocommerce_merchant_email_notifications'   => 'no',

	// Mail from the shop.
	'woocommerce_email_from_name'                => 'Stegemann Vinyl',
	'woocommerce_email_from_address'             => 'winkel@example.com',
);

foreach ( $options as $name => $value ) {
	update_option( $name, $value );
}
$log( 'General, tax, stock, account and checkout options written.' );

/* ------------------------------------------------------- data retention (AVG) */

update_option( 'woocommerce_erasure_request_removes_order_data', 'no' );
update_option( 'woocommerce_erasure_request_removes_download_data', 'no' );
update_option( 'woocommerce_delete_inactive_accounts', array( 'number' => '24', 'unit' => 'months' ) );
update_option( 'woocommerce_trash_pending_orders', array( 'number' => '1', 'unit' => 'months' ) );
update_option( 'woocommerce_trash_failed_orders', array( 'number' => '1', 'unit' => 'months' ) );
update_option( 'woocommerce_trash_cancelled_orders', array( 'number' => '1', 'unit' => 'months' ) );
update_option( 'woocommerce_anonymize_completed_orders', array( 'number' => '7', 'unit' => 'years' ) );
update_option( 'woocommerce_anonymize_refunded_orders', array( 'number' => '7', 'unit' => 'years' ) );
$log( 'Retention periods written (24 months, 1 month, 7 years).' );

/* ---------------------------------------------------------- privacy texts */

update_option(
	'woocommerce_registration_privacy_policy_text',
	'We gebruiken je gegevens om je account te beheren en je bestellingen af te handelen. Lees de [privacy_policy] en de <a href="/forumregels/">forumregels</a>.'
);
update_option(
	'woocommerce_checkout_privacy_policy_text',
	// [privacy_policy] renders as the fixed label "privacybeleid"; the design asks for
	// "privacyverklaring", so the checkout text links to the page itself.
	'Je gegevens gebruiken we alleen om je bestelling af te handelen. Lees onze <a href="/privacyverklaring/">privacyverklaring</a>.'
);
update_option(
	'woocommerce_checkout_terms_and_conditions_checkbox_text',
	'Ik heb de [terms] gelezen en ga akkoord'
);
$log( 'Privacy and terms texts written.' );

/* ------------------------------------------------------------------ VAT rate */

$existing = array();
foreach ( WC_Tax::get_rates_for_tax_class( '' ) as $rate ) {
	$existing[] = $rate->tax_rate_name;
}
if ( ! in_array( 'Btw', $existing, true ) ) {
	WC_Tax::_insert_tax_rate(
		array(
			'tax_rate_country'  => 'NL',
			'tax_rate_state'    => '',
			'tax_rate'          => '21.0000',
			'tax_rate_name'     => 'Btw',
			'tax_rate_priority' => 1,
			'tax_rate_compound' => 0,
			'tax_rate_shipping' => 1,
			'tax_rate_order'    => 0,
			'tax_rate_class'    => '',
		)
	);
	$log( 'VAT rate NL 21% "Btw" added (also over shipping).' );
} else {
	$log( 'VAT rate "Btw" already present.' );
}

/* ------------------------------------------------------- payment: BACS only */

$bacs = (array) get_option( 'woocommerce_bacs_settings', array() );
update_option(
	'woocommerce_bacs_settings',
	array_merge(
		$bacs,
		array(
			'enabled'      => 'yes',
			'title'        => 'Bankoverschrijving',
			'description'  => 'Je ontvangt de betaalgegevens per e-mail.',
			'instructions' => 'Maak het totaalbedrag over en vermeld je bestelnummer als omschrijving.',
		)
	)
);
update_option(
	'woocommerce_bacs_accounts',
	array(
		array(
			'account_name'   => 'Stegemann Vinyl (demo)',
			'account_number' => '',
			'sort_code'      => '',
			'bank_name'      => '',
			'iban'           => 'NL00 DEMO 0000 0000 00',
			'bic'            => '',
		),
	)
);

foreach ( array( 'cheque', 'cod', 'paypal' ) as $gateway ) {
	$settings = (array) get_option( 'woocommerce_' . $gateway . '_settings', array() );
	$settings['enabled'] = 'no';
	update_option( 'woocommerce_' . $gateway . '_settings', $settings );
}
update_option( 'woocommerce_gateway_order', array( 'bacs' => 0 ) );
$log( 'Bank transfer (BACS) is the only payment method.' );

/* --------------------------------------------------------------- order mail */

$new_order = (array) get_option( 'woocommerce_new_order_settings', array() );
$new_order['enabled']   = 'yes';
$new_order['recipient'] = 'winkel@example.com';
update_option( 'woocommerce_new_order_settings', $new_order );

$no_stock = (array) get_option( 'woocommerce_no_stock_settings', array() );
$no_stock['enabled'] = 'yes';
update_option( 'woocommerce_no_stock_settings', $no_stock );
$log( 'Shop notification for new orders goes to winkel@example.com.' );

/* ------------------------------------------------------------ shipping zone */

$zone = null;
foreach ( WC_Shipping_Zones::get_zones() as $data ) {
	if ( 'Nederland' === $data['zone_name'] ) {
		$zone = new WC_Shipping_Zone( $data['zone_id'] );
		break;
	}
}

if ( null === $zone ) {
	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( 'Nederland' );
	$zone->add_location( 'NL', 'country' );
	$zone->save();
	$log( 'Shipping zone "Nederland" created.' );
}

$methods = array();
foreach ( $zone->get_shipping_methods() as $instance_id => $method ) {
	$methods[ $method->id ] = $instance_id;
}

if ( ! isset( $methods['flat_rate'] ) ) {
	$methods['flat_rate'] = $zone->add_shipping_method( 'flat_rate' );
}
if ( ! isset( $methods['local_pickup'] ) ) {
	$methods['local_pickup'] = $zone->add_shipping_method( 'local_pickup' );
}

// Cost is entered excluding VAT: 5.74 + 21% = EUR 6.95 including VAT.
update_option(
	'woocommerce_flat_rate_' . $methods['flat_rate'] . '_settings',
	array(
		'title'      => 'Verzenden binnen Nederland',
		'tax_status' => 'taxable',
		'cost'       => '5.74',
	)
);
update_option(
	'woocommerce_local_pickup_' . $methods['local_pickup'] . '_settings',
	array(
		'title'      => 'Afhalen in de winkel',
		'tax_status' => 'none',
		'cost'       => '0',
	)
);
$log( 'Shipping methods: flat rate EUR 6,95 incl. VAT and free local pickup.' );

/* ------------------------------------------------------- skip the onboarding */

update_option( 'woocommerce_onboarding_profile', array( 'skipped' => true, 'completed' => true ) );
update_option( 'woocommerce_task_list_hidden', 'yes' );
update_option( 'woocommerce_task_list_welcome_modal_dismissed', 'yes' );
update_option( 'woocommerce_task_list_complete', 'yes' );
update_option( 'woocommerce_admin_install_timestamp', time() );
delete_transient( '_wc_activation_redirect' );
$log( 'WooCommerce onboarding wizard skipped.' );

WC_Cache_Helper::get_transient_version( 'shipping', true );
wc_delete_shop_order_transients();
WP_CLI::success( 'store.php done.' );
