<?php
// php dump.php <src> <wkst> <from> <to> : one line per rule: key<TAB>dates ; key#api<TAB>mismatches between API paths
date_default_timezone_set('UTC');
foreach (['RRuleInterface','RRuleTrait','RRule'] as $f) { require $argv[1]."/$f.php"; }
[$_, $src, $wk, $from, $to] = $argv;
$W = ['1','52','53','-1','-52','-53','52,53','1,-1','52,-1','53,-1','1,52,53','2','51','-2'];
$sel = ['Y-m-d'];
foreach ($W as $n) foreach (['', 'SU', 'MO', 'FR,SA', 'MO,WE,FR'] as $bd) foreach (['', '1', '12', '1,12'] as $bm)
foreach (['', '1', '-1', '2,-2'] as $sp) foreach ([1,2,3,4] as $int) {
	$base = ['FREQ'=>'YEARLY','BYWEEKNO'=>$n,'WKST'=>$wk,'INTERVAL'=>$int];
	if ($bd) $base['BYDAY']=$bd; if ($bm) $base['BYMONTH']=$bm; if ($sp) $base['BYSETPOS']=$sp;
	$key = "$wk|$n|$bd|$bm|$sp|$int";
	$r = new RRule\RRule($base + ['DTSTART'=>"$from-01-01",'UNTIL'=>"$to-12-31"]);
	$g = []; foreach ($r as $o) $g[] = $o->format('Y-m-d');
	echo $key, "\t", implode(' ', $g), "\n";
	// API paths, 2005..2035 (4 paths on objects with different cache states), no UNTIL
	if ($int > 2 || $sp === '2,-2' || $bm === '1,12') continue;
	$rule = $base + ['DTSTART'=>'2005-01-01'];
	$ref = []; foreach (new RRule\RRule($rule + ['UNTIL'=>'2035-12-31']) as $o) $ref[$o->format('Y-m-d')] = 1;
	$bad = 0; $fresh = new RRule\RRule($rule); $part = new RRule\RRule($rule);
	$i = 0; foreach ($part as $o) { if (++$i >= 9 || $o->format('Y') > 2034) break; }
	for ($y = 2005; $y < 2035; $y++) {
		$win = [];
		for ($d = new DateTime("$y-12-20"), $k = 0; $k < 26; $k++, $d->modify('+1 day')) {
			$s = $d->format('Y-m-d'); $e = isset($ref[$s]); if ($e) $win[] = $s;
			if ($fresh->occursAt($s) !== $e) $bad++;
			if ($part->occursAt($s) !== $e) $bad++;
		}
		$a = "$y-12-20"; $b = ($y+1).'-01-14';
		for ($rep = 0; $rep < 2; $rep++) foreach ([$fresh, $part] as $ob) {
			$g2 = array_map(function ($o) { return $o->format('Y-m-d'); }, $ob->getOccurrencesBetween($a, $b));
			if ($g2 !== $win) $bad++;
		}
	}
	echo $key, "#api\t$bad\n";
}
