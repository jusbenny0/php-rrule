<?php require 'vendor/autoload.php';
foreach (["FREQ=YEARLY;BYWEEKNO=52;BYDAY=SA,SU","FREQ=YEARLY;BYWEEKNO=53;BYDAY=SA,SU"] as $r) { $it=new Sabre\VObject\Recur\RRuleIterator($r,new DateTimeImmutable('2021-01-02'));
echo "sabre $r:"; for($k=0;$k<8&&$it->valid();$k++,$it->next()) echo ' ',$it->current()->format('Y-m-d'); echo "\n"; }
