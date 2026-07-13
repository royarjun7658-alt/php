<?php
$name = "Ram";
$mobile = "9812345678";

// Name Validation (Only alphabets)
if (preg_match("/^[A-Za-z]+$/", $name)) {
    echo "Valid Name<br>";
} else {
    echo "Invalid Name<br>";
}

// Mobile Validation (Starts with 97 or 98 and contains 10 digits)
if (preg_match("/^(97|98)[0-9]{8}$/", $mobile)) {
    echo "Valid Mobile Number";
} else {
    echo "Invalid Mobile Number";
}
?>