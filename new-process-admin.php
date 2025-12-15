<?php
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'library_system_db');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $borrower_name = trim($_POST['borrowerName']);
    $book_title = trim($_POST['bookTitle']);
    $checkout_date = $_POST['checkoutDate'];
    $due_date = $_POST['dueDate'];
    
    // Validation
    if (empty($borrower_name) || empty($book_title) || empty($checkout_date) || empty($due_date)) {
        $error_message = "All fields are required!";
    } elseif (strtotime($due_date) <= strtotime($checkout_date)) {
        $error_message = "Due date must be after checkout date!";
    } else {
        // Check if book exists in book table and get book_id
        $book_check_sql = "SELECT book_id FROM book WHERE book_title = ?";
        $book_stmt = $conn->prepare($book_check_sql);
        $book_stmt->bind_param("s", $book_title);
        $book_stmt->execute();
        $book_result = $book_stmt->get_result();
        
        $book_id = null;
        if ($book_result->num_rows > 0) {
            $book_row = $book_result->fetch_assoc();
            $book_id = $book_row['book_id'];
        }
        
        // Insert transaction
        $sql = "INSERT INTO transactions (borrower_name, book_id, book_title, checkout_date, due_date, status, overdue_days) 
                VALUES (?, ?, ?, ?, ?, 'Pending', 0)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sisss", $borrower_name, $book_id, $book_title, $checkout_date, $due_date);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Transaction created successfully!";
            header("Location: transaction-admin.php");
            exit();
        } else {
            $error_message = "Error creating transaction: " . $conn->error;
        }
        
        $stmt->close();
    }
}

// Fetch books for autocomplete
$books_sql = "SELECT book_title FROM book ORDER BY book_title";
$books_result = $conn->query($books_sql);
$books_list = [];
while ($book = $books_result->fetch_assoc()) {
    $books_list[] = $book['book_title'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Transaction - TLibrary</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" href="favicon.ico">
    <link rel="stylesheet" href="new-process-admin-style.css">
    <style>
        .message {
            padding: 15px;
            margin: 20px auto;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
            max-width: 600px;
            font-size: 15px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }
        .autocomplete {
            position: relative;
        }
        .autocomplete-items {
            position: absolute;
            border: 2px solid #E2B977;
            border-top: none;
            z-index: 99;
            top: 100%;
            left: 0;
            right: 0;
            max-height: 200px;
            overflow-y: auto;
            background-color: white;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .autocomplete-items div {
            padding: 12px 15px;
            cursor: pointer;
            background-color: #fff;
            border-bottom: 1px solid #E2B977;
            color: #422100;
            font-size: 14px;
            transition: background-color 0.2s ease;
        }
        .autocomplete-items div:last-child {
            border-bottom: none;
        }
        .autocomplete-items div:hover {
            background-color: #FFF8E7;
        }
    </style>
</head>

<body>
    <!-- Header -->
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

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-setting">
            <div class="dashboard">
                <a href="dashboard-admin.php">
                    <i class='bxr bx-home-alt'></i>
                    <span>Home</span>
                </a>
            </div>
            <div class="manage-books">
                <a href="manage-books-admin.php">
                    <i class='bxr bx-book'></i>
                    <span>Books</span>
                </a>
            </div>
            <div class="transactions">
                <a href="transaction-admin.php">
                    <i class='bxr bx-chart-bar-rows'></i>
                    <span>Transactions</span>
                </a>
            </div>
            <div class="settings">
                <a href="records-admin.php">
                    <i class='bxr bx-receipt'></i>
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

    <!-- Main Content -->
    <div class="body">
        <!-- Page Header with Back Button -->
        <div class="page-header">
            <button class="back-btn" onclick="window.location.href='transaction-admin.php'">
                <i class="fa fa-arrow-left"></i>
                <span>NEW TRANSACTION</span>
            </button>
        </div>

        <!-- Messages -->
        <?php if (!empty($success_message)): ?>
            <div class="message success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
            <div class="message error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Form Container -->
        <div class="form-container">
            <div class="form-title">CREATE NEW TRANSACTION</div>

            <form id="newTransactionForm" method="POST" action="">
                <div class="form-group">
                    <label for="borrowerName">Borrower Name</label>
                    <input type="text" id="borrowerName" name="borrowerName" required>
                </div>

                <div class="form-group autocomplete">
                    <label for="bookTitle">Book Title</label>
                    <input type="text" id="bookTitle" name="bookTitle" required autocomplete="off">
                    <div id="autocomplete-list" class="autocomplete-items"></div>
                </div>

                <div class="form-group">
                    <label for="checkoutDate">Check out Date</label>
                    <input type="date" id="checkoutDate" name="checkoutDate" required>
                </div>

                <div class="form-group">
                    <label for="dueDate">Due Date</label>
                    <input type="date" id="dueDate" name="dueDate" required>
                </div>

                <div class="button-container">
                    <button type="button" class="btn btn-cancel" onclick="window.location.href='transaction-admin.php'">Cancel</button>
                    <button type="submit" class="btn btn-save">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>

    <script>
        // Set today's date as default for checkout date
        document.getElementById('checkoutDate').valueAsDate = new Date();

        // Book autocomplete
        const booksList = <?php echo json_encode($books_list); ?>;
        const bookInput = document.getElementById('bookTitle');
        const autocompleteList = document.getElementById('autocomplete-list');

        bookInput.addEventListener('input', function() {
            const val = this.value;
            autocompleteList.innerHTML = '';
            
            if (!val) return;
            
            const matches = booksList.filter(book => 
                book.toLowerCase().includes(val.toLowerCase())
            );
            
            matches.forEach(book => {
                const div = document.createElement('div');
                div.textContent = book;
                div.addEventListener('click', function() {
                    bookInput.value = book;
                    autocompleteList.innerHTML = '';
                });
                autocompleteList.appendChild(div);
            });
        });

        // Close autocomplete when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target !== bookInput) {
                autocompleteList.innerHTML = '';
            }
        });

        // Validate due date is after checkout date
        document.getElementById('dueDate').addEventListener('change', function() {
            const checkoutDate = new Date(document.getElementById('checkoutDate').value);
            const dueDate = new Date(this.value);
            
            if (dueDate <= checkoutDate) {
                alert('Due date must be after checkout date!');
                this.value = '';
            }
        });
    </script>
</body>

</html>
<?php $conn->close(); ?>