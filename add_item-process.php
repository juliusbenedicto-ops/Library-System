<?php
session_start();

// Database configuration
$host = 'localhost';
$dbname = 'library_system_db';
$username = 'root';
$password = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Create database connection
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Get form data
        $book_title = trim($_POST['book_title']);
        $author = trim($_POST['author']);
        $category = trim($_POST['category']);
        $isbn = trim($_POST['isbn']);
        $publisher = trim($_POST['publisher']);
        $year_published = trim($_POST['year_published']);
        $quantity = intval($_POST['quantity']);
        $book_type = $_POST['book_type']; // borrowable or reference

        // Handle file upload
        $book_image = null;
        if (isset($_FILES['book_image']) && $_FILES['book_image']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $file_type = $_FILES['book_image']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                $file_extension = pathinfo($_FILES['book_image']['name'], PATHINFO_EXTENSION);
                $new_filename = uniqid('book_') . '.' . $file_extension;
                $upload_path = 'uploads/' . $new_filename;
                
                // Create uploads directory if it doesn't exist
                if (!file_exists('uploads')) {
                    mkdir('uploads', 0777, true);
                }
                
                if (move_uploaded_file($_FILES['book_image']['tmp_name'], $upload_path)) {
                    $book_image = $new_filename;
                } else {
                    $_SESSION['error'] = "Failed to upload image.";
                    header("Location: add-item-process.php");
                    exit();
                }
            } else {
                $_SESSION['error'] = "Invalid file type. Only JPG, PNG, and GIF are allowed.";
                header("Location: add-item-process.php");
                exit();
            }
        }

        // Prepare SQL statement
        $sql = "INSERT INTO book (book_title, author, category, isbn, publisher, year_published, quantity, book_type, book_image) 
                VALUES (:book_title, :author, :category, :isbn, :publisher, :year_published, :quantity, :book_type, :book_image)";
        
        $stmt = $conn->prepare($sql);
        
        // Bind parameters
        $stmt->bindParam(':book_title', $book_title);
        $stmt->bindParam(':author', $author);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':isbn', $isbn);
        $stmt->bindParam(':publisher', $publisher);
        $stmt->bindParam(':year_published', $year_published);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':book_type', $book_type);
        $stmt->bindParam(':book_image', $book_image);
        
        // Execute the statement
        if ($stmt->execute()) {
            $_SESSION['success'] = "New item was added successfully!";
            header("Location: manage-books-admin.php?type=" . $book_type);
            exit();
        } else {
            $_SESSION['error'] = "Failed to add book.";
            header("Location: add-item-process.php");
            exit();
        }
        
    } catch(PDOException $e) {
        if ($e->getCode() == 23000) {
            $_SESSION['error'] = "A book with this ISBN already exists.";
        } else {
            $_SESSION['error'] = "Database error: " . $e->getMessage();
        }
        header("Location: add-item-process.php");
        exit();
    }
} else {
    // If not POST request, redirect to add item page
    header("Location: add-item-process.php");
    exit();
}
?>