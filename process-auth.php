<?php
session_start();
require_once 'classes/Authentication.php';

// Database connection
$conn = new mysqli('localhost', 'root', '', 'library_system_db');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Create Authentication object
$auth = new Authentication($conn);

// Determine action
$action = $_POST['action'] ?? '';

if ($action === 'login') {
    // Handle Login
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $user = $auth->login($email, $password);
    
    if ($user) {
        // Polymorphism in action - getDashboardUrl() returns different URLs
        header("Location: " . $user->getDashboardUrl());
        exit();
    } else {
        // Get errors and display
        $errors = $auth->getErrors();
        $_SESSION['error'] = implode('<br>', $errors);
        header("Location: index.php");
        exit();
    }
    
} elseif ($action === 'register') {
    // Handle Registration
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if ($auth->register($name, $email, $password, $confirmPassword)) {
        $_SESSION['success'] = "Account created successfully! Please login.";
        header("Location: index.php");
        exit();
    } else {
        // Get errors and display
        $errors = $auth->getErrors();
        $_SESSION['error'] = implode('<br>', $errors);
        header("Location: register.php");
        exit();
    }
    
} else {
    // Invalid action
    header("Location: index.php");
    exit();
}
?>