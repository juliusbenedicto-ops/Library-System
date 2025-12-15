<?php
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'Admin') {
        header("Location: dashboard-admin.php");
    } else {
        header("Location: dashboard-staff.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TLibrary - Create Account</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style-index.css">
    <link rel="icon" href="favicon.ico">
</head>

<body>
    <div class="container">
        <!-- Left side - Logo -->
        <div class="left-panel">
            <div class="logo">
                <h1>TL<span>ibrary</span></h1>
            </div>
        </div>

        <!-- Right side - Registration Form -->
        <div class="right-panel">
            <div class="login-box">
                <div class="logo-small">
                    <h2>TL<span>ibrary</span></h2>
                </div>

                <div class="login-header">
                    <h3>Create Account</h3>
                    <p>Register your new account</p>
                </div>

                <!-- Display errors if any -->
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="error-message">
                        <?php 
                        echo $_SESSION['error']; 
                        unset($_SESSION['error']);
                        ?>
                    </div>
                <?php endif; ?>

                <form action="process-auth.php" method="POST">
                    <input type="hidden" name="action" value="register">
                    
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password (min 6 characters)" required>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                    </div>

                    <button type="submit" class="btn-login">Create Account</button>
                </form>

                <div class="create-account">
                    <a href="index.php">Already have an account? Login</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>