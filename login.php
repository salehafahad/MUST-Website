<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - MUST Web Designs</title>
    <link href="Style/style.css" rel="stylesheet">
</head>
<body class="login-page">

<div class="login-wrapper">
    <h1><span class="highlight">MUST</span> Web Designs</h1>
    <div class="login-box">
        <h2>Welcome Back 👋</h2>
        <?php if(isset($_GET['error'])): ?>
        <div class="error-msg">❌ Invalid email or password!</div>
        <?php endif; ?>
        <?php if(isset($_GET['success'])): ?>
        <div class="success-msg">✅ Account created! Please login.</div>
        <?php endif; ?>
        <form method="post" action="loginprocess.php">
            <label>Email Address</label>
            <input type="email" placeholder="Enter your email" name="email" required>
            <label>Password</label>
            <input type="password" placeholder="Enter your password" name="pass" required>
            <button type="submit">Login →</button>
        </form>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</div>

</body>
</html>