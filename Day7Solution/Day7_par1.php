<?php
$file = fopen(__DIR__ . '/Day7example.txt', 'r');

//Locations Array: Key: Name of the location => Values: bool:is location exact?, mixed:value 1, value 2, (value 3 optional)
//Values 1, 2 are either coordinates (optionally with sign (+-)) or location names
$locations = array();

while (($line = fgets($file)) !== false) {
    if (strpos($line, 'is at') !== false) {
        $values = preg_split('/([[:lower:]\h,])+/', trim($line));
        $locations[$values[0]] = [true, $values[1], $values[2]];
    }
    elseif (strpos($line, 'from') !== false) {
        $values = preg_split('/([[:lower:]\h,])+/', trim($line));
        $locations[$values[0]] = [false, $values[1], $values[2], $values[3]];
    }
    elseif (strpos($line, 'is between') !== false) {
        $values = preg_split('/([[:lower:]\h,])+/', trim($line));
        $locations[$values[0]] = [false, $values[1], $values[2]];
    }
}

function findLocation (string $key) {
    global $locations;
    echo "Finding $key\n";
    if ($locations[$key][0] === true) {
        return [$locations[$key][1], $locations[$key][2]];
    }
    elseif (!empty($locations[$key][3])) {
        $coords = findLocation($locations[$key][3]);
        $x = $coords[0] + intval($locations[$key][1]);
        $y = $coords[1] + intval($locations[$key][2]);
        $locations[$key] = [true, $x, $y];
        return [$x, $y];
    }
    else {
        $coordsA = findLocation($locations[$key][1]);
        $coordsB = findLocation($locations[$key][2]);
        $x = ($coordsA[0] + $coordsB[0])/2;
        $y = ($coordsA[1] + $coordsB[1])/2;
        $locations[$key] = [true, $x, $y];
        return [$x, $y];
    }
}

$shovel = findLocation('SHOVEL');
var_dump($shovel);
