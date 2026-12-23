<?php
// Compare every day matched by BYWEEKNO with an independent week number:
// a week belongs to the year of its 4th day, and is numbered from there.
require 'vendor/autoload.php';
$total = $bad = 0;
$days = ['MO' => 1, 'TU' => 2, 'WE' => 3, 'TH' => 4, 'FR' => 5, 'SA' => 6, 'SU' => 7];
foreach ($days as $wkst => $w) {
	foreach ([1, 2, 51, 52, 53, -1] as $n) {
		$expected = [];
		for ($d = new DateTime('1980-01-01'); $d->format('Y') < 2060; $d->modify('+1 day')) {
			$mid = clone $d;
			$mid->modify('-'.(($d->format('N') - $w + 7) % 7).' days')->modify('+3 days');
			$no = intdiv((int) $mid->format('z'), 7) + 1;
			if ($wkst === 'MO' && $no !== (int) $d->format('W')) { die("reference is wrong\n"); }
			$last = (clone $mid)->modify('+7 days')->format('Y') !== $mid->format('Y');
			if ($n > 0 ? $no === $n : $last) { $expected[] = $d->format('Y-m-d'); }
		}
		$rule = new RRule\RRule(['FREQ' => 'YEARLY', 'BYWEEKNO' => $n, 'WKST' => $wkst, 'BYDAY' => 'MO,TU,WE,TH,FR,SA,SU',
			'DTSTART' => '1980-01-01', 'UNTIL' => '2059-12-31']);
		$got = [];
		foreach ($rule as $o) { $got[] = $o->format('Y-m-d'); }
		$missing = array_diff($expected, $got);
		$extra = array_diff($got, $expected);
		$total += count($expected);
		$bad += count($missing) + count($extra);
		if ($missing || $extra) {
			echo "WKST=$wkst BYWEEKNO=$n missing: ", implode(' ', $missing), ' | extra: ', implode(' ', $extra), "\n";
		}
	}
}
echo "expected days: $total, wrong: $bad\n";
exit($bad ? 1 : 0);
