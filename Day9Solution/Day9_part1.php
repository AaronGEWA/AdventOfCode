<?php
$file = fopen(__DIR__ . '/Day9example1.txt', 'r');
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
    $print_time = 0;
    for ($i=0; $i < $size; $i++) { 
        for ($j=0; $j < $size; $j++) { 
            //Tile is already filled in
            if ($board[$i][$j] !== '.') {
                if (!$changed) {
                    //Compute the print time: (dont bother if the board has changed)
                    switch ($board[$i][$j]) {
                        case '|':
                            $print_time += 2*(($i + 1000*$j)+1);
                            break;
                        
                        case '-':
                            $print_time += 3*(($i + 1000*$j)+1);
                            break;
                        case 'F':
                            $print_time += 5*(($i + 1000*$j)+1);
                            break;
                        case '7':
                            $print_time += 7*(($i + 1000*$j)+1);
                            break;
                        case 'L':
                            $print_time += 11*(($i + 1000*$j)+1);
                            break;
                        case 'J':
                            $print_time += 13*(($i + 1000*$j)+1);
                            break;
                    }
                }
                continue;
            }
            $letter = 'FJL7-|';
            //Check blocked sides, remove impossible "letters"
            //Blocked above
            if ($i === 0 || (false !== strpos('#JL-', $board[$i-1][$j]))) {
                $letter = preg_replace('/[JL|]/', '', $letter);
            }
            //Blocked below
            if ($i === $size-1 || (false !== strpos('#F7-', $board[$i+1][$j]))) {
                $letter = preg_replace('/[|F7]/', '', $letter);
            }
            //Blocked on the left
            if ($j === 0 || (false !== strpos('#7J|', $board[$i][$j-1]))) {
                $letter = preg_replace('/[\-7J]/', '', $letter);
            }
            //Blocked on the right
            if ($j === $size-1 || (false !== strpos('#FL|', $board[$i][$j+1]))) {
                $letter = preg_replace('/[\-FL]/', '', $letter);
            }
            //Blocked sides dont lead to a conclusion -> check connected sides
            if (strlen($letter) !== 1) {
                //Connects up
                if ($i !== 0 && (false !== strpos('F7|', $board[$i-1][$j]))) {
                    $letter = preg_replace('/[\-F7]/', '', $letter);
                }
                //Connects right
                if ($j !== $size-1 && (false !== strpos('-J7', $board[$i][$j+1]))) {
                    $letter = preg_replace('/[|J7]/', '', $letter);
                }
                //Connects down
                if ($i !== $size-1 && (false !== strpos('JL|', $board[$i+1][$j]))) {
                    $letter = preg_replace('/[\-JL]/', '', $letter);
                }
                //Connects left
                if ($j !== 0 && (false !== strpos('-FL', $board[$i][$j-1]))) {
                    $letter = preg_replace('/[|FL]/', '', $letter);
                }
            }
            if (strlen($letter) === 1) {
                $board[$i][$j] = $letter;
                $changed = true;
            }
            $letter = '';
        }
    }
} while ($changed);
echo $print_time . "\n";