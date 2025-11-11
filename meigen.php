<?php
$command="python kakugenn.py ";
exec($command,$output);
print "今日のひとこと\n";
print "$output[0]\n";
?>