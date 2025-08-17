<?php
session_start();
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['UserType'], ['Super_User', 'Administrator'])) {
    header("Location: index.php");
    exit();
}

require_once 'connection.php';
require_once 'User.php';

$userObj = new User($conn);
$success = '';
$error = '';

// Get user ID from URL
$userId = isset($_GET['userId']) ? (int)$_GET['userId'] : 0;
if ($userId <= 0) {
    header("Location: manage_users.php");
    exit();
}

// Get user data
$user = $userObj->getUserById($userId);
if (!$user) {
    header("Location: manage_users.php");
    exit();
}

// Check if current user can manage this user
$userType = ($_SESSION['user']['UserType'] == 'Super_User') ? 'Administrator' : 'Author';
if ($user['UserType'] != $userType) {
    header("Location: manage_users.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'Full_Name' => trim($_POST['Full_Name']),
        'email' => trim($_POST['email']),
        'phone_Number' => trim($_POST['phone_Number']),
        'Address' => trim($_POST['Address']),
        'Password' => trim($_POST['Password'])
    ];
    
    // Validate input
    if (empty($data['Full_Name']) || empty($data['email'])) {
        $error = "Full name and email are required";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } elseif ($userObj->emailExists($data['email'], $userId)) {
        $error = "Email already exists";
    } else {
        if ($userObj->updateUser($userId, $data)) {
            $success = "User updated successfully";
            // Refresh user data
            $user = $userObj->getUserById($userId);
        } else {
            $error = "Failed to update user";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update <?php echo $userType; ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="password"], textarea { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            box-sizing: border-box; 
        }
        textarea { height: 100px; resize: vertical; }
        input[type="submit"] { 
            background-color: #4CAF50; 
            color: white; 
            padding: 10px 15px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            width: 100%; 
        }
        input[type="submit"]:hover { background-color: #45a049; }
        .error { color: red; margin-bottom: 15px; }
        .success { color: green; margin-bottom: 15px; }
        .back-link { display: block; margin-top: 20px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Update <?php echo $userType; ?></h1>
        <?php if ($success) echo "<div class='success'>$success</div>"; ?>
        <?php if ($error) echo "<div class='error'>$error</div>"; ?>
        
        <form method="post">
            <div class="form-group">
                <label for="Full_Name">Full Name:</label>
                <input type="text" id="Full_Name" name="Full_Name" value="<?php echo htmlspecialchars($user['Full_Name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="phone_Number">Phone Number:</label>
                <input type="text" id="phone_Number" name="phone_Number" value="<?php echo htmlspecialchars($user['phone_Number']); ?>">
            </div>
            <div class="form-group">
                <label for="Address">Address:</label>
                <textarea id="Address" name="Address"><?php echo htmlspecialchars($user['Address']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="Password">New Password (leave blank to keep current):</label>
                <input type="password" id="Password" name="Password">
            </div>
            <div class="form-group">
                <input type="submit" value="Update <?php echo $userType; ?>">
            </div>
        </form>
        
        <a href="manage_users.php" class="back-link">Back to Manage Users</a>
    </div>
</body>
</html>