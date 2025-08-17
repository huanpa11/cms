<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['UserType'] != 'Administrator') {
    header("Location: index.php");
    exit();
}

require_once 'connection.php';
require_once 'User.php';
require_once 'Article.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .menu { list-style-type: none; padding: 0; }
        .menu li { margin-bottom: 10px; }
        .menu a { display: block; padding: 10px 15px; background-color: #2196F3; color: white; text-decoration: none; border-radius: 4px; }
        .menu a:hover { background-color: #0b7dda; }
        .logout { background-color: #f44336; }
        .logout:hover { background-color: #d32f2f; }
        .welcome { margin-bottom: 20px; padding: 10px; background-color: #e7f3fe; border-left: 6px solid #2196F3; }
    </style>
</head>
<body>
    <div class="container">
        <div class="welcome">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user']['Full_Name']); ?></h1>
            <p>You are logged in as an Administrator</p>
        </div>
        
        <ul class="menu">
            <li><a href="update_profile.php">Update My Profile</a></li>
            <li><a href="manage_users.php">Manage Authors</a></li>
            <li><a href="manage_articles.php">Manage Articles</a></li>
            <li><a href="view_articles.php">View Articles</a></li>
            <li><a href="logout.php" class="logout">Logout</a></li>
        </ul>
    </div>
</body>
</html>