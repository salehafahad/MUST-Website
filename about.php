<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MUST Web Design | About</title>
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
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php" class="active">About</a></li>
                <li><a href="degreeprogram.php">Degree Programs</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
</header>

<section id="page-hero">
    <div class="container">
        <h1>About <span>Us</span></h1>
        <p>Learn more about CSIT Department</p>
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

<section id="main">
    <div class="container">
        <div class="main-grid">
            <article id="main-col">
                <h2>About <span style="color:#e94560">CSIT Department</span></h2>
                <p>The Department of Computer Science and Information Technology (CSIT) is dedicated to providing quality education in the field of computing. We aim to develop skilled professionals through a combination of theoretical knowledge and practical experience.</p>
                <p>Our programs, including BSCS, BSIT, and MCS, are designed to prepare students for successful careers in the modern technological world. With experienced faculty and a focus on innovation, we strive to equip our students with the skills needed to meet future challenges.</p>
                <p>At the CSIT Department, we are passionate about shaping the future of technology through quality education and innovation. Our goal is to empower students with strong technical knowledge, creative thinking, and practical skills.</p>
            </article>
            <aside id="sidebar">
                <div class="sidebar-card">
                    <h3>What We Do</h3>
                    <p>We focus on building future-ready professionals with modern technical skills, industry exposure, and research opportunities in the computing field.</p>
                </div>
            </aside>
        </div>
    </div>
</section>

<footer>
    <p>&copy; 2026 <span>MUST</span> Web Designs. All Rights Reserved.</p>
</footer>

</body>
</html>