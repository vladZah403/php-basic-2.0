<?php
//AVERAGE ARR
//$numStr = readline("Number: ");
//$arr = explode(' ', $numStr);
//for ($i = 0; $i < count($arr); $i++) {
//    echo $arr[$i] . "\n";
//}
//$avg = array_sum($arr) / count($arr);
//
//echo "AVERAGE ", $avg, "\n";


$numStr = readline("Number: ");
$arr = explode(' ', $numStr);
$max = $arr[0];
$min = $arr[0];
for ($i = 0; $i < count($arr); $i++) {
    if ($arr[$i] > $max) {
        $max = $arr[$i];
    }
    if ($arr[$i] < $min) {
        $min = $arr[$i];
    }
}
echo "MAX = ", $max ,"\n ";
echo "MIN = ", $min ,"\n ";

