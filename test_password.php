<?php
$password = "test123";
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Hash: " . $hash . "<br>";

if (password_verify($password, $hash)) {
    echo "Password verified!";
} else {
    echo "Password verification failed!";
}
?>