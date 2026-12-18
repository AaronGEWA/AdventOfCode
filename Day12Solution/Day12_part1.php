<?php
$file = fopen(__DIR__ . '/Day12input.txt', 'r');

$rooms = [];
while (($line = fgets($file)) !== false) {
    if (substr_count($line, 'Room') > 0) {
        $name = trim(ltrim($line, 'Room'), "\n\": ");
        fgets($file); //Skip the newline following the room name
        $room_rec = []; //Recursive version
        while (($line = fgets($file)) !== "\n") {
            $room_rec[] = str_split(trim($line));
        }
        $room_mun = []; //Mundane version
        while (($line = fgets($file)) !== "\n" && $line !== false) {
            $room_mun[] = str_split(trim($line));
        }
        $rooms[$name]['r'] = $room_rec;
        $rooms[$name]['m'] = $room_mun;
    }
}
$room_size = count($rooms['T']['m']);
//Recursively build the workshop -> Problem: Final Workshop size is > 322 Billion x 322 Billion squares
//This requires a more efficient solution -> Find shortest paths trough a room, remember entrance, length and exit, then recursively expand
foreach ($rooms as $key => $room){
    $paths = find_room_paths($room['m']);
    $rooms[$key]['m'] = $paths;
    echo "Room " . $key . " done with " . count($paths) ."\n";
}

//Recursive expansions
for ($i=0; $i < 9; $i++) { 
    foreach ($rooms as $key => $room) {
        $new_paths[$key] = find_recursive_room_paths($room['r']);
        echo "Next room start\n";
        //Dont overwrite mundane room path lists yet. frrp function still needs them
    }
    foreach ($new_paths as $key => $paths) {
        $rooms[$key]['m'] = $paths;
        echo "Room $key now has " . count($paths) . " paths\n";
    }
    echo "Recursion $i\n";
}
echo count($rooms['T']['m']) . "\n";
$shortest = PHP_INT_MAX;
foreach ($rooms['T']['m'] as $key => $path){
    echo $path[0] . $path[2] . $path[3] . "\n";
    //Check paths starting on the left and ending on the right
    if ($path[0] === 'l' && $path[3] === 'r') {
        if ($path[2] < $shortest) {
            $shortest = $path[2];
        }
    }
}
echo "\n$shortest\n";

/**
 * Finds all paths through a room, returns array of paths like [l, 5, 10, r, 7] to indicate a 10 step path from the fifth line on the left to the seventh line on the right
 */
function find_room_paths(array $room) {
    $i = (int) (count($room)/2); //Entrances are always in the middle of the wall
    //Find paths starting on the left side
    if ($room[$i][0] === '.') {
        $start = [$i,0];
        $paths = find_paths_from_start($room, $start, 0);
        foreach ($paths as $path){
            if ($path[0] !== PHP_INT_MAX) {
                //Paths cant be infinite
                $room_paths[] = array_merge(["l", [$i]], $path);
            }
        }
    }
    //Find paths starting at the top 
    if ($room[0][$i] === '.') {
        $start = [0, $i];
        $paths = find_paths_from_start($room, $start, 0);
        foreach ($paths as $path){
            if ($path[0] !== PHP_INT_MAX) {
                //Paths cant be infinite
                $room_paths[] = array_merge(["u",  [$i]], $path);
            }
        }
    }
    //Find paths starting at the bottom
    if ($room[count($room)-1][$i] === '.') {
        $start = [count($room)-1, $i];
        $paths = find_paths_from_start($room, $start, 0);
        foreach ($paths as $path){
            if ($path[0] !== PHP_INT_MAX) {
                //Paths cant be infinite
                $room_paths[] = array_merge(["d", [$i]], $path);
            }
        }
    }
    //Find paths starting on the right
    if ($room[$i][count($room)-1] === '.') {
        $start = [$i, count($room)-1];
        $paths = find_paths_from_start($room, $start, 0);
        foreach ($paths as $path){
            if ($path[0] !== PHP_INT_MAX) {
                //Paths cant be infinite
                $room_paths[] = array_merge(["r", [$i]], $path);
            }
        }
    }
    return $room_paths ?? [];
}
/**
 * Finds a path through a room from a given start point, returns array of pathlength and exit direction+location [[length, dir, [pos]], [...]]
 * For ease of use, dead ends result in infinite lenght, positions are stored as arrays
 */
function find_paths_from_start(array $room, $start, $length) {
    $room[$start[0]][$start[1]] = '#'; //No backtracking!
    //Go down
    if (isset($room[$start[0]+1][$start[1]]) && $room[$start[0]+1][$start[1]] === '.') {
        if ($start[0]+1 === count($room)-1) {
            $return[] =  [$length+1, "d", [$start[1]]]; //Found an exit down
        }
        else {
            $paths = find_paths_from_start($room, [$start[0]+1, $start[1]], $length+1);
            foreach ($paths as $path) {
                $return[] = $path;
            }
        }
    }
    else {$return[] = [PHP_INT_MAX, 'd', [0]];}//No path
    //Go up
    if (isset($room[$start[0]-1]) && $room[$start[0]-1][$start[1]] === '.') {
        if ($start[0]-1 === 0) {
            $return[] =  [$length+1, "u", [$start[1]]]; //Found an exit up
        }
        else {
            $paths = find_paths_from_start($room, [$start[0]-1, $start[1]], $length+1);
            foreach ($paths as $path) {
                $return[] = $path;
            }
        }
    }
    else {$return[] = [PHP_INT_MAX, 'u', [0]];}//No path
    //Go left
    if (isset($room[0][$start[1]-1]) && $room[$start[0]][$start[1]-1] === '.') {
        if ($start[1]-1 === 0) {
            $return[] = [$length+1, "l", [$start[0]]]; //Found an exit left
        }
        else {
            $paths = find_paths_from_start($room, [$start[0], $start[1]-1], $length+1);
            foreach ($paths as $path) {
                $return[] = $path;
            }
        }
    }
    else {$return[] = [PHP_INT_MAX, 'l', [0]];}//No path
    //Go right
    if (isset($room[$start[0]][$start[1]+1]) && $room[$start[0]][$start[1]+1] === '.') {
        if ($start[1]+1 === count($room)-1) {
            $return[] =  [$length+1, "r", [$start[0]]]; //Found an exit right
        }
        else {
            $paths = find_paths_from_start($room, [$start[0], $start[1]+1], $length+1);
            foreach ($paths as $path) {
                $return[] = $path;
            }
        }
    }
    else {$return[] = [PHP_INT_MAX, 'r', [0]];}//No path
    return $return;
}

/**
 * Finds paths through the recursive mode of a room
 */
function find_recursive_room_paths(array $room) {
    global $rooms;
    //Fill room with mundane rooms (actually lists of paths through mundande rooms)
    for ($i=0; $i < count($room); $i++) { 
        for ($j=0; $j < count($room); $j++) {
            $room[$i][$j] = $rooms[$room[$i][$j]]['m'];
        }
    }
    //Find paths starting on the left
    for ($i=0; $i < count($room); $i++) { 
        $paths = $room[$i][0];
        foreach ($paths as $key => $path) {
            if ($path[0] === 'l') {
                //unset($paths[$key]); //Remove paths that were already used //Paths start outside the grid, no need to remove :,)
                $new_paths = find_recursive_paths_from_start($room, $path, [$i, 0]);
                foreach ($new_paths as $np) {
                    if ($np[2] !== PHP_INT_MAX) { //Dont take infinite paths
                        $np[1] = array_merge([$i], $np[1]);
                        $room_paths[] = $np;
                    }
                }
            }
        }
    }
    //Find paths starting on the right
    for ($i=0; $i < count($room); $i++) { 
        $paths = $room[$i][count($room)-1];
        foreach ($paths as $key => $path) {
            if ($path[0] === 'r') {
                //unset($paths[$key]); //Remove paths that were already used //Paths start outside the grid, no need to remove :,)
                $new_paths = find_recursive_paths_from_start($room, $path, [$i, count($room)-1]);
                foreach ($new_paths as $np) {
                    if ($np[2] !== PHP_INT_MAX) { //Dont take infinite paths
                        $np[1] = array_merge([$i], $np[1]);
                        $room_paths[] = $np;
                    }
                }
            }
        }
    }
    //Find paths starting on the top
    for ($i=0; $i < count($room); $i++) { 
        $paths = $room[0][$i];
        foreach ($paths as $key => $path) {
            if ($path[0] === 'u') {
                //unset($paths[$key]); //Remove paths that were already used //Paths start outside the grid, no need to remove :,)
                $new_paths = find_recursive_paths_from_start($room, $path, [0, $i]);
                foreach ($new_paths as $np) {
                    if ($np[2] !== PHP_INT_MAX) { //Dont take infinite paths
                        $np[1] = array_merge([$i], $np[1]);
                        $room_paths[] = $np;
                    }
                }
            }
        }
    }
    //Find paths starting on the bottom
    for ($i=0; $i < count($room); $i++) { 
        $paths = $room[count($room)-1][$i];
        foreach ($paths as $key => $path) {
            if ($path[0] === 'd') {
                //unset($paths[$key]); //Remove paths that were already used //Paths start outside the grid, no need to remove :,)
                $new_paths = find_recursive_paths_from_start($room, $path, [count($room)-1, $i]);
                foreach ($new_paths as $np) {
                    if ($np[2] !== PHP_INT_MAX) { //Dont take infinite paths
                        $np[1] = array_merge([$i], $np[1]);
                        $room_paths[] = $np;
                    }
                }
            }
        }
    }
    //Return empty array if no paths were found
    return $room_paths ?? [];
}

/**
 * Follows every possible continuation of a path and returns an array of paths like 
 * [36, 'd', [20]] to mean a path taking 36 steps ending at tile 20 on the bottom (down)
 * 
 * @param array $room The recursive mode representation of the room to be mapped
 * @param array{0: string, 1: int, 2: int, 3: string, 4: int} $path The path being walked
 */
function find_recursive_paths_from_start(array $room, array $path, array $tile) {
    $y = $tile[0]; $x = $tile[1];
    switch ($path[3]) {
        case 'u': # Going up
            $y += -1;
            //Reached the end of the path
            if (!isset($room[$y][$x])) {
                $path[4] = array_merge([$x], $path[4]);
                return [$path];
            }
            //Try finding more paths
            elseif (!empty($room[$y][$x])) {
                foreach ($room[$y][$x] as $key => $path2) {
                    //Only look at paths that start where the first ends
                    if ($path2[0] === 'd' && $path[4] === $path2[1]) {
                        unset($room[$y][$x][$key]);//Remove the path from the list
                        $path2[2] += $path[2]+1; //Sum the lengths, path lengths are measured with no initial step -> compensate with +1
                        $new_paths = find_recursive_paths_from_start($room, $path2, [$y, $x]);
                        foreach ($new_paths as $np) {
                            $return[] = $np;
                        }
                    }
                }
                //If return is null, the path is a dead end
                return $return ?? [[0, 0, PHP_INT_MAX, 0, 0]];
            }
            //There are no connecting paths -> path is a dead end, return it with length set to infinite
            else {
                $path = [0, 0, PHP_INT_MAX, 0, 0];
                return [$path];
            }
            break;
        case 'l': #Going left
            $x += -1;
            //Reached the end of the path
            if (!isset($room[$y][$x])) {
                $path[4] = array_merge([$y], $path[4]);
                return [$path];
            }
            //Try finding more paths
            elseif (!empty($room[$y][$x])) {
                foreach ($room[$y][$x] as $key => $path2) {
                    //Only look at paths that start where the first ends
                    if ($path2[0] === 'r' && $path[4] === $path2[1]) {
                        unset($room[$y][$x][$key]);//Remove the path from the list
                        $path2[2] += $path[2]+1; //Sum the lengths, path lengths are measured with no initial step -> compensate with +1
                        $new_paths = find_recursive_paths_from_start($room, $path2, [$y, $x]);
                        foreach ($new_paths as $np) {
                            $return[] = $np;
                        }
                    }
                }
                //If return is null, the path is a dead end
                return $return ?? [[0, 0, PHP_INT_MAX, 0, 0]];
            }
            //There are no connecting paths -> path is a dead end, return it with length set to infinite
            else {
                $path = [0, 0, PHP_INT_MAX, 0, 0];
                return [$path];
            }
            break;
        case 'r': #Going right
            $x += 1;
            //Reached the end of the path
            if (!isset($room[$y][$x])) {
                $path[4] = array_merge([$y], $path[4]);
                return [$path];
            }
            //Try finding more paths
            elseif (!empty($room[$y][$x])) {
                foreach ($room[$y][$x] as $key => $path2) {
                    //Only look at paths that start where the first ends
                    if ($path2[0] === 'l' && $path[4] === $path2[1]) {
                        unset($room[$y][$x][$key]);//Remove the path from the list
                        $path2[2] += $path[2]+1; //Sum the lengths, path lengths are measured with no initial step -> compensate with +1
                        $new_paths = find_recursive_paths_from_start($room, $path2, [$y, $x]);
                        foreach ($new_paths as $np) {
                            $return[] = $np;
                        }
                    }
                }
                //If return is null, the path is a dead end
                return $return ?? [[0, 0, PHP_INT_MAX, 0, 0]];
            }
            //There are no connecting paths -> path is a dead end, return it with length set to infinite
            else {
                $path = [0, 0, PHP_INT_MAX, 0, 0];
                return [$path];
            }
            break;
        case 'd': #Going down
            $y += 1;
            //Reached the end of the path
            if (!isset($room[$y][$x])) {
                $path[4] = array_merge([$x], $path[4]);
                return [$path];
            }
            //Try finding more paths
            elseif (!empty($room[$y][$x])) {
                foreach ($room[$y][$x] as $key => $path2) {
                    //Only look at paths that start where the first ends
                    if ($path2[0] === 'u' && $path[4] === $path2[1]) {
                        unset($room[$y][$x][$key]);//Remove the path from the list
                        $path2[2] += $path[2]+1; //Sum the lengths, path lengths are measured with no initial step -> compensate with +1
                        $new_paths = find_recursive_paths_from_start($room, $path2, [$y, $x]);
                        foreach ($new_paths as $np) {
                            $return[] = $np;
                        }
                    }
                }
                //If return is null, the path is a dead end
                return $return ?? [[0, 0, PHP_INT_MAX, 0, 0]];
            }
            //There are no connecting paths -> path is a dead end, return it with length set to infinite
            else {
                $path = [0, 0, PHP_INT_MAX, 0, 0];
                return [$path];
            }
            break;
        
    }
}