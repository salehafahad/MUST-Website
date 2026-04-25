<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - MUST Web Designs</title>
    <link href="Style/style.css" rel="stylesheet">
</head>
<body class="login-page">

<div class="login-wrapper">
    <h1><span class="highlight">MUST</span> Web Designs</h1>
    <div class="login-box">
        <h2>Create Account 🚀</h2>

        <?php if(isset($_GET['error'])): ?>
            <?php if($_GET['error'] == 'exists'): ?>
                <div class="error-msg">❌ This email is already registered!</div>
            <?php elseif($_GET['error'] == 'password'): ?>
                <div class="error-msg">❌ Passwords do not match!</div>
            <?php elseif($_GET['error'] == 'empty'): ?>
                <div class="error-msg">❌ All fields are required!</div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if(isset($_GET['success'])): ?>
            <div class="success-msg">✅ Account created! Please login.</div>
        <?php endif; ?>

        <form method="post" action="registerprocess.php">
            <label>Full Name</label>
            <input type="text" placeholder="Enter your full name" name="name" required>

            <label>Email Address</label>
            <input type="email" placeholder="Enter your email" name="email" required>

            <label>Password</label>
            <input type="password" placeholder="Create a password" name="pass" required>

            <label>Confirm Password</label>
            <input type="password" placeholder="Re-enter your password" name="confirm_pass" required>

            <button type="submit">Create Account →</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</div>

</body>
</html>