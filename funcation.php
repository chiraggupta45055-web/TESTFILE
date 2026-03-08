<?php
function checkPrime($num) {

    if ($num <= 1) {
        return "Not Prime";
    }

    for ($i = 2; $i < $num; $i++) {
        if ($num % $i == 0) {
            return "Not Prime";
        }
    }
    return "Prime";
}
echo checkPrime(7);
?>
