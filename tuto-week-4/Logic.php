<?php
echo "Name: Yubraj<br>";
echo "2025-12-04: " . date("l, d F Y") . "<br>";
$hour = date("H"); 
if ($hour < 12) {
    echo "It's morning.";
} elseif ($hour < 17) {
    echo "It's afternoon.";
} else {
    echo "It's evening.";
}
?>