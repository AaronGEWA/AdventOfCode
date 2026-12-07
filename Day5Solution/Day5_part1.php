<?php
$file = fopen(__DIR__ . '/Day5example.txt', 'r');
$line = trim(fgets($file), '[]');
//Get inputs as separate array values
$inputs = explode('] [', $line);

//Get every combination of three buttons:
$numbers = array();

for ($i=0; $i < count($inputs); $i++) { 
    $number = button_press($inputs[$i], 0);
    for ($j=0; $j < count($inputs); $j++) { 
        $number_j = button_press($inputs[$j], $number);
        for ($k=0; $k < count($inputs); $k++) { 
            $number_k = button_press($inputs[$k], $number_j);
            if (!in_array($number_k, $numbers)) {
                array_push($numbers, $number_k);
            }
        }
    }
}

echo array_sum($numbers);

function button_press($button, $number=0){
    switch ($button[0]) {
        case '*':
            $mult = (int) preg_replace('/\D+/', '', $button);
            $number =  $number * $mult;
            break;
        
        case '/':
            $div = (int) preg_replace('/\D+/', '', $button);
            $number = (int) ($number / $div);
            break;

        case 'o':
            //Change number to octal representation through repeated division by 8
            $new_number = '';
            while ($number > 0) {
                $remain = $number%8;
                $number = (int) $number/8;
                $new_number = $remain . $new_number;
            }
            $number = (int) $new_number;
            break;

        case 'b':
            //Remove last digit
            $number = (int) ($number/10);
            break;
            
        default:
            if (preg_match('/^\d+$/', $button)) {
                $number = (string) $number;
                $number = (int) ($number . $button);
            }elseif (preg_match('/^\d+->\d+$/', $button)) {
                $button = explode('->', $button);
                $number = (string) $number;
                $number = (int) str_replace($button[0], $button[1], $number);
            }
            break;
    }
    return $number;
}