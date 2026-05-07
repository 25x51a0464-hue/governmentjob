<?php
session_start();
include 'navbar.php';
require_once 'db.php';

// Ensure database is set up (first-time only)
// ensureDatabase(); // Uncomment once

$error = '';
$success = '';

if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header('Location: index.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');
    $country = trim($_POST['country'] ?? '');
    
    if(empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required!";
    } elseif(strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    } elseif($password !== $confirm) {
        $error = "Passwords do not match!";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else {
        if(registerUser($username, $email, $password, $full_name, $country)) {
            $success = "Registration successful! <a href='logout.php?demo_login=1&user=" . urlencode($username) . "'>Click here to login</a>";
        } else {
            $error = "Username or email already exists!";
        }
    }
}
?>

<div class="container">
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h1>📝 Register</h1>
        <p>Join the movement to advance electronic water recycling systems.</p>
        
        <?php if($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Username *</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name">
            </div>
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Country</label>
                <input type="text" name="country" placeholder="Your country">
            </div>
            <div class="form-group">
                <label>Password * (min 6 chars)</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Confirm Password *</label>
                <input type="password" name="confirm_password" required>
            </div>
            <button type="submit">Register Now</button>
        </form>
    </div>
</div>

<footer><p>&copy; 2025 AquaRecycle</p></footer>
</body>
</html>