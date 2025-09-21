<?php
require_once 'config.php';

// Function to register a new user
function registerUser($username, $email, $password, $confirm_password) {
    global $conn;

    // Validate input
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        return "All fields are required.";
    }

    if ($password !== $confirm_password) {
        return "Passwords do not match.";
    }

    // Check if username or email already exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        return "Username or email already exists.";
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user into the database
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt->execute()) {
        return true;
    } else {
        return "Error: " . $stmt->error;
    }
}

// Function to log in a user
function loginUser($email, $password) {
    global $conn;

    // Validate input
    if (empty($email) || empty($password)) {
        return "Email and password are required.";
    }

    // Retrieve user from the database
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            return $user['role'];
        } else {
            return "Invalid password.";
        }
    } else {
        return "User not found.";
    }
}

// Function to get all users (for admin)
function getAllUsers() {
    global $conn;
    $users = [];

    $sql = "SELECT id, username, email, role FROM users";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }

    return $users;
}


// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'register') {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        $message = registerUser($username, $email, $password, $confirm_password);

        if ($message === true) {
            header("Location: ../public/login.php?registration_success=1");
            exit();
        } else {
            header("Location: ../public/register.php?error=" . urlencode($message));
            exit();
        }
    } elseif ($action === 'login') {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $role = loginUser($email, $password);

        if ($role === 'admin') {
            header("Location: ../public/admin_dashboard.php");
            exit();
        } elseif ($role === 'user') {
            header("Location: ../index.php");
            exit();
        } else {
            header("Location: ../public/login.php?error=" . urlencode($role));
            exit();
        }
    }
}

// Function to log out a user
function logoutUser() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    session_unset();
    session_destroy();
    header("Location: ../public/login.php");
    exit();
}

// Check for logout action
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    logoutUser();
}
?>
