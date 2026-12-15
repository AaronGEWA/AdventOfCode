<?php
$file = fopen(__DIR__ . '/Day11example.txt', 'r');

$instructions = array();
while (($line = fgets($file)) !== false) {
    $line = trim($line);
    $line = preg_replace('/acc = /', '', $line);
    $instructions[] = explode(' ', $line);
}

$target = 2026; //The searched ID

//Perform instruction backward, use if instructions as possible splits
//Numbers are stored as arrays of sequence endpoints -> acc = [1,10] represents all integers from 1 to 10
$acc = [[$target, $target]];
foreach (array_reverse($instructions) as $inst) {
    $new_acc = array();
    foreach ($acc as $value) {
        $return = do_reverse_instruction($inst, $value);
        foreach ($return as $r) {
            $new_acc[] = $r;
        }
    }
    //Combine arrays representing consecutive squences
    array_multisort(array_column($new_acc, 0), SORT_ASC, $new_acc);
    for ($i=count($new_acc)-1; $i > 0; $i--) { 
        if ($new_acc[$i-1][1]+1 === $new_acc[$i][0]) {
            $new_acc[$i-1][1] = $new_acc[$i][1];
            unset($new_acc[$i]);
        }
    }
    $acc = array_values($new_acc);
}
//Count number of possible values
$count = 0;
foreach ($acc as $range) {
    $count += $range[1] - $range[0] + 1;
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
/**
 * Calculates reversed instructions on arrays representing sets of consecutive integers
 */
function do_reverse_instruction(array $instruction, array $acc) {
    $return = array();
    for ($i=0; $i < 2; $i++) {
        if ($instruction[0] === 'acc') {
            $new_acc[$i] = $acc[$i] - $instruction[2];
        }
        else {
            $new_acc[$i] = ((int) $instruction[0]) - $acc[$i];
        }
    }
    sort($new_acc);
    if (in_array('if', $instruction)) {
        $limit = $instruction[] = array_pop($instruction);
        if (in_array('>', $instruction)) {
            //Check if the largest 'new' value is under the lower bound
            if ($new_acc[1] <= $limit) {
                if ($acc[0] > $limit) {
                    //The acccumulator state is unreachable if the initial state fulfills the if condition, but reversing the instruction violates it
                    return [];
                }
                elseif ($acc[1] > $limit) {
                    //Part of the acc state is unreachable
                    $acc[1] = $limit;
                }
                return [$acc];
            }
            elseif ($new_acc[0] <= $limit) {
                //The smallest 'new' value cant be under the limit
                $new_acc[0] = $limit+1;
            }
            //If the initial state violates the condition, consider that the instruction could be skipped
            if ($acc[1] <= $limit) {
                $return[] = $acc;
            }
            //If only part of the initial state violates the condition, keep that part
            elseif ($acc[0] <= $limit) {
                $return[] = [$acc[0], (int) $limit];
            }
        }
        elseif(in_array('<', $instruction)) {
            //Check if the smallest 'new' value is over the upper bound
            if ($new_acc[0] >= $limit) {
                if ($acc[1] < $limit) {
                    //The acccumulator state is unreachable if the initial state fulfills the if condition, but reversing the instruction violates it
                    return [];
                }
                elseif ($acc[0] < $limit) {
                    //Part of the acc state is unreachable
                    $acc[0] = $limit;
                }
                return [$acc];
            }
            elseif ($new_acc[1]>=$limit) {
                //The largest 'new' value cant be over the limit
                $new_acc[1] = $limit-1;
            }
            //If the initial state violates the condition, consider that the instruction could be skipped
            if ($acc[0] >= $limit) {
                $return[] = $acc;
            }
            //If only part of the initial state violates the condition, keep that part
            elseif ($acc[1] >= $limit) {
                $return[] = [(int) $limit, $acc[1]];
            }
            
        }
    }
    $return[] = $new_acc;
    return $return;
}