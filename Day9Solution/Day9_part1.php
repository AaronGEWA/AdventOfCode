<?php
$file = fopen(__DIR__ . '/Day9example2.txt', 'r');
$board = array();
$i = 0;
while (($line = fgets($file)) !== false) {
    $board[$i] = str_split(trim($line));
    $i++;
}
$size = count($board);
//Fill out as many spaces as possible on the board, if the board changed in the previous loop -> loop again
do {
    $changed = false;
    for ($i=0; $i < $size; $i++) { 
        echo "\n";
        for ($j=0; $j < $size; $j++) { 
            //Tile is already filled in
            if ($board[$i][$j] !== '.') {
                echo $board[$i][$j];
                continue;
            }
            //Cant connect to the tile above
            if ($i === 0 || (false !== strpos('#JL-', $board[$i-1][$j]))) {
                //Cant connect left -> has to connect down and right
                if ($j === 0 || (false !== strpos('#J7|', $board[$i][$j-1]))) {
                    $letter = 'F';
                }
                //Cant connect right -> has to connect down and left
                elseif ($j === $size-1 || (false !== strpos('#LF|', $board[$i][$j+1]))) {
                    $letter = '7';
                }
                //Cant connect down -> has to connect left and right
                elseif ($i === $size-1 || (false !== strpos('#F7-', $board[$i+1][$j]))) {
                    $letter = '-';
                }
                //No other connnections blocked: find two way connections
                //Connects down
                elseif (false !== strpos('|JL', $board[$i-1][$j])) {
                    //and left
                    if (false !== strpos('-LF', $board[$i][$j-1])) {
                        $letter = '7';
                    }
                    //and right
                    elseif (false !== strpos('J7-', $board[$i][$j+1])) {
                        $letter = 'F';
                    }
                }
                //Connects left and right
                elseif (false !== strpos('-FL', $board[$i][$j-1]) && false !== strpos('7J-', $board[$i][$j])) {
                    $letter = '-';
                }
            }
            //Not blocked above, no connections down
            elseif ($i === $size-1 || (false !== strpos('#F7-', $board[$i+1][$j]))) {
                //Cant connect left -> has to connect right and up
                if ($j === 0 || (false !== strpos('#J7|', $board[$i][$j-1]))) {
                    $letter = 'L';
                }
                //Cant connect right -> has to connect left and up
                elseif ($j === $size-1 || (false !== strpos('#LF|', $board[$i][$j+1]))) {
                    $letter = 'J';
                }
            }
            //Connects up
            elseif (false !== strpos('F7|', $board[$i-1][$j])) {
                //Connects down -> and up
                if (false !== strpos('LJ|', $board[$i-1][$j])) {
                    $letter = '|';
                }
                //Connects left -> and up
                elseif ($j !== 0 && false !== strpos('LF-', $board[$i][$j-1])) {
                    $letter = 'J';
                }
                //Connects right -> and up
                elseif ($j !== $size-1 && false !== strpos('J7-', $board[$i][$j+1])) {
                    $letter = 'L';
                }
            }
            if ($letter !== '') {
                $board[$i][$j] = $letter;
                $changed = true;
                $letter = '';
            }
            echo $board[$i][$j];
        }
    }
} while ($changed);