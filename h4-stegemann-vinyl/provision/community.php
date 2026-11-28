<?php
/**
 * Accounts, roles and the bbPress forum with demo content.
 * Run with: wp eval-file /provision/community.php
 * Idempotent: users are matched on login, forums and topics on title.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'bbp_insert_forum' ) ) {
	WP_CLI::error( 'bbPress is not active.' );
}

$log = static function ( $message ) {
	WP_CLI::log( '  ' . $message );
};

$demo_password = getenv( 'DEMO_USER_PASSWORD' );
if ( empty( $demo_password ) ) {
	WP_CLI::error( 'DEMO_USER_PASSWORD is not set in the environment.' );
}

/* -------------------------------------------------------------- bbPress settings */

// Features that are not in the design document stay off (smaller surface to explain,
// test and maintain). Subscriptions stay on: a member may follow his own topic.
$bbp_options = array(
	'_bbp_enable_favorites'     => 0,
	'_bbp_allow_topic_tags'     => 0,
	'_bbp_allow_search'         => 0,
	'_bbp_enable_subscriptions' => 1,
);
foreach ( $bbp_options as $name => $value ) {
	update_option( $name, $value );
}
$log( 'bbPress: favorites, topic tags and forum search off, subscriptions on.' );

/* ------------------------------------------------------------------------ users */

$users = array(
	array( 'stegemann-senior', 'Stegemann sr.', 'shop_manager', bbp_get_moderator_role() ),
	array( 'stegemann-junior', 'Stegemann jr.', 'shop_manager', bbp_get_moderator_role() ),
	array( 'jazzjeroen', 'jazzjeroen', 'customer', bbp_get_participant_role() ),
	array( 'groovegrietje', 'groovegrietje', 'customer', bbp_get_participant_role() ),
	array( 'vinylvincent', 'vinylvincent', 'customer', bbp_get_participant_role() ),
);

$user_ids = array();
foreach ( $users as $entry ) {
	list( $login, $display_name, $wp_role, $forum_role ) = $entry;
	$email = $login . '@example.com';

	$user = get_user_by( 'login', $login );
	if ( ! $user ) {
		$user_id = wp_insert_user(
			array(
				'user_login'   => $login,
				'user_pass'    => $demo_password,
				'user_email'   => $email,
				'display_name' => $display_name,
				'nickname'     => $display_name,
				'role'         => $wp_role,
			)
		);
		if ( is_wp_error( $user_id ) ) {
			WP_CLI::error( $user_id->get_error_message() );
		}
		$log( sprintf( 'User %s created (%s).', $login, $wp_role ) );
	} else {
		$user_id = $user->ID;
		wp_update_user(
			array(
				'ID'           => $user_id,
				'display_name' => $display_name,
				'nickname'     => $display_name,
				'role'         => $wp_role,
			)
		);
		$log( sprintf( 'User %s updated (%s).', $login, $wp_role ) );
	}

	bbp_set_user_role( $user_id, $forum_role );
	$user_ids[ $login ] = (int) $user_id;
}

/* ----------------------------------------------------------------------- forums */

/**
 * Find a bbPress post (forum, topic) by its exact title.
 */
$find_by_title = static function ( $title, $post_type ) {
	$found = get_posts(
		array(
			'post_type'        => $post_type,
			'title'            => $title,
			'post_status'      => 'any',
			'posts_per_page'   => 1,
			'fields'           => 'ids',
			'suppress_filters' => false,
		)
	);
	return $found ? (int) $found[0] : 0;
};

$forums = array(
	array( 'Nieuwe aanwinsten', 'Wat er deze week binnen is in de winkel.' ),
	array( 'Muziek bespreken', 'Favoriete albums, tips en discussie.' ),
	array( 'Draaitafels en apparatuur', 'Platenspelers, naalden, versterkers en onderhoud.' ),
);

$forum_ids = array();
$menu_order = 0;
foreach ( $forums as $forum ) {
	list( $title, $description ) = $forum;
	$forum_id = $find_by_title( $title, bbp_get_forum_post_type() );

	if ( ! $forum_id ) {
		$forum_id = bbp_insert_forum(
			array(
				'post_title'   => $title,
				'post_content' => $description,
				'post_author'  => $user_ids['stegemann-senior'],
				'menu_order'   => $menu_order,
			)
		);
		$log( sprintf( 'Forum "%s" created (#%d).', $title, $forum_id ) );
	} else {
		wp_update_post(
			array(
				'ID'           => $forum_id,
				'post_content' => $description,
				'menu_order'   => $menu_order,
			)
		);
		$log( sprintf( 'Forum "%s" updated (#%d).', $title, $forum_id ) );
	}

	$forum_ids[ $title ] = (int) $forum_id;
	++$menu_order;
}

/* -------------------------------------------------------------- topics and replies */

$now = current_time( 'timestamp' );

/**
 * Format a timestamp for wp_insert_post, local and GMT.
 */
$stamp = static function ( $offset_seconds ) use ( $now ) {
	$local = $now - $offset_seconds;
	return array(
		'post_date'     => gmdate( 'Y-m-d H:i:s', $local ),
		'post_date_gmt' => get_gmt_from_date( gmdate( 'Y-m-d H:i:s', $local ) ),
	);
};

// Documentation IP addresses (RFC 5737), so the ERD field author_ip is visible
// for moderators without using a real address.
$demo_ips = array(
	'jazzjeroen'       => '198.51.100.11',
	'groovegrietje'    => '198.51.100.12',
	'vinylvincent'     => '198.51.100.13',
	'stegemann-senior' => '198.51.100.21',
	'stegemann-junior' => '198.51.100.22',
);

$topics = array(
	array(
		'forum'   => 'Muziek bespreken',
		'title'   => 'Welke persing van Kind of Blue is de beste?',
		'author'  => 'jazzjeroen',
		'age'     => 2 * DAY_IN_SECONDS,
		'content' => 'Ik heb een heruitgave van Kind of Blue uit de jaren tachtig, maar ik lees overal dat de vroege persingen veel ruimtelijker klinken. Is dat echt zo hoorbaar, of is het vooral verzamelaarsromantiek? En waar let ik op als ik er een tweedehands koop?',
		'replies' => array(
			array(
				'author'  => 'stegemann-senior',
				'age'     => DAY_IN_SECONDS,
				'content' => 'Het verschil zit vooral in de mastering. De eerste Columbia-persingen klinken wat warmer en opener, maar een goede heruitgave uit de jaren tachtig doet het prima. Let bij tweedehands vooral op de staat van de plaat zelf: een vroege persing met flinke ruis is minder leuk dan een nette heruitgave. Kom gerust langs, dan leggen we er twee naast elkaar op de draaitafel.',
			),
			array(
				'author'  => 'groovegrietje',
				'age'     => 15 * MINUTE_IN_SECONDS,
				'content' => 'Mee eens. Ik heb beide versies en hoor het verschil pas als ik heel bewust zit te luisteren. Begin met een exemplaar in goede staat; de persing is daarna pas interessant.',
			),
		),
	),
	array(
		'forum'   => 'Nieuwe aanwinsten',
		'title'   => 'Binnen: tweedehands soulplaten',
		'author'  => 'stegemann-junior',
		'age'     => 3 * DAY_IN_SECONDS,
		'content' => 'We hebben deze week een mooie partij tweedehands soul binnengekregen. Onder andere Marvin Gaye en Stevie Wonder, allemaal nagekeken en schoongemaakt. De staat staat per plaat in de webshop, van VG tot Mint. Ze liggen vanaf morgen ook in de bak bij de kassa.',
		'replies' => array(
			array(
				'author'  => 'vinylvincent',
				'age'     => HOUR_IN_SECONDS,
				'content' => 'Mooi nieuws, ik kom zaterdag langs kijken. Staat de Innervisions er ook bij?',
			),
		),
	),
	array(
		'forum'   => 'Draaitafels en apparatuur',
		'title'   => 'Hoe vaak moet je een naald vervangen?',
		'author'  => 'vinylvincent',
		'age'     => 2 * HOUR_IN_SECONDS,
		'content' => 'Mijn platenspeler staat er al een paar jaar en ik heb de naald nooit vervangen. Hoeveel uur kan een naald ongeveer mee, en waar merk je aan dat hij versleten is? Ik wil niet dat hij mijn platen beschadigt.',
		'replies' => array(),
	),
);

foreach ( $topics as $topic ) {
	$topic_id = $find_by_title( $topic['title'], bbp_get_topic_post_type() );
	$forum_id = $forum_ids[ $topic['forum'] ];

	if ( ! $topic_id ) {
		$topic_id = bbp_insert_topic(
			array_merge(
				$stamp( $topic['age'] ),
				array(
					'post_parent'  => $forum_id,
					'post_title'   => $topic['title'],
					'post_content' => $topic['content'],
					'post_author'  => $user_ids[ $topic['author'] ],
				)
			),
			array( 'forum_id' => $forum_id )
		);
		update_post_meta( $topic_id, '_bbp_author_ip', $demo_ips[ $topic['author'] ] );
		$log( sprintf( 'Topic "%s" created (#%d).', $topic['title'], $topic_id ) );
	} else {
		$log( sprintf( 'Topic "%s" already present (#%d).', $topic['title'], $topic_id ) );
		continue;
	}

	foreach ( $topic['replies'] as $reply ) {
		$reply_id = bbp_insert_reply(
			array_merge(
				$stamp( $reply['age'] ),
				array(
					'post_parent'  => $topic_id,
					'post_content' => $reply['content'],
					'post_author'  => $user_ids[ $reply['author'] ],
				)
			),
			array(
				'forum_id' => $forum_id,
				'topic_id' => $topic_id,
			)
		);
		update_post_meta( $reply_id, '_bbp_author_ip', $demo_ips[ $reply['author'] ] );
		$log( sprintf( '  Reply by %s (#%d).', $reply['author'], $reply_id ) );
	}
}

// Recount so the forum overview shows the right topic, reply and voice counts.
foreach ( $forum_ids as $forum_id ) {
	bbp_update_forum( array( 'forum_id' => $forum_id ) );
}

WP_CLI::success( 'community.php done.' );
