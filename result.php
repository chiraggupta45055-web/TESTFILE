<?php
// $name = "Rahul";
// $english = 65;
// $maths = 5;
// $science = 5;
// $geography = 5;
// $total = $english+ $maths+ $science+ $geography;
// // echo "Total Marks = $total / 500";
// $totalmarks = 80;
// $maxMarks = 500;
// $percentage = ($total / $maxMarks) * 100;
// $result = ($percentage >= 40) ? "PASS" : "FAIL";
// echo "Name: $name <br>";
// echo "English: $english <br>";
// echo "Maths: $maths <br>";
// echo "Science: $science <br>";
// echo "Geography: $geography <br>";
// echo "Total Marks: $total / $maxMarks <br>";
// echo "Percentage: $percentage % <br>";
// echo "Result: $result";
$cars = array (
  array("Volvo", 22, 18),
  array("BMW", 15, 13),
  array("Saab", 5, 2),
  array("Land Rover", 17, 15)
);
for ($row = 0; $row < 4; $row++) {
  echo "<p><b>Row number $row</b></p>";
  echo "<ul>";
    for ($col = 0; $col < 3; $col++) {
      echo "<li>".$cars[$row][$col]."</li>";
    }
  echo "</ul>";
}
echo "<table>";
echo "<tr><th>Brand</th><th>Stock</th><th>Sold</th></tr>";

foreach ($cars as $row) {
  echo "<tr>";
  foreach ($row as $cell) {
    echo "<td>" . $cell . "</td>";
  }
  echo "</tr>";
}
echo "</table>";
?>

