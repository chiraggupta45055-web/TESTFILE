<?php
session_start();

$_SESSION["name"] = "Chirag";
$_SESSION["age"] = 20;

echo "Session variables are set.";
?>
