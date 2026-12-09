<?php
$file = fopen(__DIR__ . '/Day7input.txt', 'r');

//Locations Array: Key: Name of the location => Values: int:type of instruction, mixed:value 1, value 2, (value 3 optional)
//Types of instruction can be: 0->actual coordinates, 1->relative coordinates, 2->"between x,y", 3->twice as far from x as y
//Values 1, 2 are either coordinates (optionally with sign (+-)) or location names
$locations = array();

while (($line = fgets($file)) !== false) {
    $values = preg_split('/([[:lower:]\h,])+/', trim($line));
    if (strpos($line, 'is at') !== false) {
        $locations[$values[0]]['final'] = [0, $values[1], $values[2]];
    }
    elseif (strpos($line, 'from') !== false) {
        $locations[$values[0]][] = [1, $values[1], $values[2], $values[3]];
        if (empty($locations[$values[3]]['final'])) {
            echo "Set 1\n";
            $locations[$values[3]][] = [1, intval($values[1])*(-1), intval($values[2])*(-1), $values[0]];
        }
    }
    elseif (strpos($line, 'is between') !== false) {
        $locations[$values[0]][] = [2, $values[1], $values[2]];
        if (empty($locations[$values[1]]['final'])) {
            echo "Set 3\n";
            $locations[$values[1]][] = [3, $values[2], $values[0]];
        }
        if (empty($locations[$values[2]]['final'])) {
            echo "Set 3\n";
            $locations[$values[2]][] = [3, $values[1], $values[0]];
        }
    }
}

function findLocation (string $key, int $depth, array $recursionStack) {
    if ($depth>600) {
        throw new Exception("Too many recursions on $key\n", 1);
    }
    if (in_array($key, $recursionStack)) {
        throw new Exception("Key already in stack $key\n", 1);    
    }
    $recursionStack[] = $key;
    global $locations;
    if (array_key_exists('final', $locations[$key])) {
        echo "\nReturning final coords for $key\n";
        return [$locations[$key]['final'][1], $locations[$key]['final'][2]];
    }
    foreach ($locations[$key] as $values){
        if ($values[0] === 1) {
            try {
                echo "Try 1 $key\n";
                $coords = findLocation($values[3], $depth+1, $recursionStack);
                $x = $coords[0] + intval($values[1]);
                $y = $coords[1] + intval($values[2]);
                $locations[$key]['final'] = [0, $x, $y];
                return [$x, $y];
            } catch (Exception $e) {
                echo $e->getMessage();
            }
        }
        elseif ($values[0] === 2) {
            try {
                echo "Try 2 $key\n";
                $coordsA = findLocation($values[1], $depth+1, $recursionStack);
                $coordsB = findLocation($values[2], $depth+1, $recursionStack);
                $x = ($coordsA[0] + $coordsB[0])/2;
                $y = ($coordsA[1] + $coordsB[1])/2;
                $locations[$key]['final'] = [0, $x, $y];
                return [$x, $y];
            } catch (Exception $e) {
                echo $e->getMessage();
            }
        }
        elseif ($values[0] === 3) {
            try {
                echo "Try 3 $key\n";
                $coordsA = findLocation($values[1], $depth+1, $recursionStack);
                $coordsB = findLocation($values[2], $depth+1, $recursionStack);
                $x = $coordsA[0] + 2*($coordsB[0]-$coordsA[0]);
                $y = $coordsA[1] + 2*($coordsB[1]-$coordsA[1]);
                $locations[$key]['final'] = [0, $x, $y];
                return [$x, $y];
            } catch (Exception $e) {
                echo $e->getMessage();
            }
        }
    }
    throw new Exception("Could not find location of $key\n", 1);
}

//$shovel = findLocation('SHOVEL', 0);
//var_dump($shovel);
/* $X = findLocation('X', 0, []);
var_dump($X); */