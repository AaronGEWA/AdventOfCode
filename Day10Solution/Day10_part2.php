<?php
$file = fopen(__DIR__ . '/Day10example.txt', 'r');

require_once 'Day10_robots.php';
$boards = array();
$robots = array();
$bot_pos = array();
$i = 0;
$j = 0;
while (($line = fgets($file)) !== false) {
    if ($line !== "\n") {
        //Count number of robots
        if (($bots = (substr_count($line, '@'))) > 0) {
            //Get the position of every Bot
            for ($k=0; $k < $bots; $k++) { 
                $pos = strpos($line, '@');
                $line[$pos] = '.';
                $bot_pos[$i][] = [$j, $pos];
            }
        }
        $boards[$i][$j] = str_split(trim($line));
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
function findShelter(array &$board, int $x, int $y) {
    if ($board[$x][$y] === 'S') {
        return 0;
    }
    if (is_numeric($board[$x][$y])) {
        return($board[$x][$y]);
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
    //Filter null return values
    $return = array_filter($return, function($value){return !is_null($value);});
    //Return shortest path length
    if (count($return) !== 0){
        $return = min($return);
        $board[$x][$y] = $return+1;
        return $return+1;
    }
    $board[$x][$y] = '.';
    return null;
}


//Get shortest path for every bot on every board
$steps = array();
for ($i=0; $i < count($boards); $i++) { 
    for ($k=0; $k < count($bot_pos[$i]); $k++) { 
        //Replace robot coordinates with robot objects
        $robots[$i][$k] = new Robot($bot_pos[$i][$k][0], $bot_pos[$i][$k][1], $boards[$i]);
    }
    $steps[$i] = 0;
    foreach ($robots[$i] as $bot) {
        $steps[$i] += findShelter($boards[$i], $bot->x, $bot->y);
    }
    echo "Steps on board $i: " . $steps[$i] . "\n";
    //printBoard($boards[$i]);
}

//Attempt 1: Brute force: recursively move in a direction until max depth is reached or no more progress can be made
$total = 1;
foreach ($robots as $bots) {
    $start_positions = array();
    foreach($bots as $bot){
        $start_positions[] = $bot->getPosition();
    }
    $moves = array();
    $moves[] = moveBots($bots, 1, 0, 0);
    returnBotsToPosition($bots, $start_positions);
    $moves[] = moveBots($bots, -1, 0, 0);
    returnBotsToPosition($bots, $start_positions);
    $moves[] = moveBots($bots, 0, 1, 0);
    returnBotsToPosition($bots, $start_positions);
    $moves[] = moveBots($bots, 0, -1, 0);
    $moves = array_filter($moves, function($value){return !is_null($value);});
    $total *= min($moves);
    echo "New total: $total\n";
}
/**
 * Tries to move all bots to safety 
 */
function moveBots(array $bots, $x, $y, $depth){
    if ($depth >40) {
        //echo "Recursion too deep\n";
        return PHP_INT_MAX;
    }
    if ((abs($x) + abs($y) !== 1)) {
        throw new Exception("Only move one step in one direction please!", 1);
    }
    $success = array();
    $save = array();
    $positions = array();
    foreach ($bots as $bot){
        $success[] = $bot->move($x, $y);
        $positions[] = $bot->getPosition();
        $save[] = $bot->isSave();
    }
    //If all bots are save, return the number of steps it took to get here
    if (!in_array(false, $save, true)) {
        echo "Found safety at $depth\n";
        return $depth+1;
    }
    //If any bot was able to move, try moving again
    if (in_array(true, $success, true)) {
        //Try moving in the same direction
        $same_dir = moveBots($bots, $x, $y, $depth+1);
        //Return the bots to this position
        returnBotsToPosition($bots, $positions);
        //Try turning left/right, dont go backwards
        if ($x !== 0) {
            $turn_1 = moveBots($bots, 0, -1, $depth+1);
            returnBotsToPosition($bots, $positions);
            $turn_2 = moveBots($bots, 0, 1, $depth+1);
        } else {
            $turn_1 = moveBots($bots, -1, 0, $depth+1);
            returnBotsToPosition($bots, $positions);
            $turn_2 = moveBots($bots, 1, 0, $depth+1);
        }
        //Find the minimum value of turning right, left, or going straight
        $min = min([$same_dir, $turn_1, $turn_2]);
        return $min;
    }
    else {
        //This direction is a dead end
        //echo "Found dead end\n";
        return PHP_INT_MAX;
    }
}

function returnBotsToPosition(array $bots, array $positions) {
    if (count($bots) !== count($positions)) {
        throw new Exception("Could not match bots and positions arrays", 1);
    }
    else {
        for ($i=0; $i < count($bots); $i++) { 
            $bots[$i]->moveTo($positions[$i][0], $positions[$i][1]);
        }
    }
}

function printBoard($board) {
    foreach ($board as $line) {
        foreach ($line as $char) {
            echo "$char ";
        }
        echo "\n";
    }
    echo "\n";
}