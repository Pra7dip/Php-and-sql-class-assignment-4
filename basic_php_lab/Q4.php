<?php
$a = 20;
$b = 19;
$c = 15;

if ($a >= $b && $a >= $c) {
    echo "Largest number is $a";
} 
else if ($b >= $a && $b >= $c) {
    echo "Largest number is $b";
} 
else {
    echo "Largest number is $c";
}
?>