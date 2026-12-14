<?php
$file = fopen(__DIR__ . '/Day11example.txt', 'r');

$instructions = array();
while (($line = fgets($file)) !== false) {
    $line = trim($line);
    $line = preg_replace('/acc = /', '', $line);
    $instructions[] = explode(' ', $line);
}

$target = 2026; //The searched ID
//Find the highest and lowest possible starting value
$additions = 0;
$subtractions = 0;
foreach ($instructions as $inst){
    if (in_array('+', $inst)) {
        $additions = max($additions, $additions + $inst[2]);
        $subtractions = min($subtractions, $subtractions + $inst[2]);
    }
    elseif (in_array('-', $inst)) {
        $additions_n = max($additions, $inst[0] - $subtractions);
        $subtractions = min($subtractions, $inst[0] - $additions);
        $additions = $additions_n;
    }
}
//The lower bound of possible start values
$lower = $target - $additions;
echo "lower bound: $lower\n";
//The upper bound of possible start values
$upper = $target + $subtractions;
echo "upper bound: $upper\n";
echo "Total tests: " . ($upper - $lower) . "\n";

$count = 0;
for ($i=$lower; $i <= $upper; $i++) { 
    $acc = $i;
    foreach ($instructions as $inst) {
        $acc = do_instruction($inst, $acc);
    }
    if ($acc === $target) {
        $count++;
    }
}
echo "Count: $count";

function do_instruction(array $instruction,int $acc){
    if (in_array('if', $instruction)) {
        if (in_array('>', $instruction)) {
            if ($acc <= array_pop($instruction)) {
                return $acc;
            }
        }
        else {
            if ($acc >= array_pop($instruction)) {
                return $acc;
            }
        }
    }
    if ($instruction[0] === 'acc') {
        $acc += (int) $instruction[2];
    }
    else {
        $acc = ((int) $instruction[0]) - $acc;
    }
    return $acc;
}