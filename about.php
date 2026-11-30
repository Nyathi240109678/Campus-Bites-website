
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-i18n-title="aboutTitle">Campus Bites | About</title>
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
        <h3 data-i18n="aboutCampus">About Campus Bites</h3>
        <h1 data-i18n="freshService">Fresh Food. Great Service.</h1>
        <p data-i18n="aboutDescription1">
            Campus Bites Cafeteria is a convenient campus food destination
            offering affordable meals, snacks and drinks for students,
            lecturers, staff and visitors.
        </p>
        <p data-i18n="aboutDescription2">
            Our goal is to provide tasty and convenient food that fits
            into the busy lifestyle of the campus community.
        </p>
        <a href="menu.php" class="button" data-i18n="viewOurMenu">View Our Menu</a>
    </div>
    <div class="hero-image">
        <img src="cafe.jpeg" alt="Campus Bites Cafe">
    </div>
</section>

<section class="entertainment-section">
    <div class="entertainment-heading">
        <h3 data-i18n="moreThanFood">More Than Just Food</h3>
        <h1 data-i18n="entertainmentHeading">Enjoy Our Cafeteria Entertainment</h1>
        <p data-i18n="entertainmentIntro">
            Relax, have fun and connect with friends while enjoying
            your favourite meals at Campus Bites.
        </p>
    </div>

    <ul class="entertainment-list">
        <li data-i18n="poolTable">Pool Table: Enjoy a friendly game of pool with classmates and friends.</li>
        <li data-i18n="tableSoccer">Table Soccer: Challenge your friends to an exciting table soccer match.</li>
        <li data-i18n="television">Television: Watch entertainment programmes, sports and other shows.</li>
        <li data-i18n="freeWifi">Free Wi-Fi: Browse the internet, study or stay connected online.</li>
        <li data-i18n="boardGames">Board Games: Enjoy chess, checkers and other fun games.</li>
        <li data-i18n="cardGames">Card Games: Spend time with friends playing your favourite card games.</li>
        <li data-i18n="music">Music: Enjoy a relaxed atmosphere with background music.</li>
        <li data-i18n="socialArea">Social Area: Meet friends, chat and relax between lectures.</li>
        <li data-i18n="studyArea">Study and Group Discussions: Use the seating area for group discussions and casual study sessions.</li>
        <li data-i18n="sportsViewing">Sports Viewing: Gather with friends to watch your favourite sporting events on TV.</li>
        <li data-i18n="studentMeetups">Student Meetups: Enjoy a comfortable place to socialise with other students.</li>
    </ul>
</section>

<section class="location-section">
    <div class="location-heading">
        <h3 data-i18n="findUs">Find Us</h3>
        <h1 data-i18n="ourLocation">Our Location</h1>
        <p data-i18n="locationDescription">
            Campus Bites is conveniently located at the VUT Main Campus
            in Vanderbijlpark, Gauteng.
        </p>
    </div>

    <div class="location-container">
        <div class="location-info">
            <h2 data-i18n="campusName">Campus Bites Cafeteria</h2>
            <p>
                VUT Main Campus<br>
                Vanderbijlpark<br>
                Gauteng, South Africa
            </p>
            <p>
                <strong data-i18n="phone">Phone</strong>:
                <a href="tel:016 950 9000" class="contact-link">016 950 9000</a>
            </p>
            <a
                href="https://www.google.com/maps/search/?api=1&query=Vaal+University+of+Technology+Main+Campus"
                target="_blank"
                rel="noopener noreferrer"
                class="button"
                data-i18n="openMaps"
            >Open in Google Maps</a>
        </div>

        <div class="map-container">
            <iframe
                src="https://www.google.com/maps?q=Vaal+University+of+Technology+Main+Campus&output=embed"
                width="100%"
                height="400"
                style="border:0;"
                allowfullscreen
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Campus Bites location map">
            </iframe>
        </div>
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
            <p><span data-i18n="phone">Phone</span>:
                <a href="tel:016 950 9000" class="footer-link">016 950 9000</a>
            </p>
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
    <p class="copyright" data-i18n="copyright">© 2026 Campus Bites Cafeteria. All Rights Reserved.</p>
</footer>

<script src="script.js"></script>
</body>
</html>