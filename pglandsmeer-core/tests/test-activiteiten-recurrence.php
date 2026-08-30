<?php
require_once dirname( __DIR__ ) . '/includes/class-activiteiten-recurrence.php';

class Test_Activiteiten_Recurrence extends WP_UnitTestCase {

	public function test_non_recurring_future_date_is_unchanged() {
		$stored = new DateTimeImmutable( '2026-09-06 10:00:00' );
		$now    = new DateTimeImmutable( '2026-08-30 09:00:00' );

		$result = Pgl_Activiteiten_Recurrence::next_occurrence( $stored, '', $now );

		$this->assertSame( '2026-09-06 10:00:00', $result->format( 'Y-m-d H:i:s' ) );
	}

	public function test_weekly_recurring_exact_multiple_of_weeks_in_past() {
		// Stored date is exactly 3 weeks (21 days) before "now".
		$stored = new DateTimeImmutable( '2026-01-04 10:00:00' );
		$now    = new DateTimeImmutable( '2026-01-25 10:00:00' );

		$result = Pgl_Activiteiten_Recurrence::next_occurrence( $stored, 'wekelijks', $now );

		$this->assertSame( '2026-01-25 10:00:00', $result->format( 'Y-m-d H:i:s' ) );
	}

	public function test_weekly_recurring_bumps_to_next_week_when_landing_before_now() {
		// Stored date is 24 days (3 weeks 3 days) before "now" — the naive
		// +3-weeks candidate lands 3 days before "now", so it must bump one more week.
		$stored = new DateTimeImmutable( '2026-01-04 10:00:00' );
		$now    = new DateTimeImmutable( '2026-01-28 09:00:00' );

		$result = Pgl_Activiteiten_Recurrence::next_occurrence( $stored, 'wekelijks', $now );

		$this->assertSame( '2026-02-01 10:00:00', $result->format( 'Y-m-d H:i:s' ) );
	}
}
