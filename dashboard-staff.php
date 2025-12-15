<?php
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'library_system_db');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Check if user is logged in and is Staff
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Staff') {
    header("Location: index.php");
    exit();
}

// Fetch Dashboard Statistics
$stats = [];

// 1. Total Books Count
$result = $conn->query("SELECT COUNT(*) as total FROM book");
$stats['total_books'] = $result->fetch_assoc()['total'];

// 2. Total Transactions (UPDATED - exclude deleted)
$result = $conn->query("SELECT COUNT(*) as total FROM transactions WHERE (is_deleted = 0 OR is_deleted IS NULL)");
$stats['total_transactions'] = $result->fetch_assoc()['total'];

// 3. Currently Borrowed (Pending Status) (UPDATED - exclude deleted)
$result = $conn->query("SELECT COUNT(*) as total FROM transactions WHERE status = 'Pending' AND (is_deleted = 0 OR is_deleted IS NULL)");
$stats['currently_borrowed'] = $result->fetch_assoc()['total'];

// 4. Overdue Books (UPDATED - exclude deleted)
$result = $conn->query("SELECT COUNT(*) as total FROM transactions WHERE status = 'Overdue' AND (is_deleted = 0 OR is_deleted IS NULL)");
$stats['overdue_books'] = $result->fetch_assoc()['total'];

// 5. Recently Borrowed Books (Last 4)
$recently_borrowed = [];
$sql = "SELECT t.transaction_id, b.book_title, b.book_image, b.author, b.quantity, 
               t.checkout_date, t.due_date 
        FROM transactions t 
        LEFT JOIN book b ON t.book_id = b.book_id 
        WHERE t.status IN ('Pending', 'Overdue') AND (t.is_deleted = 0 OR t.is_deleted IS NULL)
        ORDER BY t.checkout_date DESC 
        LIMIT 4";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $recently_borrowed[] = $row;
}

// 6. Most Popular Books (Most Borrowed)
$popular_books = [];
$sql = "SELECT b.book_id, b.book_title, b.book_image, b.author, b.quantity,
               COUNT(t.transaction_id) as borrow_count
        FROM book b
        LEFT JOIN transactions t ON b.book_id = t.book_id AND (t.is_deleted = 0 OR t.is_deleted IS NULL)
        GROUP BY b.book_id, b.book_title, b.book_image, b.author, b.quantity
        ORDER BY borrow_count DESC
        LIMIT 4";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $popular_books[] = $row;
}

// 7. Currently Borrowed Transactions (ONLY PENDING STATUS)
$currently_on_loan = [];
$sql = "SELECT t.transaction_id, t.borrower_name, t.book_title, 
               t.checkout_date, t.due_date, t.checkin_date, 
               t.overdue_days, t.status
        FROM transactions t
        WHERE t.status = 'Pending' AND (t.is_deleted = 0 OR t.is_deleted IS NULL)
        ORDER BY t.checkout_date DESC
        LIMIT 5";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $currently_on_loan[] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Staff</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" href="favicon.ico">
    <link rel="stylesheet" href="dashboard-admin-style.css">
</head>

<body>
    <div class="header">
        <ion-icon name="people-circle-outline"></ion-icon>
        <div class="header-staff"><span>
                <h3>Staff</h3>
            </span>
            <div class="logo">
                <h3>TL<span>ibrary</span></h3>
            </div>
        </div>
    </div>
    <div class="sidebar">
        <div class="sidebar-setting">
            <div class="dashboard">
                <a href="dashboard-staff.php">
                    <i class='bx bx-home-alt'></i>
                    <span>Home</span>
                </a>
            </div>
            <div class="manage-books">
                <a href="manage-books-staff.php">
                    <i class='bx bx-book'></i>
                    <span>Books</span>
                </a>
            </div>
            <div class="transactions">
                <a href="transaction-staff.php">
                    <i class='bx bx-chart-bar-rows'></i>
                    <span>Transactions</span>
                </a>
            </div>
            <div class="settings">
                <a href="records-staff.php">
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
        <div class="body-top">
            <div class="greetings">
                <span>Hi, Staff</span>
                <p>Welcome to the TLibrary</p>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="stats-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div class="stat-card" style="background: linear-gradient(135deg, #E2B977 0%, #D4A564 100%); padding: 20px; border-radius: 12px; color: #422100; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <div style="font-size: 14px; font-weight: 600; margin-bottom: 10px;">Total Books</div>
                <div style="font-size: 32px; font-weight: 700;"><?php echo $stats['total_books']; ?></div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #FFD89A 0%, #F5C975 100%); padding: 20px; border-radius: 12px; color: #422100; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <div style="font-size: 14px; font-weight: 600; margin-bottom: 10px;">Total Transactions</div>
                <div style="font-size: 32px; font-weight: 700;"><?php echo $stats['total_transactions']; ?></div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #FFF3E0 0%, #FFE8CC 100%); padding: 20px; border-radius: 12px; color: #F57C00; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <div style="font-size: 14px; font-weight: 600; margin-bottom: 10px;">Currently Borrowed</div>
                <div style="font-size: 32px; font-weight: 700;"><?php echo $stats['currently_borrowed']; ?></div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #FFE8E8 0%, #FFD4D4 100%); padding: 20px; border-radius: 12px; color: #D32F2F; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <div style="font-size: 14px; font-weight: 600; margin-bottom: 10px;">Overdue Books</div>
                <div style="font-size: 32px; font-weight: 700;"><?php echo $stats['overdue_books']; ?></div>
            </div>
        </div>

        <div class="body-stats">
            <!-- Recently Borrowed Carousel -->
            <div class="carousel-container">
                <div class="carousel-header">
                    <span>Recently Borrowed</span>
                </div>
                <div class="carousel-wrapper">
                    <div class="book-carousel" id="recently-carousel">
                        <?php if (empty($recently_borrowed)): ?>
                            <div style="text-align: center; padding: 40px; color: #999;">
                                <p>No recent borrowings</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($recently_borrowed as $book): ?>
                                <div class="book-card">
                                    <div class="book-image">
                                        <?php if ($book['book_image']): ?>
                                            <img src="uploads/<?php echo htmlspecialchars($book['book_image']); ?>" alt="<?php echo htmlspecialchars($book['book_title']); ?>">
                                        <?php else: ?>
                                            <img src="uploads/default-book.jpg" alt="<?php echo htmlspecialchars($book['book_title']); ?>">
                                        <?php endif; ?>
                                    </div>
                                    <div class="book-info">
                                        <h3 class="book-title"><?php echo htmlspecialchars(substr($book['book_title'], 0, 30)); ?></h3>
                                        <p class="book-author">Author: <?php echo htmlspecialchars(substr($book['author'], 0, 20)); ?></p>
                                    </div>
                                    <div class="book-actions">
                                        <p class="book-copies"><?php echo $book['quantity']; ?> Copies</p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Most Popular Carousel -->
            <div class="carousel-container">
                <div class="carousel-header">
                    <span>Most Popular</span>
                </div>
                <div class="carousel-wrapper">
                    <div class="book-carousel" id="popular-carousel">
                        <?php if (empty($popular_books)): ?>
                            <div style="text-align: center; padding: 40px; color: #999;">
                                <p>No books yet</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($popular_books as $book): ?>
                                <div class="book-card">
                                    <div class="book-image">
                                        <?php if ($book['book_image']): ?>
                                            <img src="uploads/<?php echo htmlspecialchars($book['book_image']); ?>" alt="<?php echo htmlspecialchars($book['book_title']); ?>">
                                        <?php else: ?>
                                            <img src="uploads/default-book.jpg" alt="<?php echo htmlspecialchars($book['book_title']); ?>">
                                        <?php endif; ?>
                                    </div>
                                    <div class="book-info">
                                        <h3 class="book-title"><?php echo htmlspecialchars(substr($book['book_title'], 0, 30)); ?></h3>
                                        <p class="book-author">Author: <?php echo htmlspecialchars(substr($book['author'], 0, 20)); ?></p>
                                    </div>
                                    <div class="book-actions">
                                        <p class="book-copies"><?php echo $book['quantity']; ?> Copies</p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Currently Borrowed Table (ONLY PENDING STATUS) -->
        <div class="body-table">
            <div class="on-loan">
                <span>Currently Borrowed</span>
                <div class="table">
                    <table>
                        <thead>
                            <tr>
                                <th>Borrower Name</th>
                                <th>Book Title</th>
                                <th>Checkout Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($currently_on_loan)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 40px;">
                                        No pending transactions
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($currently_on_loan as $transaction): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($transaction['borrower_name']); ?></td>
                                        <td><?php echo htmlspecialchars($transaction['book_title']); ?></td>
                                        <td><?php echo date('M. d, Y', strtotime($transaction['checkout_date'])); ?></td>
                                        <td><?php echo date('M. d, Y', strtotime($transaction['due_date'])); ?></td>
                                        <td>
                                            <span class="status-active">Pending</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>