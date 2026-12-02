<?php
$file = fopen(__DIR__ . '/Day1Input.txt', 'r');
$count = array();
while (($line = fgets($file)) !== false) {
    $line = (int) trim($line);
    if (empty($count[$line])) {
        $count[$line] = 1;
    } else {
        $count[$line]++;
    }
    
}
arsort($count);
$top_counts = array_keys(array_slice($count, 0, 3, true));
echo "first" . $top_counts[0];
echo "\nsecond" . $top_counts[1];
echo "\nthird" . $top_counts[2] . "\n";
echo array_product($top_counts);