<?php
$filepath = __DIR__ . '/Day4example.txt';
$file = fopen($filepath, 'r');

for ($i_l=0; $i_l<filesize($filepath); $i_l++) {
    if (($char = fgetc($file)) === false) {
        //End of file reached
        break;
    }
    if ($char === "\n") {
        //Skip newline characters, dont increment index
        $i_l--;
        continue;
    }
    if (empty($pattern)) {
        //Initialize pattern
        $pattern = '?';
        $next_extend = '';
    }
    if ($i_l === (strlen($pattern))) {
        //Remember which character to append after a mismatch
        $next_extend .= $char;
        //echo "Next extension: $next_extend\n";
    }
    $i_p = $i_l % strlen($pattern);
    if ($char !== $pattern[$i_p]) {
        if ($char !== '?') {
            if ($pattern[$i_p] !== '?') {
                //Pattern is wrong, extend it
                $pattern = substr($next_extend, 0, strlen($pattern)+1);
                //Reset the loop with the new pattern
                $i_l = -1;
                fseek($file, 0, SEEK_SET);
            } else {
                //Found candidate to replace ? in pattern
                $pattern[$i_p] = $char;
            }
        }
    }
}
echo strlen($pattern);