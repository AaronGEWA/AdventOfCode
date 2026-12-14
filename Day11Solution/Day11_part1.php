<?php
$file = fopen(__DIR__ . '/Day11example.txt', 'r');

$instructions = array();
while (($line = fgets($file)) !== false) {
    $line = trim($line);
    $line = preg_replace('/acc = /', '', $line);
    $instructions[] = explode(' ', $line);
}

$acc = 2026; //The searched ID
foreach ($instructions as $inst) {
    $acc = do_instruction($inst, $acc);
    echo "$acc\n";
}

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