<?php
$file = fopen(__DIR__ . '/Day3input.txt', 'r');
$count = 0;
$line_num = 0;

while (($line = fgets($file)) !== false) {
    $line_num++;
    for ($i=0; $i < strlen($line); $i++) { 
        if ($line[$i] === '#') { 
            $pointer_pos = ftell($file);
            //First find grid aligned squares
            //Continue iterating until a second # is found
            for ($j=$i+1; $j < strlen($line); $j++) { 
                if ($line[$j] === '#') {
                    $side_len = $j - $i;
                    //Skip forward trough the file
                    for ($n=0; $n < $side_len-1; $n++) { 
                        fgets($file);
                    }
                    $line2 = fgets($file);
                    if ($line2  && $line2[$i] === '#' && $line2[$j] === '#') {
                        $count++;
                    }
                    //Place pointer back where it was
                    fseek($file, $pointer_pos, SEEK_SET);
                }
            }
            //Now find rotated squares: Next # can at most be $i lines down
            for ($j=1; $j <= $i; $j++) { // $j: number of lines down from initial '#'
                if (($line2 = fgets($file)) !== false) {
                    for ($k=$i+1; $k < strlen($line2); $k++) { //$k: character index of next '#'
                        if ($line2[$k] === '#') {
                            //Determine which lines to get:
                            //Initial line $line_num plus ($k-$i) and secondary line ($j) plus ($k-$i)
                            //Character index to check: 
                            //First: target is $j spaces left of $i, Second: target is $j spaces left of $k
                            $pointer_pos_j = ftell($file);
                            for ($n=0; $n < ($k-$i-1); $n++) { 
                                fgets($file);
                            }
                            if (($line3 = fgets($file)) !== false && $line3[$k-$j] === '#') {
                                //Get line 4
                                fseek($file, $pointer_pos, SEEK_SET); //Set pointer back
                                for ($m=0; $m < ($k-$i-1); $m++) { 
                                    fgets($file);
                                }
                                if (($line4 = fgets($file)) !== false && $line4[$i-$j] === '#') {
                                    $count++;
                                }
                            }
                            fseek($file, $pointer_pos_j, SEEK_SET); //Set pointer back where it was before the second # was found
                        }
                    }
                }
            }
            fseek($file, $pointer_pos, SEEK_SET);
        }
    }
}
fclose($file);
echo "\nFinal Count: " . $count;
exit();
?>