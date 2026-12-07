<?php
$file = fopen(__DIR__ . '/Day5example.txt', 'r');
$line = trim(fgets($file), '[]');
//Get inputs as separate array values
$inputs = explode('] [', $line);

// Start with 0
$numbers = array(0);

//Try pressing every button once with every unique number
for($j=0; $j < count($numbers); $j++) {
    for ($i=0; $i < count($inputs); $i++) { 
        $new_number = button_press($inputs[$i], $numbers[$j]);
        $first_button = $first_button ?? $i;
        if (!in_array($new_number, $numbers)) {
            array_push($numbers, $new_number);
            echo "New number: $new_number\n";
        }
    }
}

echo array_sum($numbers);

function button_press($button, $number=0){
    switch ($button[0]) {
        case '*':
            $mult = (int) preg_replace('/\D+/', '', $button);
            $new_number =  $number * $mult;
            break;
        
        case '/':
            $div = (int) preg_replace('/\D+/', '', $button);
            $new_number = (int) ($number / $div);
            break;

        case 'o':
            //Change number to octal representation through repeated division by 8
            $new_number = '';
            while ($number > 0) {
                $remain = $number%8;
                $number = (int) $number/8;
                $new_number = $remain . $new_number;
            }
            $new_number = (int) $new_number;
            break;

        case 'b':
            //Remove last digit
            $new_number = (int) ($number/10);
            break;
            
        default:
            if (preg_match('/^\d+$/', $button)) {
                $number = (string) $number;
                $new_number = (int) ($number . $button);
            }elseif (preg_match('/^\d+->\d+$/', $button)) {
                $button = explode('->', $button);
                $number = (string) $number;
                $new_number = (int) str_replace($button[0], $button[1], $number);
            }
            break;
    }
    if ($new_number>9999) {
        $new_number = (int) $number;
    }
    return $new_number;
}