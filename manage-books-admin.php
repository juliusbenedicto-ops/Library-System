<?php
session_start();

// Database configuration
$host = 'localhost';
$dbname = 'library_system_db';
$username = 'root';
$password = '';


// Get book type from URL parameter, default to 'all'
$book_type = isset($_GET['type']) ? $_GET['type'] : 'all';

// Get search query from URL parameter
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// Fetch books from database
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch all books
    if (!empty($search_query)) {
        $stmt_all = $conn->prepare("SELECT * FROM book WHERE (book_title LIKE :search OR author LIKE :search) ORDER BY date_added DESC");
        $search_param = '%' . $search_query . '%';
        $stmt_all->bindParam(':search', $search_param);
    } else {
        $stmt_all = $conn->prepare("SELECT * FROM book ORDER BY date_added DESC");
    }
    $stmt_all->execute();
    $all_books = $stmt_all->fetchAll(PDO::FETCH_ASSOC);

    // Fetch borrowable books with search filter
    if (!empty($search_query)) {
        $stmt_borrowable = $conn->prepare("SELECT * FROM book WHERE book_type = 'borrowable' AND (book_title LIKE :search OR author LIKE :search) ORDER BY date_added DESC");
        $stmt_borrowable->bindParam(':search', $search_param);
    } else {
        $stmt_borrowable = $conn->prepare("SELECT * FROM book WHERE book_type = 'borrowable' ORDER BY date_added DESC");
    }
    $stmt_borrowable->execute();
    $borrowable_books = $stmt_borrowable->fetchAll(PDO::FETCH_ASSOC);

    // Fetch reference books with search filter
    if (!empty($search_query)) {
        $stmt_reference = $conn->prepare("SELECT * FROM book WHERE book_type = 'reference' AND (book_title LIKE :search OR author LIKE :search) ORDER BY date_added DESC");
        $stmt_reference->bindParam(':search', $search_param);
    } else {
        $stmt_reference = $conn->prepare("SELECT * FROM book WHERE book_type = 'reference' ORDER BY date_added DESC");
    }
    $stmt_reference->execute();
    $reference_books = $stmt_reference->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Database error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" href="favicon.ico">
    <link rel="stylesheet" href="manage-books-admin-style.css">
</head>

<body>
    <div class="header">
        <ion-icon name="person-circle-outline"></ion-icon>
        <div class="header-staff"><span>
                <h3>Admin</h3>
            </span>
            <div class="logo">
                <h3>TL<span>ibrary</span></h3>
            </div>
        </div>
    </div>

    <div class="sidebar">
        <div class="sidebar-setting">
            <div class="dashboard">
                <a href="dashboard-admin.php">
                    <i class='bx bx-home-alt'></i>
                    <span>Home</span>
                </a>
            </div>
            <div class="manage-books">
                <a href="manage-books-admin.php">
                    <i class='bx bx-book'></i>
                    <span>Books</span>
                </a>
            </div>
            <div class="transactions">
                <a href="transaction-admin.php">
                    <i class='bx bx-chart-bar-rows'></i>
                    <span>Transactions</span>
                </a>
            </div>
            <div class="settings">
                <a href="records-admin.php">
                    <i class='bx bx-receipt'></i>
                    <span>Records</span>
                </a>
            </div>
            <div class="logout">
                <a href="logout.php" style="text-decoration: none; color: inherit;">
                    <i class='bx bx-arrow-out-right-square-half'></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </div>

    <div class="body">
        <div class="body-header">
            <div class="body-title">
                <span>BOOKS</span>
            </div>
        </div>

        <?php
        // Display success message
        if (isset($_SESSION['success'])) {
            echo '<div class="alert alert-success">
                    <i class="bx bx-check-circle"></i>
                    <span>' . $_SESSION['success'] . '</span>
                  </div>';
            unset($_SESSION['success']);
        }

        // Display error message
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-error">
                    <i class="bx bx-error-circle"></i>
                    <span>' . $_SESSION['error'] . '</span>
                  </div>';
            unset($_SESSION['error']);
        }

        // Display database error if any
        if (isset($error_message)) {
            echo '<div class="alert alert-error">
                    <i class="bx bx-error-circle"></i>
                    <span>' . $error_message . '</span>
                  </div>';
        }
        ?>

        <div class="navigation">
            <!-- PURE PHP SEARCH FORM -->
            <div class="search">
                <form method="GET" action="manage-books-admin.php" class="search-form">
                    <div class="search-bar">
                        <input type="text"
                            name="search"
                            placeholder="Search a book"
                            value="<?php echo htmlspecialchars($search_query); ?>">
                        <button type="submit" class="search-btn">
                            <i class='bx bx-search'></i>
                        </button>
                    </div>
                    <!-- Hidden field to preserve current tab -->
                    <input type="hidden" name="type" value="<?php echo htmlspecialchars($book_type); ?>">
                </form>
            </div>

            <div class="menu">
                <!-- PURE PHP TAB SWITCHING WITH ALL BUTTON -->
                <div style="display: flex; gap: 15px;">
                    <a href="manage-books-admin.php?type=all<?php echo !empty($search_query) ? '&search=' . urlencode($search_query) : ''; ?>"
                        class="menu-item <?php echo $book_type === 'all' ? 'active' : ''; ?>">
                        <span>All</span>
                    </a>
                    <a href="manage-books-admin.php?type=borrowable<?php echo !empty($search_query) ? '&search=' . urlencode($search_query) : ''; ?>"
                        class="menu-item <?php echo $book_type === 'borrowable' ? 'active' : ''; ?>">
                        <span>Borrowable</span>
                    </a>
                    <a href="manage-books-admin.php?type=reference<?php echo !empty($search_query) ? '&search=' . urlencode($search_query) : ''; ?>"
                        class="menu-item <?php echo $book_type === 'reference' ? 'active' : ''; ?>">
                        <span>Reference</span>
                    </a>
                </div>

                <div class="nav">
                    <div class="nav-btn">
                    </div>
                    <div class="nav-btn">
                        <a href="add-item-process.php">
                            <i class='bx bx-book-add'></i>
                            <span>Add Item</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Display search results info -->
            <?php if (!empty($search_query)): ?>
                <div class="search-info">
                    <p>Search results for: <strong>"<?php echo htmlspecialchars($search_query); ?>"</strong></p>
                    <a href="manage-books-admin.php?type=<?php echo $book_type; ?>" class="clear-search">Clear Search</a>
                </div>
            <?php endif; ?>

            <!-- All Books -->
            <div class="books-grid" style="<?php echo $book_type === 'all' ? 'display: grid;' : 'display: none;'; ?>">
                <?php if (empty($all_books)): ?>
                    <div class="no-books">
                        <i class='bx bx-book'></i>
                        <?php if (!empty($search_query)): ?>
                            <p>No books found matching "<?php echo htmlspecialchars($search_query); ?>"</p>
                            <a href="manage-books-admin.php?type=all" class="add-book-link">
                                <i class='bx bx-x-circle'></i>
                                <span>Clear Search</span>
                            </a>
                        <?php else: ?>
                            <p>No books found</p>
                            <a href="add-item-process.php" class="add-book-link">
                                <i class='bx bx-plus-circle'></i>
                                <span>Add Your First Book</span>
                            </a>
                        <?php endif; ?>
                    </div>

                <?php else: ?>
                    <?php foreach ($all_books as $book): ?>
                        <div class="book-card">
                            <div class="book-image">
                                <?php if ($book['book_image']): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($book['book_image']); ?>" alt="<?php echo htmlspecialchars($book['book_title']); ?>">
                                <?php else: ?>
                                    <img src="default-book.jpg" alt="<?php echo htmlspecialchars($book['book_title']); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="book-info">
                                <h3 class="book-title"><?php echo htmlspecialchars($book['book_title']); ?></h3>
                                <p class="book-author">Author: <?php echo htmlspecialchars($book['author']); ?></p>
                            </div>
                            <div class="book-actions">
                                <p class="book-copies"><?php echo $book['quantity']; ?> Copies</p>
                                <div class="action-buttons">
                                    <a href="edit-book.php?id=<?php echo $book['book_id']; ?>" class="btn-edit">
                                        <i class='bx bx-edit'></i>
                                    </a>
                                    <a href="delete-book.php?id=<?php echo $book['book_id']; ?>"
                                        class="btn-delete"
                                        onclick="return confirm('Are you sure you want to delete \'<?php echo htmlspecialchars($book['book_title']); ?>\'?');">
                                        <i class='bx bx-trash'></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Borrowable Books -->
            <div class="books-grid" style="<?php echo $book_type === 'borrowable' ? 'display: grid;' : 'display: none;'; ?>">
                <?php if (empty($borrowable_books)): ?>
                    <div class="no-books">
                        <i class='bx bx-book'></i>
                        <?php if (!empty($search_query)): ?>
                            <p>No borrowable books found matching "<?php echo htmlspecialchars($search_query); ?>"</p>
                            <a href="manage-books-admin.php?type=borrowable" class="add-book-link">
                                <i class='bx bx-x-circle'></i>
                                <span>Clear Search</span>
                            </a>
                        <?php else: ?>
                            <p>No borrowable books found</p>
                            <a href="add-item-process.php" class="add-book-link">
                                <i class='bx bx-plus-circle'></i>
                                <span>Add Your First Book</span>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <?php foreach ($borrowable_books as $book): ?>
                        <div class="book-card">
                            <div class="book-image">
                                <?php if ($book['book_image']): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($book['book_image']); ?>" alt="<?php echo htmlspecialchars($book['book_title']); ?>">
                                <?php else: ?>
                                    <img src="default-book.jpg" alt="<?php echo htmlspecialchars($book['book_title']); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="book-info">
                                <h3 class="book-title"><?php echo htmlspecialchars($book['book_title']); ?></h3>
                                <p class="book-author">Author: <?php echo htmlspecialchars($book['author']); ?></p>
                            </div>
                            <div class="book-actions">
                                <p class="book-copies"><?php echo $book['quantity']; ?> Copies</p>
                                <div class="action-buttons">
                                    <a href="edit-book.php?id=<?php echo $book['book_id']; ?>" class="btn-edit">
                                        <i class='bx bx-edit'></i>
                                    </a>
                                    <a href="delete-book.php?id=<?php echo $book['book_id']; ?>"
                                        class="btn-delete"
                                        onclick="return confirm('Are you sure you want to delete \'<?php echo htmlspecialchars($book['book_title']); ?>\'?');">
                                        <i class='bx bx-trash'></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Reference Books -->
            <div class="books-grid" style="<?php echo $book_type === 'reference' ? 'display: grid;' : 'display: none;'; ?>">
                <?php if (empty($reference_books)): ?>
                    <div class="no-books">
                        <i class='bx bx-book'></i>
                        <?php if (!empty($search_query)): ?>
                            <p>No reference books found matching "<?php echo htmlspecialchars($search_query); ?>"</p>
                            <a href="manage-books-admin.php?type=reference" class="add-book-link">
                                <i class='bx bx-x-circle'></i>
                                <span>Clear Search</span>
                            </a>
                        <?php else: ?>
                            <p>No reference books found</p>
                            <a href="add-item-process.php" class="add-book-link">
                                <i class='bx bx-plus-circle'></i>
                                <span>Add Your First Book</span>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <?php foreach ($reference_books as $book): ?>
                        <div class="book-card">
                            <div class="book-image">
                                <?php if ($book['book_image']): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($book['book_image']); ?>" alt="<?php echo htmlspecialchars($book['book_title']); ?>">
                                <?php else: ?>
                                    <img src="default-book.jpg" alt="<?php echo htmlspecialchars($book['book_title']); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="book-info">
                                <h3 class="book-title"><?php echo htmlspecialchars($book['book_title']); ?></h3>
                                <p class="book-author">Author: <?php echo htmlspecialchars($book['author']); ?></p>
                            </div>
                            <div class="book-actions">
                                <p class="book-copies"><?php echo $book['quantity']; ?> Copies</p>
                                <div class="action-buttons">
                                    <a href="edit-book.php?id=<?php echo $book['book_id']; ?>" class="btn-edit">
                                        <i class='bx bx-edit'></i>
                                    </a>
                                    <a href="delete-book.php?id=<?php echo $book['book_id']; ?>"
                                        class="btn-delete"
                                        onclick="return confirm('Are you sure you want to delete \'<?php echo htmlspecialchars($book['book_title']); ?>\'?');">
                                        <i class='bx bx-trash'></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>