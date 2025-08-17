<?php
require_once 'connection.php';
require_once 'User.php';

$userObj = new User($conn);
$user = $userObj->login("your_username", "your_password");

if ($user) {
    echo "Login successful!";
} else {
    echo "Login failed!";
}
?>