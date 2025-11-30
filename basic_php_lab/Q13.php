<?php
$n = 20;
$fact = 1;

for ($i = 1; $i <= $n; $i++) {
    $fact *= $i;
}

echo "Factorial of $n is $fact";
?>