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

// Get book ID from URL
$book_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($book_id === 0) {
    header("Location: manage-books-staff.php");
    exit();
}

// Fetch book details
$query = "SELECT * FROM book WHERE book_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: manage-books-staff.php");
    exit();
}

$book = $result->fetch_assoc();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Book</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="icon" href="favicon.ico">
    <link rel="stylesheet" href="edit-book.css">
</head>

<body>
    <div class="header">
        <ion-icon name="people-circle-outline"></ion-icon>
        <div class="header-staff">
            <span>
                <h3>Staff</h3>
            </span>
            <div class="logo">
                <h3>TL<span>ibrary</span></h3>
            </div>
        </div>
    </div>
    <div class="page-header">
        <button class="back-btn" onclick="window.location.href='manage-books-staff.php'">
            <i class="fa fa-arrow-left"></i>
            <span>UPDATE ITEM</span>
        </button>
    </div>
    <div class="notice">
        <i class='bx bx-info-circle'></i>
        <span>This section allows editing or correcting item details.</span>
    </div>

    <!-- Display success/error messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="message success-message">
            <?php 
            echo $_SESSION['success']; 
            unset($_SESSION['success']);
            ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="message error-message">
            <?php 
            echo $_SESSION['error']; 
            unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>

    <div class="content">
        <!-- FIXED: Added form tag with action and method -->
        <form action="process-update-book-staff.php" method="POST">
            <!-- Hidden input to send book ID -->
            <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
            
            <div class="h1">
                <label for="book-title">Book Title: </label> 
                <input type="text" 
                       id="book-title" 
                       name="book_title" 
                       value="<?php echo htmlspecialchars($book['book_title']); ?>" 
                       required>
            </div>
            <div class="h1">
                <label for="book-author">Book Author: </label> 
                <input type="text" 
                       id="book-author" 
                       name="author" 
                       value="<?php echo htmlspecialchars($book['author']); ?>" 
                       required>
            </div>
            <div class="h1">
                <label for="category">Category:</label>
                <select id="category" name="book_type" required>
                    <option value="">Select Type</option>
                    <option value="Borrowable" <?php echo ($book['book_type'] === 'Borrowable') ? 'selected' : ''; ?>>Borrowable</option>
                    <option value="Reference" <?php echo ($book['book_type'] === 'Reference') ? 'selected' : ''; ?>>Reference</option>
                </select>
            </div>
            <div class="h1">
                <label for="quantity">Quantity:</label>
                <input type="number" 
                       id="quantity" 
                       name="quantity" 
                       value="<?php echo $book['quantity']; ?>" 
                       min="0" 
                       required>
            </div>
            <div class="nav">
                <button type="button" onclick="window.location.href='manage-books-staff.php'">Cancel</button>
                <button type="submit" name="update_book">Update Item</button>
            </div>
        </form>
    </div>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>