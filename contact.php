
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-i18n-title="contactTitle">Campus Bites | Contact</title>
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

<section class="contact-section">
    <div class="contact-heading">
        <h3 data-i18n="getInTouch">Get In Touch</h3>
        <h1 data-i18n="contactHeading">Contact Campus Bites</h1>
        <p data-i18n="contactIntro">
            Have a question, suggestion or enquiry?
            Send us a message and we will get back to you.
        </p>
    </div>

    <div class="contact-container">
        <div class="contact-info">
            <h2 data-i18n="contactInformation">Contact Information</h2>
            <p data-i18n="contactInfoDescription">
                We would love to hear from you.
                Contact Campus Bites using the information below.
            </p>

            <div class="contact-detail">
                <h3 data-i18n="location">Location</h3>
                <p>VUT Main Campus<br>Vanderbijlpark, Gauteng</p>
            </div>

            <div class="contact-detail">
                <h3 data-i18n="phone">Phone</h3>
                <p>016 950 9000</p>
            </div>

            <div class="contact-detail">
                <h3 data-i18n="email">Email</h3>
                <p>info@campusbites.co.za</p>
            </div>

            <div class="contact-detail">
                <h3 data-i18n="operatingHours">Operating Hours</h3>
                <table class="hours-table">
                    <thead>
                        <tr>
                            <th data-i18n="day">Day</th>
                            <th data-i18n="openingHours">Opening Hours</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td data-i18n="weekdays">Monday - Friday</td>
                            <td>07:00 - 18:00</td>
                        </tr>
                        <tr>
                            <td data-i18n="saturday">Saturday</td>
                            <td>08:00 - 15:00</td>
                        </tr>
                        <tr>
                            <td data-i18n="sunday">Sunday</td>
                            <td data-i18n="closed">Closed</td>
                        </tr>
                        <tr>
                            <td data-i18n="publicHolidays">Public Holidays</td>
                            <td data-i18n="closed">Closed</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="contact-form">
            <h2 data-i18n="sendMessageHeading">Send Us A Message</h2>

            <?php
            if (isset($_GET["error"])) {
                if ($_GET["error"] == "1") {
                    echo '<p class="form-message error" data-i18n="completeFields">
                    Please complete all fields.</p>';
                } elseif ($_GET["error"] == "2") {
                    echo '<p class="form-message error" data-i18n="validEmail">
                    Please enter a valid email address.</p>';
                }
            }

            if (isset($_GET["success"])) {
                echo '<p class="form-message success" data-i18n="messageSuccess">
                Your message has been submitted successfully.</p>';
            }
            ?>

            <form action="process_contact.php" method="POST">
                <label for="name" data-i18n="fullName">Full Name</label>
                <input type="text" id="name" name="name"
                    data-i18n-placeholder="namePlaceholder"
                    placeholder="Enter your full name" required>

                <label for="email" data-i18n="email">Email Address</label>
                <input type="email" id="email" name="email"
                    data-i18n-placeholder="emailPlaceholder"
                    placeholder="Enter your email address" required>

                <label for="subject" data-i18n="subject">Subject</label>
                <input type="text" id="subject" name="subject"
                    data-i18n-placeholder="subjectPlaceholder"
                    placeholder="Enter the subject" required>

                <label for="message" data-i18n="message">Message</label>
                <textarea id="message" name="message" rows="6"
                    data-i18n-placeholder="messagePlaceholder"
                    placeholder="Enter your message" required></textarea>

                <button type="submit" class="button" data-i18n="sendMessage">
                    Send Message
                </button>
            </form>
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
    <p class="copyright" data-i18n="copyright">© 2026 Campus Bites Cafeteria. All Rights Reserved.</p>
</footer>

<script src="script.js"></script>
</body>
</html>