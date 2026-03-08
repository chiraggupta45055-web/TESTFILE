<?php
$a = 20;
$b = 75;
$c = 65;
if($a >= $b && $a >= $c){
    echo "Largest number is: " . $a;
}
elseif($b >= $a && $b >= $c){
    echo "Largest number is: " . $b;
}
else{
    echo "Largest number is: " . $c;
}
?>