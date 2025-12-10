<?php
$users = [
    ["email" => "yubrajmajhi58@gmail.com"],
    ["email" => "rnchy567@gmail.com"],
    ["email" => "me.shrijaldahal@gmail.com"]
];

$newEmail = "rnchy5657@gmail.com"; 
$found = false;

foreach ($users as $user) {
    if ($user["email"] === $newEmail) {
        $found = true;
        break;
    }
}

if ($found) {
    echo "Email already exists";
} else {
    echo "Email available";
}
?>