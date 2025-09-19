<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>वारकरी संप्रदाय</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Kolhapur:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Hind Kolhapur', sans-serif;
            background: linear-gradient(135deg, #f9f5e9 0%, #e6f0e6 100%);
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header Styles */
        header {
            background: linear-gradient(to right, #2e7d32 0%, #43a047 100%);
            color: white;
            padding: 15px 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo h1 {
            font-size: 24px;
            font-weight: 600;
        }
        
        .logo-icon {
            font-size: 32px;
            color: #ffd54f;
        }
        
        /* Navigation */
        nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
        }
        
        nav li {
            position: relative;
        }
        
        nav a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        nav a:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        /* Hero Section */
        .hero {
            padding: 80px 0;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1603034203013-57a375c1ab19?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80') center/cover no-repeat;
            color: white;
            text-align: center;
            margin-bottom: 40px;
            border-radius: 0 0 10px 10px;
        }
        
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .hero h2 {
            font-size: 36px;
            margin-bottom: 20px;
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        
        .hero p {
            font-size: 18px;
            margin-bottom: 30px;
            line-height: 1.8;
        }
        
        .btn {
            display: inline-block;
            background: #ffd54f;
            color: #333;
            padding: 12px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        
        .btn:hover {
            background: #ffc107;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        /* Featured Section */
        .section-title {
            text-align: center;
            font-size: 32px;
            color: #2e7d32;
            margin-bottom: 40px;
            position: relative;
            padding-bottom: 15px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: #ffd54f;
        }
        
        .featured-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-10px);
        }
        
        .card-img {
            height: 200px;
            overflow: hidden;
        }
        
        .card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .card:hover .card-img img {
            transform: scale(1.05);
        }
        
        .card-content {
            padding: 20px;
        }
        
        .card h3 {
            font-size: 22px;
            margin-bottom: 15px;
            color: #2e7d32;
        }
        
        .card p {
            margin-bottom: 20px;
            color: #555;
        }
        
        /* Events Section */
        .events {
            margin-bottom: 60px;
        }
        
        .event-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }
        
        .event-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border-left: 5px solid #2e7d32;
        }
        
        .event-card h3 {
            font-size: 20px;
            color: #2e7d32;
            margin-bottom: 15px;
        }
        
        .event-date {
            display: inline-block;
            background: #e8f5e9;
            color: #2e7d32;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .event-location {
            color: #666;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        /* Footer */
        footer {
            background: #2e7d32;
            color: white;
            padding: 40px 0 20px;
            margin-top: 40px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .footer-section h3 {
            font-size: 20px;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-section h3:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background: #ffd54f;
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 12px;
        }
        
        .footer-links a {
            color: #e0e0e0;
            text-decoration: none;
            transition: color 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .footer-links a:hover {
            color: #ffd54f;
        }
        
        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 14px;
            color: #e0e0e0;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            nav ul {
                gap: 10px;
            }
            
            nav a {
                padding: 8px 10px;
                font-size: 14px;
            }
            
            .hero h2 {
                font-size: 28px;
            }
            
            .hero p {
                font-size: 16px;
            }
            
            .featured-cards,
            .event-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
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
                    <li><a href="home.html"><i class="fas fa-home"></i> होम</a></li>
                    <li><a href="prayers.html"><i class="fas fa-hands-praying"></i> प्रार्थना</a></li>
                    <li><a href="temples.html"><i class="fas fa-temple-hindu"></i> मंदिर</a></li>
                    <li><a href="festivals.html"><i class="fas fa-music"></i> उत्सव</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-content">
            <h2>वारकरी संप्रदायात आपले स्वागत आहे</h2>
            <p>विठ्ठल भक्तांचा हा पवित्र संप्रदाय महाराष्ट्राच्या मानसिकतेत रुजलेला आहे. संत ज्ञानेश्वर, संत नामदेव, संत एकनाथ, संत तुकाराम या संतांच्या मार्गदर्शनाखाली वारकरी पंथ विकसित झाला.</p>
            <a href="about/history.html" class="btn">अधिक जाणून घ्या</a>
        </div>
    </section>

    <!-- Featured Content Section -->
    <section class="container">
        <h2 class="section-title">विशेष सामग्री</h2>
        <div class="featured-cards">
            <div class="card">
                <div class="card-img">
                    <img src="https://images.unsplash.com/photo-1604644401890-0bd678c83788?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="अभंग गीते">
                </div>
                <div class="card-content">
                    <h3>अभंग गीते</h3>
                    <p>संत तुकाराम, संत ज्ञानेश्वर यांची अभंग गीते ऐका व वाचा. भक्तीभावाने ओतप्रोत भरलेली ही गीते आपल्या आध्यात्मिक प्रवासास मदत करतील.</p>
                    <a href="prayers/abhangs.html" class="btn">अभंग ऐका</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-img">
                    <img src="https://images.unsplash.com/photo-1589998059171-988d887df646?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="पंढरपूर वारी">
                </div>
                <div class="card-content">
                    <h3>पंढरपूर वारी</h3>
                    <p>आषाढी एकादशीच्या निमित्ताने पंढरपूरला जाणारी वारी हा वारकरी संप्रदायाचा सर्वात महत्त्वाचा उत्सव.</p>
                    <a href="resources/wari-guide.html" class="btn">वारी मार्गदर्शक</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-img">
                    <img src="https://images.unsplash.com/photo-1622119347153-3a7d2d1b3d3e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="संत चरित्र">
                </div>
                <div class="card-content">
                    <h3>संत चरित्र</h3>
                    <p>वारकरी संतांचे जीवनचरित्र जाणून घ्या. संत ज्ञानेश्वर, संत तुकाराम, संत एकनाथ या संतांचे जीवन व तत्त्वज्ञान.</p>
                    <a href="saints/index.html" class="btn">संत चरित्र</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Upcoming Events Section -->
    <section class="container events">
        <h2 class="section-title">आगामी कार्यक्रम</h2>
        <div class="event-cards">
            <div class="event-card">
                <span class="event-date">20 जून 2023</span>
                <h3>आषाढी एकादशी</h3>
                <p class="event-location"><i class="fas fa-map-marker-alt"></i> पंढरपूर, सोलापूर</p>
                <p>पंढरपूर येथे विठ्ठल रुक्मिणीच्या दर्शनासाठी लाखो भाविक जमतात. या दिवशी वारी पंढरपूरला पोहोचते.</p>
                <a href="festivals.html" class="btn">अधिक माहिती</a>
            </div>
            
            <div class="event-card">
                <span class="event-date">15 नोव्हेंबर 2023</span>
                <h3>कार्तिकी एकादशी</h3>
                <p class="event-location"><i class="fas fa-map-marker-alt"></i> पंढरपूर, सोलापूर</p>
                <p>दुसरी महत्त्वाची एकादशी. या दिवशी पंढरपूरला भाविकांची गर्दी असते.</p>
                <a href="festivals.html" class="btn">अधिक माहिती</a>
            </div>
            
            <div class="event-card">
                <span class="event-date">10 एप्रिल 2023</span>
                <h3>संत तुकाराम जयंती</h3>
                <p class="event-location"><i class="fas fa-map-marker-alt"></i> देहू, पुणे</p>
                <p>संत तुकाराम महाराज यांच्या जयंतीनिमित्त विशेष कार्यक्रमाचे आयोजन देहू येथे केले जाते.</p>
                <a href="community/events.html" class="btn">अधिक माहिती</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>द्रुत लिंक</h3>
                    <ul class="footer-links">
                        <li><a href="home.html"><i class="fas fa-home"></i> होम</a></li>
                        <li><a href="prayers.html"><i class="fas fa-hands-praying"></i> प्रार्थना</a></li>
                        <li><a href="temples.html"><i class="fas fa-temple-hindu"></i> मंदिर</a></li>
                        <li><a href="festivals.html"><i class="fas fa-music"></i> उत्सव</a></li>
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

    <script>
        // This is where PHP would normally be used to process the JSON data
        // For demonstration, we'll just show an alert that PHP would process this
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Page loaded. In a PHP implementation, we would process the JSON data here.');
            
            // Example of how you might use the JSON data in PHP:
            /*
            <?php
            $jsonData = '{
                "navData": [...],
                "heroData": {...},
                "featuredData": [...],
                "upcomingEventsData": [...]
            }';
            
            $data = json_decode($jsonData, true);
            
            // Then you would use the data to generate the page content
            ?>
            */
        });
    </script>
</body>
</html>