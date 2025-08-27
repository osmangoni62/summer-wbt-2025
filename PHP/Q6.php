<?php
$numbers = array(5, 10, 25, 35, 50);
$search = 35;
$found = false;

foreach ($numbers as $num) {
    if ($num == $search) {
        $found = true;
        break;
    }
}
if ($found) {
    echo "element $search founded.";
} else {
    echo "Element $search not founded.";
}
?>
