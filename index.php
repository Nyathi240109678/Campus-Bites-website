
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-i18n-title="homeTitle">Campus Bites | Home</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
    <a href="index.php" class="logo">Campus Bites</a>
    <nav>
        <ul>
            <li><a href="index.php" data-i18n="home">Home</a></li>
            <li><a href="about.php" data-i18n="about">About</a></li>
            <li><a href="menu.php" data-i18n="menu">Menu</a></li>
            <li><a href="contact.php" data-i18n="contact">Contact</a></li>
        </ul>
    </nav>
    <select id="languageSelect" aria-label="Select language">
        <option value="en">English</option>
        <option value="af">Afrikaans</option>
    </select>
</header>

<section class="hero">
    <div class="hero-text">
        <h3 data-i18n="freshCampusMeals">Fresh Campus Meals</h3>
        <h1 data-i18n="heroTitle">Enjoy Delicious Meals Right Here On Campus!</h1>
        <p data-i18n="heroDescription">
            Campus Bites provides fresh and affordable meals, snacks
            and beverages for students, lecturers, staff and visitors every day.
        </p>
        <div class="hero-buttons">
            <a href="menu.php" class="button" data-i18n="viewMenu">View Menu</a>
            <a href="contact.php" class="button secondary" data-i18n="contactUs">Contact Us</a>
        </div>
    </div>
    <div class="hero-image">
        <img src="cafeteria.jpeg" alt="Campus Bites Cafeteria">
    </div>
</section>

<section class="home-content">
    <div class="content-card">
        <h2 data-i18n="freshAffordable">Fresh & Affordable</h2>
        <p data-i18n="freshDescription">
            We offer a variety of affordable meals and refreshments
            made for busy campus life.
        </p>
        <video autoplay muted loop playsinline preload="metadata">
            <source src="food-video.mp4" type="video/mp4">
            Your browser does not support HTML video.
        </video>
    </div>

    <div class="content-card">
        <h2 data-i18n="entertainment">Entertainment</h2>
        <p data-i18n="entertainmentDescription">
            Take a break, enjoy fun activities and spend quality time
            with friends in our welcoming cafeteria.
        </p>
        <video autoplay muted loop playsinline preload="metadata">
            <source src="entertainment-video.mp4" type="video/mp4">
            Your browser does not support HTML video.
        </video>
    </div>
</section>

<footer>
    <div class="footer-content">
        <div>
            <h3>Campus Bites Cafeteria</h3>
            <p data-i18n="footerTagline">Fresh food. Great service. Campus convenience.</p>
        </div>
        <div>
            <h3 data-i18n="contact">Contact</h3>
            <p>VUT Main Campus, Vanderbijlpark</p>
            <p><span data-i18n="phone">Phone</span>: 016 950 9000</p>
        </div>
        <div>
            <h3 data-i18n="followUs">Follow Us</h3>
            <div class="social-links">
                <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer">Facebook</a>
                <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer">Instagram</a>
                <a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer">TikTok</a>
            </div>
        </div>
    </div>
    <p class="copyright" data-i18n="copyright">
        © 2026 Campus Bites Cafeteria. All Rights Reserved.
    </p>
</footer>

<script src="script.js"></script>
</body>
</html>