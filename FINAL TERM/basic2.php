<?php

// 1. Simple Interest

$principal = 10000;
$rate = 5;
$time = 2;

$interest = ($principal * $rate * $time) / 100;

echo "1. Simple Interest<br>";
echo "Principal = $principal<br>";
echo "Rate = $rate %<br>";
echo "Time = $time Years<br>";
echo "Simple Interest = $interest<br><br>";


// 2. Prime Number

$number = 17;
$prime = true;

if ($number <= 1) {
    $prime = false;
} else {
    for ($i = 2; $i < $number; $i++) {
        if ($number % $i == 0) {
            $prime = false;
            break;
        }
    }
}

echo "2. Prime Number<br>";

if ($prime) {
    echo "$number is a Prime Number<br><br>";
} else {
    echo "$number is Not a Prime Number<br><br>";
}


// 3. Factorial

$number = 5;
$factorial = 1;

for ($i = 1; $i <= $number; $i++) {
    $factorial = $factorial * $i;
}

echo "3. Factorial<br>";
echo "Number = $number<br>";
echo "Factorial = $factorial<br><br>";


// 4. Sum and Average of Array

$array = array(10, 20, 30, 40, 50);

$sum = 0;
$count = count($array);

for ($i = 0; $i < $count; $i++) {
    $sum = $sum + $array[$i];
}

$average = $sum / $count;

echo "4. Sum and Average<br>";
echo "Sum = $sum<br>";
echo "Average = $average<br><br>";


// 5. Pattern

echo "5. Pattern<br>";

for ($i = 1; $i <= 4; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo $i . " ";
    }
    echo "<br>";
}

?>