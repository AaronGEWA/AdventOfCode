<?php
$file = fopen(__DIR__ . '/Day3input.txt', 'r');
$count = 0;

while (($line = fgets($file)) !== false) {
    for ($i=0; $i < strlen($line); $i++) { 
        if ($line[$i] === '#') { 
            //Continue iterating until a second # is found
            for ($j=$i+1; $j < strlen($line); $j++) { 
                if ($line[$j] === '#') {
                    $side_len = $j - $i;
                    $pointer_pos = ftell($file);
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
        }
    }
}
fclose($file);
echo "\nFinal Count: " . $count;
exit();
?>