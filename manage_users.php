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
$userType = ($_SESSION['user']['UserType'] == 'Super_User') ? 'Administrator' : 'Author';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $data = [
            'Full_Name' => trim($_POST['Full_Name']),
            'email' => trim($_POST['email']),
            'phone_Number' => trim($_POST['phone_Number']),
            'User_Name' => trim($_POST['User_Name']),
            'Password' => trim($_POST['Password']),
            'UserType' => $userType,
            'Address' => trim($_POST['Address'])
        ];
        
        // Validate input
        if (empty($data['Full_Name']) || empty($data['email']) || empty($data['User_Name']) || empty($data['Password'])) {
            $error = "All fields except phone and address are required";
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email format";
        } elseif ($userObj->usernameExists($data['User_Name'])) {
            $error = "Username already exists";
        } elseif ($userObj->emailExists($data['email'])) {
            $error = "Email already exists";
        } else {
            if ($userObj->createUser($data)) {
                $success = "$userType created successfully";
            } else {
                $error = "Failed to create $userType";
            }
        }
    } elseif (isset($_POST['delete'])) {
        $userId = (int)$_POST['userId'];
        if ($userObj->deleteUser($userId)) {
            $success = "$userType deleted successfully";
        } else {
            $error = "Failed to delete $userType";
        }
    }
}

$users = $userObj->getUsers($userType);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage <?php echo $userType; ?>s</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1, h2 { color: #333; }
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
        }
        input[type="submit"]:hover { background-color: #45a049; }
        .delete-btn { 
            background-color: #f44336; 
            color: white; 
            padding: 5px 10px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
        }
        .delete-btn:hover { background-color: #d32f2f; }
        .error { color: red; margin-bottom: 15px; }
        .success { color: green; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f2f2f2; }
        .back-link { display: block; margin-top: 20px; }
        .actions { white-space: nowrap; }
        .actions a { margin-right: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Manage <?php echo $userType; ?>s</h1>
        <?php if ($success) echo "<div class='success'>$success</div>"; ?>
        <?php if ($error) echo "<div class='error'>$error</div>"; ?>
        
        <h2>Add New <?php echo $userType; ?></h2>
        <form method="post">
            <div class="form-group">
                <label for="Full_Name">Full Name:</label>
                <input type="text" id="Full_Name" name="Full_Name" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone_Number">Phone Number:</label>
                <input type="text" id="phone_Number" name="phone_Number">
            </div>
            <div class="form-group">
                <label for="User_Name">Username:</label>
                <input type="text" id="User_Name" name="User_Name" required>
            </div>
            <div class="form-group">
                <label for="Password">Password:</label>
                <input type="password" id="Password" name="Password" required>
            </div>
            <div class="form-group">
                <label for="Address">Address:</label>
                <textarea id="Address" name="Address"></textarea>
            </div>
            <div class="form-group">
                <input type="submit" name="add" value="Add <?php echo $userType; ?>">
            </div>
        </form>
        
        <h2>Existing <?php echo $userType; ?>s</h2>
        <?php if ($users->num_rows > 0): ?>
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Username</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
            <?php while ($user = $users->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['Full_Name']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['User_Name']); ?></td>
                <td><?php echo htmlspecialchars($user['phone_Number']); ?></td>
                <td class="actions">
                    <a href="update_user.php?userId=<?php echo $user['userId']; ?>">Edit</a>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="userId" value="<?php echo $user['userId']; ?>">
                        <input type="submit" name="delete" value="Delete" class="delete-btn" onclick="return confirm('Are you sure you want to delete this <?php echo $userType; ?>?')">
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
        <p>No <?php echo strtolower($userType); ?>s found</p>
        <?php endif; ?>
        
        <a href="<?php echo strtolower($_SESSION['user']['UserType']); ?>_dashboard.php" class="back-link">Back to Dashboard</a>
    </div>
</body>
</html>