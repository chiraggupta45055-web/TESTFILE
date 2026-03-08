<?php
$library = array(
    "Programming" => array(
            "book_name" => "PHP Basics",
            "author" => "Rakesh Sharma",
            "price" => 500
    ),
    "Security" => array(
            "book_name" => "Network Security",
            "author" => "Ankit Verma",
            "price" => 650
    )
);
echo "Programming Section<br>";
echo "Book Name: " . $library["Programming"]["book_name"] . "<br>";
echo "Author: " . $library["Programming"]["author"] . "<br>";
echo "Price: " . $library["Programming"]["price"] . "<br><br>";

echo "Security Section<br>";
echo "Book Name: " . $library["Security"]["book_name"] . "<br>";
echo "Author: " . $library["Security"]["author"] . "<br>";
echo "Price: " . $library["Security"]["price"] . "<br>";
?>