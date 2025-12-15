<?php
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'library_system_db');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build SQL query to get all transactions with book details
$sql = "SELECT t.*, b.book_id as actual_book_id 
        FROM transactions t 
        LEFT JOIN book b ON t.book_id = b.book_id";

if (!empty($search)) {
    $sql .= " WHERE t.borrower_name LIKE ? OR t.book_title LIKE ? OR t.status LIKE ?";
}

$sql .= " ORDER BY t.transaction_id DESC";

// Execute query
if (!empty($search)) {
    $stmt = $conn->prepare($sql);
    $search_param = "%$search%";
    $stmt->bind_param("sss", $search_param, $search_param, $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrower Records Staff</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" href="favicon.ico">
    <link rel="stylesheet" href="records-admin-style.css">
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
        <div class="body-title">
            <span>Borrower Records</span>
        </div>

        <div class="search-section">
            <form method="GET" action="records-staff.php" style="flex: 1;">
                <div class="search-bar">
                    <input type="text" name="search" placeholder="Search a borrower" value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" style="background: none; border: none; position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                        <i class='bx bx-search' style="font-size: 20px; color: #422100;"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="history-section">
            <h2 class="section-title">History</h2>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Borrower Name</th>
                            <th>Transact ID</th>
                            <th>Book Title</th>
                            <th>Checkout Date</th>
                            <th>Returned Date</th>
                            <th>Return Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['borrower_name']); ?></td>
                                    <td><?php echo $row['transaction_id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['book_title']); ?></td>
                                    <td><?php echo date('M. d, Y', strtotime($row['checkout_date'])); ?></td>
                                    <td>
                                        <?php
                                        if ($row['checkin_date']) {
                                            echo date('M. d, Y', strtotime($row['checkin_date']));
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        $status = $row['status'];
                                        $status_class = '';
                                        $status_text = '';

                                        if ($status == 'Returned') {
                                            $status_class = 'status-returned';
                                            $status_text = 'All Returned';
                                        } elseif ($status == 'Overdue') {
                                            $status_class = 'status-overdue';
                                            $status_text = 'Overdue';
                                        } else {
                                            $status_class = 'status-active';
                                            $status_text = 'Active';
                                        }
                                        ?>
                                        <span class="<?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px;">
                                    <?php if (!empty($search)): ?>
                                        No records found for "<?php echo htmlspecialchars($search); ?>"
                                    <?php else: ?>
                                        No transaction records yet.
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>
<?php $conn->close(); ?>