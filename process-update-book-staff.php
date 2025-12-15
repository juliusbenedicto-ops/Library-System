<?php
session_start();

// Check if user is logged in and is Staff
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Staff') {
    header("Location: index.php");
    exit();
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'library_system_db');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Check if form was submitted
if (isset($_POST['update_book'])) {
    // Get form data
    $book_id = intval($_POST['book_id']);
    $book_title = trim($_POST['book_title']);
    $author = trim($_POST['author']);
    $book_type = $_POST['book_type'];
    $quantity = intval($_POST['quantity']);
    
    // Validate inputs
    if (empty($book_title) || empty($author) || empty($book_type)) {
        $_SESSION['error'] = "All fields are required!";
        header("Location: edit-book-staff.php?id=" . $book_id);
        exit();
    }
    
    if ($quantity < 0) {
        $_SESSION['error'] = "Quantity cannot be negative!";
        header("Location: edit-book-staff.php?id=" . $book_id);
        exit();
    }
    
    // Check if status column exists in database
    $check_column = $conn->query("SHOW COLUMNS FROM book LIKE 'status'");
    
    if ($check_column->num_rows > 0) {
        // Status column exists - update with status
        $query = "UPDATE book SET 
                  book_title = ?, 
                  author = ?, 
                  book_type = ?, 
                  quantity = ?,  
                  WHERE book_id = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssisi", $book_title, $author, $book_type, $quantity, $book_id);
    } else {
        // Status column doesn't exist - update without status
        $query = "UPDATE book SET 
                  book_title = ?, 
                  author = ?, 
                  book_type = ?, 
                  quantity = ? 
                  WHERE book_id = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssii", $book_title, $author, $book_type, $quantity, $book_id);
    }
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Book updated successfully!";
        header("Location: manage-books-staff.php");
    } else {
        $_SESSION['error'] = "Failed to update book. Please try again.";
        header("Location: edit-book-staff.php?id=" . $book_id);
    }
    
    $stmt->close();
} else {
    // If accessed directly without form submission
    header("Location: manage-books-staff.php");
}

$conn->close();
exit();
?>