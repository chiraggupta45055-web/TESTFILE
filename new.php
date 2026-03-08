<?php
$hospital = array(
    "room1" => array(
        "name" => "rahul",
        "age" => 35,
        "disease" => "cold"
    ),
    "room2" => array(
        "name" => "priya",
        "age" => 88,
        "disease" => "cancer"
    )
);
echo "Ward 1<br>";
echo "Name: " . $hospital["room1"]["name"] . "<br>";
echo "Age: " . $hospital["room1"]["age"] . "<br>";
echo "Disease: " . $hospital["room1"]["disease"] . "<br><br>";

echo "Ward 2<br>";
echo "Name: " . $hospital["room2"]["name"] . "<br>";
echo "Age: " . $hospital["room2"]["age"] . "<br>";
echo "Disease: " . $hospital["room2"]["disease"] . "<br>";
?>