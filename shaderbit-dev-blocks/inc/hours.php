<?php
/**
 * Opening hours from the page "Company details".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Days as the options page stores them, Monday first.
 */
function uwp_shaderbit_days(): array {
	return array(
		'1' => __( 'Monday', 'shaderbit-dev-blocks' ),
		'2' => __( 'Tuesday', 'shaderbit-dev-blocks' ),
		'3' => __( 'Wednesday', 'shaderbit-dev-blocks' ),
		'4' => __( 'Thursday', 'shaderbit-dev-blocks' ),
		'5' => __( 'Friday', 'shaderbit-dev-blocks' ),
		'6' => __( 'Saturday', 'shaderbit-dev-blocks' ),
		'7' => __( 'Sunday', 'shaderbit-dev-blocks' ),
	);
}

/**
 * @return array{days:int[],opens:string,closes:string}|null Null while the hours are not complete.
 */
function uwp_shaderbit_hours(): ?array {
	$days   = array_values( array_intersect( range( 1, 7 ), array_map( 'intval', (array) get_option( 'uwp_shaderbit_open_days', array() ) ) ) );
	$opens  = substr( uwp_shaderbit_detail( 'opens' ), 0, 5 );
	$closes = substr( uwp_shaderbit_detail( 'closes' ), 0, 5 );
	return $days && '' !== $opens && $opens < $closes ? compact( 'days', 'opens', 'closes' ) : null;
}

function uwp_shaderbit_time( string $time ): string {
	return (string) wp_date( (string) get_option( 'time_format' ), (int) strtotime( "2026-01-01 $time UTC" ), new DateTimeZone( 'UTC' ) );
}

/**
 * The hours in words, for example "Monday to Friday, 9:00 am to 5:00 pm".
 */
function uwp_shaderbit_hours_text(): string {
	$hours = uwp_shaderbit_hours();
	if ( null === $hours ) {
		return '';
	}
	$names = uwp_shaderbit_days();
	$days  = $hours['days'];
	$first = $days[0];
	$last  = end( $days );
	$text  = count( $days ) > 2 && count( $days ) - 1 === $last - $first
		/* translators: 1: first day, 2: last day */
		? sprintf( __( '%1$s to %2$s', 'shaderbit-dev-blocks' ), $names[ $first ], $names[ $last ] )
		: wp_sprintf( '%l', array_map( static fn( int $day ): string => $names[ $day ], $days ) );

	/* translators: 1: days, 2: opening time, 3: closing time */
	return sprintf( __( '%1$s, %2$s to %3$s', 'shaderbit-dev-blocks' ), $text, uwp_shaderbit_time( $hours['opens'] ), uwp_shaderbit_time( $hours['closes'] ) );
}

/**
 * Whether someone can be reached at a given moment, and the sentence for it.
 *
 * @return array{open:bool,text:string}|null Null when there is nothing to say.
 */
function uwp_shaderbit_status( DateTimeImmutable $now ): ?array {
	$until = uwp_shaderbit_detail( 'away_until' );
	if ( uwp_shaderbit_detail( 'away' ) && ( '' === $until || $now->format( 'Y-m-d' ) < $until ) ) {
		return array(
			'open' => false,
			'text' => '' === $until
				? __( 'We are away at the moment', 'shaderbit-dev-blocks' )
				/* translators: %s: date */
				: sprintf( __( 'We are away and back on %s', 'shaderbit-dev-blocks' ), wp_date( (string) get_option( 'date_format' ), (int) strtotime( "$until UTC" ), new DateTimeZone( 'UTC' ) ) ),
		);
	}

	$hours = uwp_shaderbit_hours();
	if ( null === $hours ) {
		return null;
	}
	$today = (int) $now->format( 'N' );
	$time  = $now->format( 'H:i' );
	$works = in_array( $today, $hours['days'], true );
	if ( $works && $time >= $hours['opens'] && $time < $hours['closes'] ) {
		return array(
			'open' => true,
			/* translators: %s: closing time */
			'text' => sprintf( __( 'Open now, until %s', 'shaderbit-dev-blocks' ), uwp_shaderbit_time( $hours['closes'] ) ),
		);
	}
	if ( $works && $time < $hours['opens'] ) {
		return array(
			'open' => false,
			/* translators: %s: opening time */
			'text' => sprintf( __( 'Closed now, open today from %s', 'shaderbit-dev-blocks' ), uwp_shaderbit_time( $hours['opens'] ) ),
		);
	}
	$next = $today % 7 + 1;
	while ( ! in_array( $next, $hours['days'], true ) ) {
		$next = $next % 7 + 1;
	}
	return array(
		'open' => false,
		/* translators: 1: day, 2: opening time */
		'text' => sprintf( __( 'Closed now, open %1$s from %2$s', 'shaderbit-dev-blocks' ), uwp_shaderbit_days()[ $next ], uwp_shaderbit_time( $hours['opens'] ) ),
	);
}

/**
 * The sentences of the next week with the moment each one starts, so a cached page can correct itself.
 *
 * @return array<int,array{from:int,text:string}> Times in milliseconds, as JavaScript counts them.
 */
function uwp_shaderbit_status_changes( DateTimeImmutable $now ): array {
	$hours   = uwp_shaderbit_hours() ?? array(
		'opens'  => '00:00',
		'closes' => '00:00',
	);
	$changes = array();
	for ( $day = 0; $day <= 7; $day++ ) {
		foreach ( array( '00:00', $hours['opens'], $hours['closes'] ) as $time ) {
			$moment    = $now->modify( "+$day days $time" );
			$changes[] = array(
				'from' => $moment->getTimestamp() * 1000,
				'text' => uwp_shaderbit_status( $moment )['text'] ?? '',
			);
		}
	}
	return $changes;
}
