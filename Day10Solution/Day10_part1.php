<?php
$file = fopen(__DIR__ . '/Day10example.txt', 'r');

$boards = array();
$robots = array();
$i = 0;
$j = 0;
while (($line = fgets($file)) !== false) {
    if ($line !== "\n") {
        $boards[$i][$j] = trim($line);
        //Count number of robots
        if (($bots = (substr_count($line, '@'))) > 0) {
            //Get the position of every Bot
            for ($k=0; $k < $bots; $k++) { 
                $pos = strpos($line, '@');
                $line[$pos] = '#';
                $robots[$i][] = [$j, $pos];
            }
        }
        $j++;
    }
    else {
        $i++;
        $j = 0;
    }
}
echo "Boards: " . count($boards) . "\n";
/**
 * Find shortest path to Shelter for a given start
 */
function findShelter(array $board, int $x, int $y) {
    if ($board[$x][$y] === 'S') {
        return 0;
    }
    $board[$x][$y] = '#'; //No backtracking!
    $return = array();
    //Find a path up
    if (($board[$x-1][$y] ?? '#') !== '#') {
        $return[] = findShelter($board, $x-1, $y);
    }
    //Find a path down
    if (($board[$x+1][$y] ?? '#') !== '#') {
        $return[] = findShelter($board, $x+1, $y);
    }
    //Find a path right
    if (($board[$x][$y+1] ?? '#') !== '#') {
        $return[] = findShelter($board, $x, $y+1);
    }
    //Find a path left
    if (($board[$x][$y-1] ?? '#') !== '#') {
        $return[] = findShelter($board, $x, $y-1);
    }
    //Return shortest path length
    if (count($return) !== 0){
        $return = min($return);
        return $return+1;
    }
    return PHP_INT_MAX;
}

//Get shortest path for every bot on every board
$steps = array();
for ($k=0; $k <= $i; $k++) { 
    $steps[$k] = 0;
    foreach ($robots[$k] as $bot) {
        $steps[$k] += findShelter($boards[$k], $bot[0], $bot[1]);
        echo "Found a shelter\n";
    }
    echo "Steps on board $k: " . $steps[$k] . "\n";
}
echo "Answer: " . array_product($steps);