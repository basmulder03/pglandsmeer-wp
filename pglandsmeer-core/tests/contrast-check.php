<?php
function srgb_to_linear( float $c ): float {
	$c /= 255.0;
	return $c <= 0.03928 ? $c / 12.92 : ( ( $c + 0.055 ) / 1.055 ) ** 2.4;
}

function relative_luminance( string $hex ): float {
	$hex = ltrim( $hex, '#' );
	$r   = hexdec( substr( $hex, 0, 2 ) );
	$g   = hexdec( substr( $hex, 2, 2 ) );
	$b   = hexdec( substr( $hex, 4, 2 ) );
	return 0.2126 * srgb_to_linear( $r ) + 0.7152 * srgb_to_linear( $g ) + 0.0722 * srgb_to_linear( $b );
}

function contrast_ratio( string $hex1, string $hex2 ): float {
	$l1 = relative_luminance( $hex1 );
	$l2 = relative_luminance( $hex2 );
	[$lighter, $darker] = $l1 > $l2 ? [ $l1, $l2 ] : [ $l2, $l1 ];
	return ( $lighter + 0.05 ) / ( $darker + 0.05 );
}

$palette = array(
	'ink'       => '#241A14',
	'cream'     => '#FFFAF3',
	'white'     => '#FFFFFF',
	'amber'     => '#B35400',
	'crimson'   => '#D71B1B',
	'warm-gray' => '#6B6259',
);

// [pair, minimum ratio, WCAG criterion being asserted]
$checks = array(
	array( 'ink', 'cream', 7.0, 'AAA body text' ),
	array( 'ink', 'white', 7.0, 'AAA body text' ),
	array( 'amber', 'cream', 4.5, 'AA normal text (used for links)' ),
	array( 'amber', 'white', 4.5, 'AA normal text (used for links)' ),
	array( 'warm-gray', 'cream', 4.5, 'AA normal text (muted/secondary)' ),
	array( 'warm-gray', 'white', 4.5, 'AA normal text (muted/secondary)' ),
	array( 'crimson', 'cream', 4.5, 'AA normal text (sparing emphasis)' ),
);

$failures = 0;
foreach ( $checks as [ $a, $b, $minimum, $label ] ) {
	$ratio = contrast_ratio( $palette[ $a ], $palette[ $b ] );
	$pass  = $ratio >= $minimum;
	printf(
		"%s %-10s vs %-10s: %.2f:1 (need >= %.1f:1, %s)\n",
		$pass ? 'PASS' : 'FAIL',
		$a,
		$b,
		$ratio,
		$minimum,
		$label
	);
	if ( ! $pass ) {
		$failures++;
	}
}

if ( $failures > 0 ) {
	fwrite( STDERR, "\n{$failures} contrast check(s) failed.\n" );
	exit( 1 );
}

echo "\nAll contrast checks passed.\n";
exit( 0 );
