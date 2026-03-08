<?php

$conn = mysqli_connect("localhost", "root", "", "onlineshoppingdb");

if($conn){
    echo "successful";
} else {
    echo "not connected";
}

?>
