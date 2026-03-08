<?php
$numbers = array(10, 25, 30, 45, 60);
$search = 30;
$result = array_search($search, $numbers);
if ($result !== false) {
    echo "Number  at index: " . $result;
} else {
    echo "Number not index";
}
?>
