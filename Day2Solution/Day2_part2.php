<?php
$file = fopen(__DIR__ . '/Day2input.txt', 'r');
$count = array();
// Count number of occurences of each char
while (($char = fgetc($file)) !== false) {
    $char = trim($char);
    if (empty($count[$char])) {
        $count[$char] = 1;
    } else {
        $count[$char]++;
    }
    
}
$chars = array('r','o','y','g','b','v');
$final_count = 0;
$skip_num = 0;
for ($i=0; $i <6 ; $i++) { 
    $char = $chars[6-$i] ?? 'r';
    if (array_key_exists($char, $count)){   //Only count chars that exist in the array
        // Each equal char adds 6 to the final distance, except the first if !='r'. Skipping chars reduces distance by 1
        $final_count += $count[$char]*6-($i==0 ? 0 : 1) - $skip_num;
        $skip_num = 0; //Reset skip counter
    } else {
        $skip_num++; //count number of skipped steps
    }
    echo $char . ' ' . $final_count . "\n";
}
echo $final_count;