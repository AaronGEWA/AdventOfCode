<?php
$file = fopen(__DIR__ . '/Day8input.txt', 'r');

$seed = fgets($file);
$seed = trim(preg_replace('/^.*:/', '', $seed));
$pwd_start = (int) trim(preg_replace('/^.*:/', '', fgets($file)));
$pwd_len = (int) trim(preg_replace('/^.*:/', '', fgets($file)));
$pwd_start += 100000000000000;

$finalStep = (int) ceil((sqrt(1+8*($pwd_start+$pwd_len-strlen($seed)))-1)/2);
$len_before_final = $finalStep*($finalStep-1)*0.5 + strlen($seed);
$pwd_start = $pwd_start - $len_before_final;

$i = 0;
while (strlen($seed) < 2*$finalStep) {
    $copy = substr($seed, $i, $i+1);
    $seed = $seed . strrev($copy);
    $i++;
}
$copy = strrev(substr($seed, $finalStep-2, $finalStep+1));
echo substr($copy, $pwd_start-1, $pwd_len);