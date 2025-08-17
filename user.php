<?php
class User {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function login($username, $password) {
        $username = trim($username);
        $password = trim($password);
        
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE User_Name = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['Password'])) {
                return $user;
            }
        }
        return false;
    }
    
    public function createUser($data) {
        // Trim all inputs
        $data['Full_Name'] = trim($data['Full_Name']);
        $data['email'] = trim($data['email']);
        $data['phone_Number'] = trim($data['phone_Number']);
        $data['User_Name'] = trim($data['User_Name']);
        $data['Password'] = trim($data['Password']);
        $data['Address'] = trim($data['Address']);
        
        // Hash the password
        $hashedPassword = password_hash($data['Password'], PASSWORD_DEFAULT);
        
        $stmt = $this->conn->prepare("INSERT INTO users (Full_Name, email, phone_Number, User_Name, Password, UserType, Address) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", 
            $data['Full_Name'], 
            $data['email'], 
            $data['phone_Number'], 
            $data['User_Name'], 
            $hashedPassword, 
            $data['UserType'], 
            $data['Address']
        );
        
        return $stmt->execute();
    }
    
    public function getUsers($userType) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE UserType = ? ORDER BY Full_Name");
        $stmt->bind_param("s", $userType);
        $stmt->execute();
        return $stmt->get_result();
    }
    
    public function getUserById($userId) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE userId = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function updateUser($userId, $data) {
        $query = "UPDATE users SET Full_Name=?, email=?, phone_Number=?, Address=?";
        $params = [$data['Full_Name'], $data['email'], $data['phone_Number'], $data['Address']];
        $types = "ssss";
        
        if (!empty($data['Password'])) {
            $query .= ", Password=?";
            $hashedPassword = password_hash($data['Password'], PASSWORD_DEFAULT);
            $params[] = $hashedPassword;
            $types .= "s";
        }
        
        $query .= " WHERE userId=?";
        $params[] = $userId;
        $types .= "i";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param($types, ...$params);
        return $stmt->execute();
    }
    
    public function deleteUser($userId) {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE userId = ?");
        $stmt->bind_param("i", $userId);
        return $stmt->execute();
    }
    
    public function usernameExists($username, $excludeUserId = null) {
        $query = "SELECT userId FROM users WHERE User_Name = ?";
        $params = [$username];
        $types = "s";
        
        if ($excludeUserId) {
            $query .= " AND userId != ?";
            $params[] = $excludeUserId;
            $types .= "i";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }
    
    public function emailExists($email, $excludeUserId = null) {
        $query = "SELECT userId FROM users WHERE email = ?";
        $params = [$email];
        $types = "s";
        
        if ($excludeUserId) {
            $query .= " AND userId != ?";
            $params[] = $excludeUserId;
            $types .= "i";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }
}
?>