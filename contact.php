<?php
session_start();
include 'navbar.php';
require_once 'db.php';

$message_sent = false;
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? 'General Inquiry');
    $msg = trim($_POST['message'] ?? '');
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    
    if(empty($name) || empty($email) || empty($msg)) {
        $error = "Please fill all required fields!";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email!";
    } else {
        if(saveContactMessage($name, $email, $subject, $msg, $ip)) {
            $message_sent = true;
        } else {
            $error = "Failed to send message. Please try again.";
        }
    }
}
?>

<!-- Rest of contact.php remains the same as before -->
<div class="container">
    <div class="card" style="max-width: 700px; margin: 0 auto;">
        <h1>📞 Contact Us</h1>
        <p>Have questions about electronic water recycling systems? Reach out!</p>
        
        <?php if($message_sent): ?>
            <div class="alert alert-success">
                ✅ Message saved! Our team will respond within 48 hours.
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <!-- Rest of form same as original contact.php -->
        <form method="POST" action="">
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="name" required value="<?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Subject</label>
                <select name="subject">
                    <option>General Inquiry</option>
                    <option>Technology Partnership</option>
                    <option>Volunteer</option>
                    <option>Report Underdeveloped Region</option>
                </select>
            </div>
            <div class="form-group">
                <label>Message * (max 500 chars)</label>
                <textarea name="message" rows="5" maxlength="500" required></textarea>
            </div>
            <button type="submit">Send Message</button>
        </form>
    </div>
</div>

<footer><p>&copy; 2025 AquaRecycle</p></footer>
</body>
</html>