<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MUST Web Design | Degree Programs</title>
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
                <li><a href="about.php">About</a></li>
                <li><a href="degreeprogram.php" class="active">Degree Programs</a></li>
                <?php if(isset($_SESSION['login'])): ?>
                <li><a href="logout.php">Logout</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<section id="page-hero">
    <div class="container">
        <h1>Degree <span>Programs</span></h1>
        <p>Explore our services and offerings</p>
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
                <ul id="services">
                    <li>
                        <h3>🌐 Website Design</h3>
                        <p>We are dedicated to creating a learning environment where innovation, technology, and creativity come together. The CSIT Department focuses on developing future-ready professionals with strong technical knowledge.</p>
                    </li>
                    <li>
                        <h3>🔧 Website Maintenance</h3>
                        <p>Our website is regularly maintained to ensure a smooth, secure, and up-to-date user experience. We continuously improve functionality, update content, and fix technical issues.</p>
                    </li>
                    <li>
                        <h3>☁️ Website Hosting</h3>
                        <p>Our website is hosted on a reliable and secure platform to ensure fast performance and continuous availability with modern hosting solutions.</p>
                    </li>
                </ul>
            </article>
            <aside id="sidebar">
                <div class="sidebar-card">
                    <h3>Get Admission Info</h3>
                    <form class="mesg-from">
                        <label>Name</label>
                        <input type="text" name="name" placeholder="Your name">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Your email">
                        <label>Message</label>
                        <textarea name="mesg" placeholder="Your message..."></textarea>
                        <button class="button_1" type="submit">Send Message</button>
                    </form>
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