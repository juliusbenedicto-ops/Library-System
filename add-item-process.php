<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" href="favicon.ico">
    <link rel="stylesheet" href="add-item-admin-process-style.css">
</head>

<body>
    <!-- Header Section -->
    <div class="header">
        <ion-icon name="person-circle-outline"></ion-icon>
        <div class="header-admin">
            <span>
                <h3>Admin</h3>
            </span>
        </div>
        <div class="logo">
            <h3>TL<span>ibrary</span></h3>
        </div>
    </div>

    <!-- Page Content -->
    <div class="whole-page">
        <!-- Page Title -->
        <div class="body-title">
            <div class="total-items">
                <div class="back-btn" onclick="window.location.href='manage-books-admin.php'">
                    <i class="fa-solid fa-arrow-left"></i>
                </div>
                <span>ADD ITEM</span>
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
        ?>

        <!-- Notice Box -->
        <div class="notice">
            <i class='bx bx-info-circle'></i>
            <span>This form registers a new item into the library system.</span>
        </div>

        <!-- Form Container -->
        <div class="body">
            <form class="form" method="POST" action="add_item-process.php" enctype="multipart/form-data">
                <div class="form-layout">
                    <!-- Left Column - Form Fields -->
                    <div class="form-left">
                        <div class="form-group">
                            <label for="book-title">Book Title:</label>
                            <input type="text" id="book-title" name="book_title" required>
                        </div>

                        <div class="form-group">
                            <label for="author">Author:</label>
                            <input type="text" id="author" name="author" required>
                        </div>

                        <div class="form-group">
                            <label for="category">Category:</label>
                            <input type="text" id="category" name="category" required>
                        </div>

                        <div class="form-group">
                            <label for="isbn">ISBN:</label>
                            <input type="text" id="isbn" name="isbn" required>
                        </div>

                        <div class="form-group">
                            <label for="publisher">Publisher:</label>
                            <input type="text" id="publisher" name="publisher" required>
                        </div>

                        <div class="form-group">
                            <label for="year">Year Published:</label>
                            <input type="text" id="year" name="year_published" maxlength="4" pattern="[0-9]{4}" required>
                        </div>

                        <div class="form-group">
                            <label for="quantity">Quantity:</label>
                            <input type="number" id="quantity" name="quantity" min="1" required>
                        </div>

                        <div class="form-group">
                            <label for="book-type">Book Type:</label>
                            <select id="book-type" name="book_type" required>
                                <option value="">Select Type</option>
                                <option value="borrowable">Borrowable</option>
                                <option value="reference">Reference</option>
                            </select>
                        </div>
                    </div>

                    <!-- Right Column - Image Upload -->
                    <div class="form-right">
                        <div class="image-upload-container">
                            <div class="image-preview" id="imagePreview">
                                <span class="placeholder-text">upload photo</span>
                            </div>
                            <label for="book-image" class="upload-btn">
                                Upload
                            </label>
                            <input type="file" id="book-image" name="book_image" accept="image/*" required style="display: none;">
                        </div>
                    </div>
                </div>

                <!-- Button Group -->
                <div class="button-group">
                    <button type="reset" class="clear-form">
                        Clear Form
                    </button>
                    <button type="submit" class="save-item">
                        Save Item
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    
    <script>
        // Image preview functionality
        document.getElementById('book-image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const preview = document.getElementById('imagePreview');
                    preview.innerHTML = '<img src="' + event.target.result + '" alt="Book Cover">';
                }
                reader.readAsDataURL(file);
            }
        });

        // Reset image preview on form reset
        document.querySelector('.clear-form').addEventListener('click', function() {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '<span class="placeholder-text">upload photo</span>';
        });
    </script>
</body>

</html>