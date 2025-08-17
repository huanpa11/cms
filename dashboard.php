<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$user = $_SESSION['user'];

switch ($user['UserType']) {
    case 'Super_User':
        header("Location: super_dashboard.php");
        break;
    case 'Administrator':
        header("Location: admin_dashboard.php");
        break;
    case 'Author':
        header("Location: author_dashboard.php");
        break;
    default:
        header("Location: index.php");
}
exit();
?>