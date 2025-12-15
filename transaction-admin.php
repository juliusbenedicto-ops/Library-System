<?php
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'library_system_db');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build SQL query - exclude deleted transactions
$sql = "SELECT * FROM transactions WHERE (is_deleted = 0 OR is_deleted IS NULL)";
if (!empty($search)) {
    $sql .= " AND (borrower_name LIKE ? OR book_title LIKE ? OR status LIKE ?)";
}
$sql .= " ORDER BY transaction_id DESC";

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
    <title>Transaction Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" href="favicon.ico">
    <link rel="stylesheet" href="transaction-admin-style.css">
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
                    <i class='bxr  bx-home-alt'></i>
                    <span>Home</span>
                </a>
            </div>
            <div class="manage-books">
                <a href="manage-books-admin.php">
                    <i class='bxr  bx-book'></i>
                    <span>Books</span>
                </a>
            </div>
            <div class="transactions">
                <a href="transaction-admin.php">
                    <i class='bxr  bx-chart-bar-rows'></i>
                    <span>Transactions</span>
                </a>
            </div>
            <div class="settings">
                <a href="records-admin.php">
                    <i class='bxr  bx-receipt'></i>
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
            <div class="body-head">
                <div class="body-title">
                    <span>TRANSACTIONS</span>
                </div>
            </div>
        </div>
        <div class="navigation">
            <div class="search">
                <form method="GET" action="transaction-admin.php" style="flex: 1;">
                    <div class="search-bar">
                        <input type="text" name="search" placeholder="Search a transaction" value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" style="background: none; border: none; position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                            <i class='bx bx-search' style="font-size: 20px; color: #422100;"></i>
                        </button>
                    </div>
                </form>
                <div class="nav-btn">
                    <div class="new">
                        <a href="new-process-admin.php">
                            <span>New</span>
                            <i class='bxr bx-plus-circle'></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="table">
            <table>
                <thead>
                    <tr>
                        <th>Borrower Name</th>
                        <th>Book Title</th>
                        <th>Checkout date</th>
                        <th>Due Date</th>
                        <th>Check In Date</th>
                        <th>Overdue Days</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['borrower_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['book_title']); ?></td>
                                <td><?php echo date('M. d, Y', strtotime($row['checkout_date'])); ?></td>
                                <td><?php echo date('M. d, Y', strtotime($row['due_date'])); ?></td>
                                <td><?php echo $row['checkin_date'] ? date('M. d, Y', strtotime($row['checkin_date'])) : '-'; ?></td>
                                <td><?php echo $row['overdue_days'] > 0 ? $row['overdue_days'] : '-'; ?></td>
                                <td style="color: <?php
                                                    echo $row['status'] == 'Pending' ? '#FF8C00' : ($row['status'] == 'Overdue' ? '#DC143C' : '#32CD32');
                                                    ?>; font-weight: 600;">
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="action-admin.php?id=<?php echo $row['transaction_id']; ?>">
                                            <button class="btn-edit" title="Edit">
                                                <i class='bx bx-pencil'></i>
                                            </button>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 40px;">
                                <?php if (!empty($search)): ?>
                                    No transactions found for "<?php echo htmlspecialchars($search); ?>"
                                <?php else: ?>
                                    No transactions yet. Click "New" to add one!
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>
<?php $conn->close(); ?>