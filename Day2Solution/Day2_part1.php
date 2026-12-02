<?php
$file = fopen(__DIR__ . '/Day2input.txt', 'r');
$steps = 0;
$path = array('r','o','y','g','b','v');
$last_char = 'r'; //Start on r

while (($char = fgetc($file)) !== false) {
    if ($last_char === $char){
        $steps += 6; //Take 6 steps to the next equal waypoint
    } else {
        for ($i=0; $i < 6; $i++) { 
            $steps++; //Take one step
            array_push($path, array_shift($path)); //Shift position on the path
            if ($path[0] === $char) {
                $last_char = $char;
                break; //Instruction complete, get next char
            }
        }
    }
}

echo "\n" . $steps;