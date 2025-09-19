<?php
require_once 'config.php';

// Sample JSON data (in a real application, this would come from a database)
$jsonData = '{
    "navData": [
        { "text": "होम", "icon": "fas fa-home", "link": "home.html", "dropdown": null },
        { 
            "text": "प्रार्थना", 
            "icon": "fas fa-hands-praying", 
            "link": "prayers.html", 
            "dropdown": [
                { "text": "दैनंदिन विधी", "link": "prayers/daily.html" },
                { "text": "अभंग गीते", "link": "prayers/abhangs.html" },
                { "text": "वारी भजने", "link": "prayers/wari.html" }
            ]
        },
        { 
            "text": "मंदिर", 
            "icon": "fas fa-temple-hindu", 
            "link": "temples.html", 
            "dropdown": [
                { "text": "पूजा वेळापत्रक", "link": "temples/schedule.html" },
                { "text": "दान", "link": "temples/donation.html" },
                { "text": "स्वयंसेवक", "link": "temples/volunteer.html" },
                { "text": "पंढरपूर मंदिर", "link": "temples/pandharpur.html" },
                { "text": "देहू मंदिर", "link": "temples/dehu.html" },
                { "text": "आळंदी मंदिर", "link": "temples/alandi.html" },
                { "text": "शिर्डी मंदिर", "link": "temples/shirdi.html" }
            ]
        },
        { "text": "उत्सव", "icon": "fas fa-music", "link": "festivals.html", "dropdown": null },
        { 
            "text": "पूजा", 
            "icon": "fas fa-pray", 
            "link": "puja.html", 
            "dropdown": [
                { "text": "दैनंदिन पूजा", "link": "puja/daily.html" },
                { "text": "संस्कार", "link": "puja/samskara.html" },
                { "text": "व्रते", "link": "puja/vrat.html" }
            ]
        },
        { 
            "text": "समुदाय", 
            "icon": "fas fa-users", 
            "link": "community.html", 
            "dropdown": [
                { "text": "सर्व कार्यक्रम", "link": "community/events.html" },
                { "text": "डिंडी नोंदणी", "link": "community/dindi.html" }
            ]
        },
        { 
            "text": "संसाधने", 
            "icon": "fas fa-book", 
            "link": "#", 
            "dropdown": [
                { "text": "इतिहास", "link": "about/history.html" },
                { "text": "संत चरित्र", "link": "saints/index.html" },
                { "text": "पुस्तके", "link": "resources/books.html" },
                { "text": "वारी मार्गदर्शक", "link": "resources/wari-guide.html" }
            ]
        },
        { "text": "संपर्क", "icon": "fas fa-envelope", "link": "contact.html", "dropdown": null }
    ],
    "heroData": {
        "title": "वारकरी संप्रदायात आपले स्वागत आहे",
        "description": "विठ्ठल भक्तांचा हा पवित्र संप्रदाय महाराष्ट्राच्या मानसिकतेत रुजलेला आहे. संत ज्ञानेश्वर, संत नामदेव, संत एकनाथ, संत तुकाराम या संतांच्या मार्गदर्शनाखाली वारकरी पंथ विकसित झाला.",
        "button": { "text": "अधिक जाणून घ्या", "link": "about/history.html" },
        "image": "https://images.unsplash.com/photo-1603034203013-57a375c1ab19?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
    },
    "featuredData": [
        {
            "title": "अभंग गीते",
            "description": "संत तुकाराम, संत ज्ञानेश्वर यांची अभंग गीते ऐका व वाचा. भक्तीभावाने ओतप्रोत भरलेली ही गीते आपल्या आध्यात्मिक प्रवासास मदत करतील.",
            "button": { "text": "अभंग ऐका", "link": "prayers/abhangs.html" },
            "image": "https://images.unsplash.com/photo-1604644401890-0bd678c83788?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
        },
        {
            "title": "पंढरपूर वारी",
            "description": "आषाढी एकादशीच्या निमित्ताने पंढरपूरला जाणारी वारी हा वारकरी संप्रदायाचा सर्वात महत्त्वाचा उत्सव. वारीची माहिती, मार्गदर्शक तसेच नोंदणी करा.",
            "button": { "text": "वारी मार्गदर्शक", "link": "resources/wari-guide.html" },
            "image": "https://images.unsplash.com/photo-1589998059171-988d887df646?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
        },
        {
            "title": "संत चरित्र",
            "description": "वारकरी संतांचे जीवनचरित्र जाणून घ्या. संत ज्ञानेश्वर, संत तुकाराम, संत एकनाथ, संत नामदेव या संतांचे जीवन व तत्त्वज्ञान याबद्दल अधिक वाचा.",
            "button": { "text": "संत चरित्र", "link": "saints/index.html" },
            "image": "https://images.unsplash.com/photo-1622119347153-3a7d2d1b3d3e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
        }
    ],
    "upcomingEventsData": [
        {
            "title": "आषाढी एकादशी",
            "date": "20 जून 2023",
            "description": "पंढरपूर येथे विठ्ठल रुक्मिणीच्या दर्शनासाठी लाखो भाविक जमतात. या दिवशी वारी पंढरपूरला पोहोचते.",
            "location": "पंढरपूर, सोलापूर",
            "button": { "text": "अधिक माहिती", "link": "festivals.html" }
        },
        {
            "title": "कार्तिकी एकादशी",
            "date": "15 नोव्हेंबर 2023",
            "description": "दुसरी महत्त्वाची एकादशी. या दिवशी पंढरपूरला भाविकांची गर्दी असते.",
            "location": "पंढरपूर, सोलापूर",
            "button": { "text": "अधिक माहिती", "link": "festivals.html" }
        },
        {
            "title": "संत तुकाराम जयंती",
            "date": "10 एप्रिल 2023",
            "description": "संत तुकाराम महाराज यांच्या जयंतीनिमित्त विशेष कार्यक्रमाचे आयोजन देहू येथे केले जाते.",
            "location": "देहू, पुणे",
            "button": { "text": "अधिक माहिती", "link": "community/events.html" }
        }
    ]
}';

// Decode JSON data
$data = json_decode($jsonData, true);

// In a real application, you would fetch this data from a database
// For example:
// $navData = fetchNavDataFromDB();
// $heroData = fetchHeroDataFromDB();
// etc.
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>वारकरी संप्रदाय</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Kolhapur:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="container header-content">
            <div class="logo">
                <i class="fas fa-temple-hindu logo-icon"></i>
                <h1>वारकरी संप्रदाय</h1>
            </div>
            <nav>
                <ul>
                    <?php foreach ($data['navData'] as $navItem): ?>
                    <li>
                        <a href="<?php echo htmlspecialchars($navItem['link']); ?>">
                            <i class="<?php echo htmlspecialchars($navItem['icon']); ?>"></i>
                            <?php echo htmlspecialchars($navItem['text']); ?>
                        </a>
                        <?php if (!empty($navItem['dropdown'])): ?>
                        <ul class="dropdown">
                            <?php foreach ($navItem['dropdown'] as $dropdownItem): ?>
                            <li>
                                <a href="<?php echo htmlspecialchars($dropdownItem['link']); ?>">
                                    <?php echo htmlspecialchars($dropdownItem['text']); ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('<?php echo $data['heroData']['image']; ?>') center/cover no-repeat;">
        <div class="container hero-content">
            <h2><?php echo $data['heroData']['title']; ?></h2>
            <p><?php echo $data['heroData']['description']; ?></p>
            <a href="<?php echo $data['heroData']['button']['link']; ?>" class="btn"><?php echo $data['heroData']['button']['text']; ?></a>
        </div>
    </section>

    <!-- Featured Content Section -->
    <section class="container">
        <h2 class="section-title">विशेष सामग्री</h2>
        <div class="featured-cards">
            <?php foreach ($data['featuredData'] as $featuredItem): ?>
            <div class="card">
                <div class="card-img">
                    <img src="<?php echo $featuredItem['image']; ?>" alt="<?php echo $featuredItem['title']; ?>">
                </div>
                <div class="card-content">
                    <h3><?php echo $featuredItem['title']; ?></h3>
                    <p><?php echo $featuredItem['description']; ?></p>
                    <a href="<?php echo $featuredItem['button']['link']; ?>" class="btn"><?php echo $featuredItem['button']['text']; ?></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Upcoming Events Section -->
    <section class="container events">
        <h2 class="section-title">आगामी कार्यक्रम</h2>
        <div class="event-cards">
            <?php foreach ($data['upcomingEventsData'] as $event): ?>
            <div class="event-card">
                <span class="event-date"><?php echo $event['date']; ?></span>
                <h3><?php echo $event['title']; ?></h3>
                <p class="event-location"><i class="fas fa-map-marker-alt"></i> <?php echo $event['location']; ?></p>
                <p><?php echo $event['description']; ?></p>
                <a href="<?php echo $event['button']['link']; ?>" class="btn"><?php echo $event['button']['text']; ?></a>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>द्रुत लिंक</h3>
                    <ul class="footer-links">
                        <?php foreach ($data['navData'] as $navItem): ?>
                        <li><a href="<?php echo htmlspecialchars($navItem['link']); ?>"><i class="<?php echo htmlspecialchars($navItem['icon']); ?>"></i> <?php echo htmlspecialchars($navItem['text']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>संपर्क</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-map-marker-alt"></i> पंढरपूर, सोलापूर</a></li>
                        <li><a href="#"><i class="fas fa-phone"></i> +९१ ९८७६५ ४३२१०</a></li>
                        <li><a href="#"><i class="fas fa-envelope"></i> info@varkarisampradaya.com</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>अनुसरण करा</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fab fa-facebook"></i> फेसबुक</a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i> ट्विटर</a></li>
                        <li><a href="#"><i class="fab fa-instagram"></i> इंस्टाग्राम</a></li>
                        <li><a href="#"><i class="fab fa-youtube"></i> YouTube</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                &copy; 2023 वारकरी संप्रदाय. सर्व हक्क राखीव.
            </div>
        </div>
    </footer>
</body>
</html>