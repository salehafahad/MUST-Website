<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MUST Web Design | Home</title>
    <link href="Style/style.css" rel="stylesheet">
</head>
<body>

<header>
    <div class="container">
        <div id="branding">
            <h1><span class="highlight">MUST</span> Web Designs</h1>
        </div>
        <nav>
            <ul>
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="degreeprogram.php">Degree Programs</a></li>
                <?php if(isset($_SESSION['login'])): ?>
                <li><a href="logout.php">Logout</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<section id="showcase">
    <div class="container">
        <h1>Welcome to <span>CSIT</span> Department</h1>
        <p>The Department of Computer Science and Information Technology is dedicated to providing quality education, innovative research, and practical skills in computing.</p>
        <a href="about.php" class="btn-main">Learn More</a>
    </div>
</section>

<section id="newsletter">
    <div class="container">
        <h2>Subscribe to our Newsletter</h2>
        <form>
            <input type="email" placeholder="Enter your email address">
            <button type="button">Subscribe</button>
        </form>
    </div>
</section>

<section id="boxes">
    <div class="container">
        <h2>Our <span>Degree Programs</span></h2>
        <div class="boxes-grid">
            <div class="box">
                <div class="box-icon">💻</div>
                <h3>BSCS</h3>
                <p>A comprehensive program focused on software development, algorithms, and advanced computing technologies.</p>
            </div>
            <div class="box">
                <div class="box-icon">🎓</div>
                <h3>MCS</h3>
                <p>An advanced program designed to enhance expertise in research, development, and specialized computing fields.</p>
            </div>
            <div class="box">
                <div class="box-icon">🌐</div>
                <h3>BSIT</h3>
                <p>A practical program emphasizing IT solutions, networking, and system management for modern organizations.</p>
            </div>
        </div>
    </div>
</section>

<section id="features">
    <div class="container">
        <h2>Our <span>Features</span></h2>
        <div class="features-grid">
            <div class="feature-box">
                <div class="feature-icon">👨‍🏫</div>
                <h3>Experienced Faculty</h3>
                <p>Our department has qualified teachers with strong academic and industry background.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon">🖥️</div>
                <h3>Modern Labs</h3>
                <p>We provide well-equipped labs for practical learning and hands-on experience.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon">🚀</div>
                <h3>Career Opportunities</h3>
                <p>We guide students towards internships, jobs, and future career growth.</p>
            </div>
        </div>
    </div>
</section>

<footer>
    <p>&copy; 2026 <span>MUST</span> Web Designs. All Rights Reserved.</p>
</footer>

</body>
</html>