<?php
//ЗАДАНИЕ 1
echo "----- ЗАДАНИЕ 1 -----<br>";

$letters = ['a', 'b', 'c', 'd', 'e'];
$capitals = array_map('strtoupper', $letters);

print_r($capitals);

echo "<br><br>";
//ЗАДАНИЕ 2
echo "----- ЗАДАНИЕ 2 -----<br>";

$arr = ['a', 'b', 'c', 'd', 'e'];
echo $arr[count($arr)-1];

echo "<br><br>";
//ЗАДАНИЕ 3
echo "----- ЗАДАНИЕ 3 -----<br>";

$nums = [1, 64 , 9 , 3, 0];
if(array_search(3, $nums))
    echo "тут есть 3";
else echo "тут нет 3";

echo "<br><br>";
//ЗАДАНИЕ 4
echo "----- ЗАДАНИЕ 4 -----<br>";

$letters = ['a', 'b', 'c'];
$numbers = [1, 2, 3];
print_r(array_merge($numbers, $letters));

echo "<br><br>";
//ЗАДАНИЕ 5
echo "----- ЗАДАНИЕ 5 -----<br>";

$nums = [1, 2, 3, 4, 5];
$result = array_slice($nums, 1, 3);
print_r($result);

echo "<br><br>";
//ЗАДАНИЕ 6
echo "----- ЗАДАНИЕ 6 -----<br>";

$array = ['a' => 1, 'b' => 2, 'c' => 3];
$keys = array_keys($array);
$values = array_values($array);
print_r($keys); echo '<br>'; print_r($values);

echo "<br><br>";
//ЗАДАНИЕ 7
echo "----- ЗАДАНИЕ 7 -----<br>";

$array_combined = array_combine($keys, $values);
print_r($array_combined);

echo "<br><br>";
//ЗАДАНИЕ 8
echo "----- ЗАДАНИЕ 8 -----<br>";

$array = ['a', '-', 'b', '-', 'c', '-', 'd'];
$dash_index = array_search('-', $array);
echo "первый - на позиции " . $dash_index;

echo "<br><br>";
//ЗАДАНИЕ 9
echo "----- ЗАДАНИЕ 9 -----<br>";

$array = ['3'=>'a', '1'=>'c', '2'=>'e', '4'=>'b'];
print_r($array); echo ' - исходный<br>';
ksort($array);
print_r($array); echo ' - по ключам<br>';
asort($array);
print_r($array); echo ' - по значнием<br>';
krsort($array);
print_r($array); echo ' - по ключам (убыв)<br>';
arsort($array);
print_r($array); echo ' - по значениям (убыв)<br>';

echo "<br><br>";
//ЗАДАНИЕ 10
echo "----- ЗАДАНИЕ 10 -----<br>";

$nums_str = '1234567890';
$nums_arr = str_split($nums_str);
print_r($nums_arr);
$sum = array_sum($nums_arr);
echo ' сумма элементов - ' . $sum;

echo "<br><br>";
//ЗАДАНИЕ 10
echo "----- ЗАДАНИЕ 11 -----<br>";

$array = array_fill(0, 10, 'x');
print_r($array);

echo "<br><br>";
//ЗАДАНИЕ 10
echo "----- ЗАДАНИЕ 12 -----<br>";

$nums1 = [1, 2, 3, 4, 5];
$nums2 = [3, 4, 5, 6, 7];
$nums12 = array_intersect($nums1, $nums2);
print_r($nums12);

?>
