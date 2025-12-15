<?php
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'library_system_db');

if ($conn->connect_error) {
  die('Connection failed: ' . $conn->connect_error);
}

$success_message = '';
$error_message = '';
$transaction_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch transaction data
if ($transaction_id > 0) {
  $sql = "SELECT t.*, b.book_image, b.author FROM transactions t 
            LEFT JOIN book b ON t.book_id = b.book_id 
            WHERE t.transaction_id = ? AND (t.is_deleted = 0 OR t.is_deleted IS NULL)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $transaction_id);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows == 0) {
    $_SESSION['error'] = "Transaction not found!";
    header("Location: transaction-admin.php");
    exit();
  }

  $transaction = $result->fetch_assoc();
} else {
  $_SESSION['error'] = "Invalid transaction ID!";
  header("Location: transaction-admin.php");
  exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  if (isset($_POST['action'])) {
    $action = $_POST['action'];

    // Soft delete transaction (mark as deleted, don't actually delete)
    if ($action == 'delete') {
      $delete_sql = "UPDATE transactions SET is_deleted = 1 WHERE transaction_id = ?";
      $delete_stmt = $conn->prepare($delete_sql);
      $delete_stmt->bind_param("i", $transaction_id);

      if ($delete_stmt->execute()) {
        $_SESSION['success'] = "Transaction deleted successfully!";
        header("Location: transaction-admin.php");
        exit();
      } else {
        $error_message = "Error deleting transaction: " . $conn->error;
      }
    }

    // Update transaction
    elseif ($action == 'update') {
      $checkin_date = !empty($_POST['checkin_date']) ? $_POST['checkin_date'] : null;
      $overdue_days = intval($_POST['overdue_days']);
      $status = $_POST['status'];

      // Calculate overdue days automatically if checkin date is set
      if ($checkin_date) {
        $due = new DateTime($transaction['due_date']);
        $checkin = new DateTime($checkin_date);
        if ($checkin > $due) {
          $interval = $due->diff($checkin);
          $overdue_days = $interval->days;
        } else {
          $overdue_days = 0;
        }
      }

      // Update transaction
      $update_sql = "UPDATE transactions SET 
                           checkin_date = ?, 
                           overdue_days = ?,
                           status = ?
                           WHERE transaction_id = ?";

      $update_stmt = $conn->prepare($update_sql);
      $update_stmt->bind_param("sisi", $checkin_date, $overdue_days, $status, $transaction_id);

      if ($update_stmt->execute()) {
        $success_message = "Transaction updated successfully!";
        // Refresh transaction data
        $transaction['checkin_date'] = $checkin_date;
        $transaction['overdue_days'] = $overdue_days;
        $transaction['status'] = $status;
      } else {
        $error_message = "Error updating transaction: " . $conn->error;
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Action</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="icon" href="favicon.ico">
  <link rel="stylesheet" href="action-admin-style.css">
</head>

<body>
  <div class="header">
    <ion-icon name="person-circle-outline"></ion-icon>
    <div class="header-staff">
      <span>
        <h3>Admin</h3>
      </span>
      <div class="logo">
        <h3>TL<span>ibrary</span></h3>
      </div>
    </div>
  </div>
  
  <div class="body">
    <div class="body-header">
      <div class="body-title">
        <button class="back-btn" onclick="window.location.href='transaction-admin.php'">
          <i class="fa fa-arrow-left"></i>
        </button>
        <span>ACTION - TRANSACTION #<?php echo $transaction_id; ?></span>
      </div>
    </div>

    <!-- Messages -->
    <?php if (!empty($success_message)): ?>
      <div class="message success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if (!empty($error_message)): ?>
      <div class="message error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <div class="action-container">
      <div class="book-card">
        <?php if (isset($transaction['book_image']) && !empty($transaction['book_image'])): ?>
          <img src="uploads/<?php echo htmlspecialchars($transaction['book_image']); ?>" alt="Book Cover">
        <?php else: ?>
          <img src="uploads/algo.jpg" alt="Book Cover">
        <?php endif; ?>
        <p class="book-title"><?php echo htmlspecialchars($transaction['book_title']); ?></p>
        <p class="book-info">Borrower: <?php echo htmlspecialchars($transaction['borrower_name']); ?></p>
        <?php if (isset($transaction['author']) && !empty($transaction['author'])): ?>
          <p class="book-info">Author: <?php echo htmlspecialchars($transaction['author']); ?></p>
        <?php endif; ?>
        <div class="book-dates">
          <p><strong>Checkout:</strong> <?php echo date('M d, Y', strtotime($transaction['checkout_date'])); ?></p>
          <p><strong>Due Date:</strong> <?php echo date('M d, Y', strtotime($transaction['due_date'])); ?></p>
        </div>
      </div>

      <div class="form-section">
        <form class="action-form" method="POST" action="">
          <input type="hidden" name="action" value="update">

          <div class="form-group">
            <label>Check In Date</label>
            <input type="date" name="checkin_date" id="checkin_date" value="<?php echo $transaction['checkin_date'] ?? ''; ?>">
          </div>

          <div class="form-group">
            <label>Overdue Days</label>
            <input type="number" name="overdue_days" id="overdue_days" value="<?php echo $transaction['overdue_days']; ?>" readonly>
          </div>

          <div class="form-group">
            <label>Status</label>
            <select name="status" required>
              <option value="Pending" <?php echo ($transaction['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
              <option value="Overdue" <?php echo ($transaction['status'] == 'Overdue') ? 'selected' : ''; ?>>Overdue</option>
              <option value="Returned" <?php echo ($transaction['status'] == 'Returned') ? 'selected' : ''; ?>>Returned</option>
            </select>
          </div>

          <div class="form-buttons">
            <button type="button" class="cancel-btn" onclick="window.location.href='transaction-admin.php'">Cancel</button>
            <button type="submit" class="save-btn">Save</button>
            <button type="button" class="btn-delete" onclick="confirmDelete()">Delete</button>
          </div>
        </form>

        <!-- Hidden delete form -->
        <form id="deleteForm" method="POST" action="" style="display: none;">
          <input type="hidden" name="action" value="delete">
        </form>
      </div>
    </div>
  </div>

  <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
  <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

  <script>
    function confirmDelete() {
      if (confirm('Are you sure you want to delete this transaction? This action cannot be undone.')) {
        document.getElementById('deleteForm').submit();
      }
    }

    // Auto-calculate overdue days when check-in date changes
    document.getElementById('checkin_date').addEventListener('change', function() {
      const dueDate = new Date('<?php echo $transaction['due_date']; ?>');
      const checkinDate = new Date(this.value);

      if (checkinDate > dueDate) {
        const diffTime = Math.abs(checkinDate - dueDate);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        document.getElementById('overdue_days').value = diffDays;
      } else {
        document.getElementById('overdue_days').value = 0;
      }
    });
  </script>
</body>

</html>
<?php $conn->close(); ?>