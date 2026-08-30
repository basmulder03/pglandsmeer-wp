<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Pgl_Activiteiten_Recurrence {

	public static function next_occurrence( DateTimeImmutable $stored, string $herhaling, DateTimeImmutable $now ): DateTimeImmutable {
		if ( 'wekelijks' !== $herhaling ) {
			return $stored;
		}

		if ( $stored >= $now ) {
			return $stored;
		}

		$diff_seconds  = $now->getTimestamp() - $stored->getTimestamp();
		$weeks_elapsed = (int) floor( $diff_seconds / WEEK_IN_SECONDS );
		$next          = $stored->modify( '+' . $weeks_elapsed . ' weeks' );

		if ( $next < $now ) {
			$next = $next->modify( '+1 week' );
		}

		return $next;
	}
}
