<?php
$products = array(

    "tshirt" => array(
        "name" => "Black T-Shirt",
        "price" => 799,
        "brand" => "Zara"
        
    ),

    "shirt" => array(
        "name" => "Formal Shirt",
        "price" => 1299,
        "brand" => "H&M"
        
    ),

    "shoes" => array(
        "name" => "Sports Shoes",
        "price" => 2499,
        "brand" => "Nike"
    )
);

echo "Name: " . $products["tshirt"]["name"] . "<br>";
echo "Price: ₹" . $products["tshirt"]["price"] . "<br>";
echo "Brand: " . $products["tshirt"]["brand"] . "<br><br>";

echo "Name: " . $products["shirt"]["name"] . "<br>";
echo "Price: ₹" . $products["shirt"]["price"] . "<br>";
echo "Brand: " . $products["shirt"]["brand"] . "<br><br>";

echo "Name: " . $products["shoes"]["name"] . "<br>";
echo "Price: ₹" . $products["shoes"]["price"] . "<br>";
echo "Brand: " . $products["shoes"]["brand"] . "<br>";
?>
