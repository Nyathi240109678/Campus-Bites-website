
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-i18n-title="menuTitle">Campus Bites | Menu</title>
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

<section class="menu-section">
    <div class="menu-heading">
        <h3 data-i18n="menuHeading">Our Menu</h3>
        <h1 data-i18n="mealsDrinks">Delicious Meals & Drinks</h1>
        <p data-i18n="menuIntro">
            Choose from our selection of affordable meals, snacks and refreshing drinks.
        </p>
    </div>

    <div class="search-box">
        <input
            type="text"
            id="menuSearch"
            data-i18n-placeholder="searchPlaceholder"
            placeholder="Search for a meal..."
        >
    </div>

    <h2 data-i18n="breakfast">Breakfast</h2>
    <div class="menu-grid">
        <div class="menu-item">
            <img src="sandwich.jpeg" alt="Sandwich and Juice">
            <div class="menu-item-content">
                <h3 data-i18n="sandwich">Sandwich & Juice</h3>
                <p data-i18n="sandwichDesc">A fresh sandwich served with a refreshing juice.</p>
                <span class="price">R30</span>
            </div>
        </div>

        <div class="menu-item">
            <img src="egg-toast.jpeg" alt="Egg and Toast">
            <div class="menu-item-content">
                <h3 data-i18n="eggToast">Egg & Toast</h3>
                <p data-i18n="eggToastDesc">Delicious eggs served with freshly toasted bread.</p>
                <span class="price">R35</span>
            </div>
        </div>

        <div class="menu-item">
            <img src="muffin.jpeg" alt="Muffin and Coffee">
            <div class="menu-item-content">
                <h3 data-i18n="muffinCoffee">Muffin & Coffee</h3>
                <p data-i18n="muffinCoffeeDesc">A freshly baked muffin served with hot coffee.</p>
                <span class="price">R28</span>
            </div>
        </div>
    </div>

    <h2 data-i18n="lunch">Lunch</h2>
    <div class="menu-grid">
        <div class="menu-item">
            <img src="burger.jpeg" alt="Beef Burger and Chips">
            <div class="menu-item-content">
                <h3 data-i18n="burgerChips">Beef Burger & Chips</h3>
                <p data-i18n="burgerChipsDesc">A tasty beef burger served with crispy chips.</p>
                <span class="price">R55</span>
            </div>
        </div>

        <div class="menu-item">
            <img src="wrap.jpeg" alt="Chicken Wrap">
            <div class="menu-item-content">
                <h3 data-i18n="chickenWrap">Chicken Wrap</h3>
                <p data-i18n="chickenWrapDesc">Tender chicken wrapped with fresh salad and sauce.</p>
                <span class="price">R45</span>
            </div>
        </div>

        <div class="menu-item">
            <img src="kota.jpeg" alt="Kota">
            <div class="menu-item-content">
                <h3 data-i18n="kota">Kota</h3>
                <p data-i18n="kotaDesc">A filling South African favourite packed with flavour.</p>
                <span class="price">R35</span>
            </div>
        </div>

        <div class="menu-item">
            <img src="pizza.jpeg" alt="Pizza Slice">
            <div class="menu-item-content">
                <h3 data-i18n="pizzaSlice">Pizza Slice</h3>
                <p data-i18n="pizzaDesc">A delicious pizza slice perfect for a quick meal.</p>
                <span class="price">R15</span>
            </div>
        </div>
    </div>

    <h2 data-i18n="drinks">Drinks</h2>
    <div class="menu-grid">
        <div class="menu-item">
            <img src="coffee.jpeg" alt="Coffee">
            <div class="menu-item-content">
                <h3 data-i18n="coffee">Coffee</h3>
                <p data-i18n="coffeeDesc">Hot and freshly prepared coffee.</p>
                <span class="price">R15</span>
            </div>
        </div>

        <div class="menu-item">
            <img src="tea.jpeg" alt="Tea">
            <div class="menu-item-content">
                <h3 data-i18n="tea">Tea</h3>
                <p data-i18n="teaDesc">A warm and refreshing cup of tea.</p>
                <span class="price">R12</span>
            </div>
        </div>

        <div class="menu-item">
            <img src="juice.jpeg" alt="Juice">
            <div class="menu-item-content">
                <h3 data-i18n="juice">Juice</h3>
                <p data-i18n="juiceDesc">A refreshing fruit juice.</p>
                <span class="price">R18</span>
            </div>
        </div>

        <div class="menu-item">
            <img src="soft-drink.jpeg" alt="Soft Drink">
            <div class="menu-item-content">
                <h3 data-i18n="softDrink">Soft Drink</h3>
                <p data-i18n="softDrinkDesc">A cold and refreshing soft drink.</p>
                <span class="price">R20</span>
            </div>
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