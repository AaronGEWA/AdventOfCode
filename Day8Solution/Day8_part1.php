<?php
$file = fopen(__DIR__ . '/Day8input.txt', 'r');

$seed = fgets($file);
$seed = trim(preg_replace('/^.*:/', '', $seed));
$pwd_start = (int) trim(preg_replace('/^.*:/', '', fgets($file)));
$pwd_len = (int) trim(preg_replace('/^.*:/', '', fgets($file)));

$i = 0;
while (strlen($seed) < ($pwd_len + $pwd_start)) {
    $copy = substr($seed, $i, $i+1);
    $seed = $seed . strrev($copy);
    $i++;
}
echo substr($seed, $pwd_start-1, $pwd_len);