<?php
$file = fopen(__DIR__ . '/Day4example.txt', 'r');
$instructions = 0;

while (($line = fgets($file)) !== false) {
    $line = trim($line);
    //Lines of only ? and at most 1 type of letter require 1 instruction
    if (preg_match("/^[r\?]+$|^[o\?]+$|^[y\?]+$|^[g\?]+$|^[b\?]+$|^[v\?]+$/", $line)) {
        $instructions++;
    } 
    // Goal: Find length of shortest repeating pattern covering the whole string
    else {
        $pattern = $line[0];
        for ($i_l=0; $i_l < strlen($line); $i_l++) { //$i_l: index of line
            $i_p = $i_l % strlen($pattern);  //$i_p: index of pattern
            if ($line[$i_l] !== $pattern[$i_p]) {
                if ($line[$i_l] !== '?') {
                    if ($pattern[$i_p] !== '?') {
                        //Pattern is wrong, extend it
                        $pattern = substr($line, 0, strlen($pattern)+1);
                        $i_l = 0;
                    } else {
                        //Found candidate for patterns '?' character
                        $pattern[$i_p] = $line[$i_l];
                    }
                }
            }
        }
        $instructions += strlen($pattern);
        echo "line: $line, pattern: $pattern\n";
    }
    echo "count: $instructions\n";
}