<?php
$students = array(
    "Chirag" => array(
        "English" => 65,
        "Maths" => 70,
        "Science" => 68,
        "Geography" => 72
    ),
    "Ayush" => array(
        "English" => 20,
        "Maths" => 25,
        "Science" => 30,
        "Geography" => 22
    ),
    "Axar" => array(
        "English" => 75,
        "Maths" => 80,
        "Science" => 78,
        "Geography" => 82
    ),
    "Akshat" => array(
        "English" => 68,
        "Maths" => 65,
        "Science" => 70,
        "Geography" => 67
    ),
    "Arman" => array(
        "English" => 72,
        "Maths" => 69,
        "Science" => 74,
        "Geography" => 71
    )
);
foreach ($students as $name => $subjects) {
    $total = 0;
    echo "<h3>Student Name: $name</h3>";
    foreach ($subjects as $subject => $marks) {
        echo $subject . " : " . $marks . "<br>";
        $total = $total + $marks;
    }
    $percentage = ($total / 400) * 100;
    $result = ($percentage >= 40) ? "Pass" : "Fail";
    echo "Total Marks: " . $total . "<br>";
    echo "Percentage: " . $percentage . "%<br>";
    echo "Result: <b>" . $result . "</b>";
    echo "<hr>";
}
?>