<?php
session_start();

// Database configuration
$host = 'localhost';
$dbname = 'library_system_db';
$username = 'root';
$password = '';

// Check if book ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Invalid book ID.";
    header("Location: manage-books-admin.php");
    exit();
}

$book_id = intval($_GET['id']);

try {
    // Create database connection
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // First, get the book details to find the image and book type
    $stmt = $conn->prepare("SELECT book_image, book_type FROM book WHERE book_id = :book_id");
    $stmt->bindParam(':book_id', $book_id);
    $stmt->execute();
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$book) {
        $_SESSION['error'] = "Book not found.";
        header("Location: manage-books-admin.php");
        exit();
    }
    
    $book_type = $book['book_type'];
    $book_image = $book['book_image'];
    
    // Delete the book from database
    $delete_stmt = $conn->prepare("DELETE FROM book WHERE book_id = :book_id");
    $delete_stmt->bindParam(':book_id', $book_id);
    
    if ($delete_stmt->execute()) {
        // If book has an image, delete the image file
        if ($book_image && file_exists('uploads/' . $book_image)) {
            unlink('uploads/' . $book_image);
        }
        
        $_SESSION['success'] = "Book deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete book.";
    }
    
    // Redirect back to the appropriate book type page
    header("Location: manage-books-admin.php?type=" . $book_type);
    exit();
    
} catch(PDOException $e) {
    $_SESSION['error'] = "Database error: " . $e->getMessage();
    header("Location: manage-books-admin.php");
    exit();
}
?>