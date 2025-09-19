<?php
// Database connection details
$servername = "localhost"; // Or your database host
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "bhakti_app"; // The name of your database

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to handle form submission for user registration
function registerUser($conn) {
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password for security

        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);

        if ($stmt->execute()) {
            echo "<p style='color: green; text-align: center; margin-top: 10px;'>Registration successful!</p>";
        } else {
            echo "<p style='color: red; text-align: center; margin-top: 10px;'>Error: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }
}

// Function to fetch and display some content from a 'posts' table
function getPosts($conn) {
    $sql = "SELECT posts.content, users.name FROM posts JOIN users ON posts.user_id = users.id ORDER BY posts.created_at DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<div class='post-card' style='margin-bottom: 20px; padding: 15px; background-color: #f9f9f9; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);'>";
            echo "<p style='font-weight: bold; font-size: 1.1rem;'>" . htmlspecialchars($row['name']) . "</p>";
            echo "<p style='margin-top: 10px;'>" . htmlspecialchars($row['content']) . "</p>";
            echo "</div>";
        }
    } else {
        echo "<p style='text-align: center; color: #555;'>No posts to display yet.</p>";
    }
}

// Call the function to handle user registration
registerUser($conn);

?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>वारकरी संप्रदाय - Warkari Sampradaya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Kolhapur:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #2c5f2d;
            --secondary: #f4e3c9;
            --accent: #b8860b;
            --light: #fff8e1;
            --dark: #1a2e1a;
        }

        body {
            font-family: 'Hind Kolhapur', sans-serif;
            background-color: var(--light);
            color: #333;
            line-height: 1.6;
        }

        /* Header Styles */
        header {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 1rem;
            text-align: center;
            position: relative;
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .logo {
            width: 80px;
            height: 80px;
            background-color: var(--secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }

        .logo i {
            font-size: 2.5rem;
            color: var(--primary);
        }

        .site-title {
            font-size: 2.2rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .site-subtitle {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            opacity: 0.9;
        }

        /* Navigation */
        nav {
            background-color: var(--primary);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 1rem;
        }

        .main-menu {
            display: flex;
            list-style: none;
        }

        .main-menu li {
            position: relative;
        }

        .main-menu a {
            color: white;
            text-decoration: none;
            padding: 1rem 1.2rem;
            display: block;
            transition: background-color 0.3s;
            font-size: 1.1rem;
        }

        .main-menu a:hover {
            background-color: var(--dark);
        }

        .dropdown-menu {
            position: absolute;
            background-color: var(--dark);
            min-width: 200px;
            display: none;
            list-style: none;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        }

        .dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-menu li a {
            padding: 0.8rem 1rem;
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Main Content */
        main {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        section {
            margin-bottom: 3rem;
            padding: 2rem;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        section h2 {
            color: var(--primary);
            border-bottom: 2px solid var(--accent);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .hero {
            text-align: center;
            padding: 3rem 2rem;
            background: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), url('https://images.unsplash.com/photo-1603034203013-57a375c1ab19?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80');
            background-size: cover;
            border-radius: 10px;
        }

        .hero h1 {
            font-size: 2.5rem;
            color: var(--dark);
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto 2rem;
        }

        .btn {
            display: inline-block;
            background-color: var(--accent);
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: 2px solid var(--accent);
        }

        .btn:hover {
            background-color: transparent;
            color: var(--accent);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background-color: var(--secondary);
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-img {
            height: 200px;
            background-size: cover;
            background-position: center;
        }

        .feature-content {
            padding: 1.5rem;
        }

        .feature-content h3 {
            color: var(--primary);
            margin-bottom: 0.8rem;
        }

        .upcoming-events {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .event-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }

        .event-header {
            background-color: var(--primary);
            color: white;
            padding: 1rem;
            text-align: center;
        }

        .event-body {
            padding: 1.5rem;
        }

        .event-footer {
            padding: 1rem;
            text-align: center;
            background-color: #f9f9f9;
        }

        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 3rem 1rem 1rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-section h3 {
            border-bottom: 1px solid var(--accent);
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.5rem;
        }

        .footer-links a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: var(--accent);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            color: white;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background-color: var(--accent);
            transform: translateY(-5px);
        }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Registration Form Styles */
        .registration-form-container {
            max-width: 500px;
            margin: 2rem auto;
            padding: 2rem;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .registration-form-container h2 {
            text-align: center;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }
        .registration-form-container form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .registration-form-container label {
            font-weight: bold;
            color: var(--dark);
        }
        .registration-form-container input[type="text"],
        .registration-form-container input[type="email"],
        .registration-form-container input[type="password"] {
            width: 100%;
            padding: 0.75rem;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 1rem;
        }
        .registration-form-container button[type="submit"] {
            background-color: var(--primary);
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1rem;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .registration-form-container button[type="submit"]:hover {
            background-color: var(--dark);
        }


        /* Responsive Design */
        @media (max-width: 992px) {
            .main-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background-color: var(--primary);
                flex-direction: column;
            }

            .main-menu.active {
                display: flex;
            }

            .main-menu li {
                width: 100%;
            }

            .dropdown-menu {
                position: static;
                display: none;
                width: 100%;
            }

            .dropdown:hover .dropdown-menu {
                display: none;
            }

            .dropdown.active .dropdown-menu {
                display: block;
            }

            .mobile-menu-btn {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }

            .site-title {
                font-size: 1.8rem;
            }

            section {
                padding: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .hero {
                padding: 2rem 1rem;
            }

            .hero h1 {
                font-size: 1.7rem;
            }

            .site-title {
                font-size: 1.5rem;
            }

            .site-subtitle {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="logo-container">
            <div class="logo">
                <i class="fas fa-om"></i>
            </div>
            <h1 class="site-title">वारकरी संप्रदाय</h1>
        </div>
        <p class="site-subtitle">संत एकनाथ, तुकाराम, ज्ञानेश्वरांचा पंथ</p>
    </header>

    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <button class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="main-menu">
                <li><a href="home.html"><i class="fas fa-home"></i> होम</a></li>

                <li class="dropdown">
                    <a href="prayers.html"><i class="fas fa-hands-praying"></i> प्रार्थना <i class="fas fa-caret-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="prayers/daily.html">दैनंदिन विधी</a></li>
                        <li><a href="prayers/abhangs.html">अभंग गीते</a></li>
                        <li><a href="prayers/wari.html">वारी भजने</a></li>
                    </ul>
                </li>

                <li class="dropdown">
                    <a href="temples.html"><i class="fas fa-temple-hindu"></i> मंदिर <i class="fas fa-caret-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="temples/schedule.html">पूजा वेळापत्रक</a></li>
                        <li><a href="temples/donation.html">दान</a></li>
                        <li><a href="temples/volunteer.html">स्वयंसेवक</a></li>
                        <li><a href="temples/pandharpur.html">पंढरपूर मंदिर</a></li>
                        <li><a href="temples/dehu.html">देहू मंदिर</a></li>
                        <li><a href="temples/alandi.html">आळंदी मंदिर</a></li>
                        <li><a href="temples/shirdi.html">शिर्डी मंदिर</a></li>
                    </ul>
                </li>

                <li><a href="festivals.html"><i class="fas fa-music"></i> उत्सव</a></li>

                <li class="dropdown">
                    <a href="puja.html"><i class="fas fa-pray"></i> पूजा <i class="fas fa-caret-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="puja/daily.html">दैनंदिन पूजा</a></li>
                        <li><a href="puja/samskara.html">संस्कार</a></li>
                        <li><a href="puja/vrat.html">व्रते</a></li>
                    </ul>
                </li>

                <li class="dropdown">
                    <a href="community.html"><i class="fas fa-users"></i> समुदाय <i class="fas fa-caret-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="community/events.html">सर्व कार्यक्रम</a></li>
                        <li><a href="community/dindi.html">डिंडी नोंदणी</a></li>
                    </ul>
                </li>

                <li class="dropdown">
                    <a href="#"><i class="fas fa-book"></i> संसाधने <i class="fas fa-caret-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="about/history.html">इतिहास</a></li>
                        <li><a href="saints/index.html">संत चरित्र</a></li>
                        <li><a href="resources/books.html">पुस्तके</a></li>
                        <li><a href="resources/wari-guide.html">वारी मार्गदर्शक</a></li>
                    </ul>
                </li>

                <li><a href="contact.html"><i class="fas fa-envelope"></i> संपर्क</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <section class="hero">
            <h1>वारकरी संप्रदायात आपले स्वागत आहे</h1>
            <p>विठ्ठल भक्तांचा हा पवित्र संप्रदाय महाराष्ट्राच्या मानसिकतेत रुजलेला आहे. संत ज्ञानेश्वर, संत नामदेव, संत एकनाथ, संत तुकाराम या संतांच्या मार्गदर्शनाखाली वारकरी पंथ विकसित झाला.</p>
            <a href="about/history.html" class="btn">अधिक जाणून घ्या</a>
        </section>

        <section>
            <h2>Registration</h2>
            <div class="registration-form-container">
                <h2>नवीन सदस्य नोंदणी</h2>
                <form action="main.php" method="post">
                    <label for="name">नाव:</label>
                    <input type="text" id="name" name="name" required>
                    
                    <label for="email">ईमेल:</label>
                    <input type="email" id="email" name="email" required>
                    
                    <label for="password">पासवर्ड:</label>
                    <input type="password" id="password" name="password" required>
                    
                    <button type="submit" name="register">नोंदणी करा</button>
                </form>
            </div>
        </section>

        <section>
            <h2>Community Posts</h2>
            <?php getPosts($conn); ?>
        </section>
        
        <section>
            <h2>वैशिष्ट्यपूर्ण विभाग</h2>
            <div class="features">
                <div class="feature-card">
                    <div class="feature-img" style="background-image: url('https://images.unsplash.com/photo-1604644401890-0bd678c83788?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80');"></div>
                    <div class="feature-content">
                        <h3>अभंग गीते</h3>
                        <p>संत तुकाराम, संत ज्ञानेश्वर यांची अभंग गीते ऐका व वाचा. भक्तीभावाने ओतप्रोत भरलेली ही गीते आपल्या आध्यात्मिक प्रवासास मदत करतील.</p>
                        <a href="prayers/abhangs.html" class="btn">अभंग ऐका</a>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-img" style="background-image: url('https://images.unsplash.com/photo-1589998059171-988d887df646?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80');"></div>
                    <div class="feature-content">
                        <h3>पंढरपूर वारी</h3>
                        <p>आषाढी एकादशीच्या निमित्ताने पंढरपूरला जाणारी वारी हा वारकरी संप्रदायाचा सर्वात महत्त्वाचा उत्सव. वारीची माहिती, मार्गदर्शक तसेच नोंदणी करा.</p>
                        <a href="resources/wari-guide.html" class="btn">वारी मार्गदर्शक</a>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-img" style="background-image: url('https://images.unsplash.com/photo-1622119347153-3a7d2d1b3d3e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80');"></div>
                    <div class="feature-content">
                        <h3>संत चरित्र</h3>
                        <p>वारकरी संतांचे जीवनचरित्र जाणून घ्या. संत ज्ञानेश्वर, संत तुकाराम, संत एकनाथ, संत नामदेव या संतांचे जीवन व तत्त्वज्ञान याबद्दल अधिक वाचा.</p>
                        <a href="saints/index.html" class="btn">संत चरित्र</a>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <h2>पुढील कार्यक्रम</h2>
            <div class="upcoming-events">
                <div class="event-card">
                    <div class="event-header">
                        <h3>आषाढी एकादशी</h3>
                        <p>20 जून 2023</p>
                    </div>
                    <div class="event-body">
                        <p>पंढरपूर येथे विठ्ठल रुक्मिणीच्या दर्शनासाठी लाखो भाविक जमतात. या दिवशी वारी पंढरपूरला पोहोचते.</p>
                        <p><i class="fas fa-map-marker-alt"></i> पंढरपूर, सोलापूर</p>
                    </div>
                    <div class="event-footer">
                        <a href="festivals.html" class="btn">अधिक माहिती</a>
                    </div>
                </div>

                <div class="event-card">
                    <div class="event-header">
                        <h3>कार्तिकी एकादशी</h3>
                        <p>15 नोव्हेंबर 2023</p>
                    </div>
                    <div class="event-body">
                        <p>दुसरी महत्त्वाची एकादशी. या दिवशी पंढरपूरला भाविकांची गर्दी असते.</p>
                        <p><i class="fas fa-map-marker-alt"></i> पंढरपूर, सोलापूर</p>
                    </div>
                    <div class="event-footer">
                        <a href="festivals.html" class="btn">अधिक माहिती</a>
                    </div>
                </div>

                <div class="event-card">
                    <div class="event-header">
                        <h3>संत तुकाराम जयंती</h3>
                        <p>10 एप्रिल 2023</p>
                    </div>
                    <div class="event-body">
                        <p>संत तुकाराम महाराज यांच्या जयंतीनिमित्त विशेष कार्यक्रमाचे आयोजन देहू येथे केले जाते.</p>
                        <p><i class="fas fa-map-marker-alt"></i> देहू, पुणे</p>
                    </div>
                    <div class="event-footer">
                        <a href="community/events.html" class="btn">अधिक माहिती</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>वारकरी संप्रदाय</h3>
                <p>विठ्ठल भक्तांचा हा पवित्र संप्रदाय महाराष्ट्राच्या मानसिकतेत रुजलेला आहे. भक्ती, एकात्मता आणि समानतेचा संदेश देणारा हा संप्रदाय.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="footer-section">
                <h3>दुवे</h3>
                <ul class="footer-links">
                    <li><a href="home.html">होम</a></li>
                    <li><a href="prayers.html">प्रार्थना</a></li>
                    <li><a href="temples.html">मंदिर</a></li>
                    <li><a href="festivals.html">उत्सव</a></li>
                    <li><a href="puja.html">पूजा</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>संसाधने</h3>
                <ul class="footer-links">
                    <li><a href="about/history.html">इतिहास</a></li>
                    <li><a href="saints/index.html">संत चरित्र</a></li>
                    <li><a href="resources/books.html">पुस्तके</a></li>
                    <li><a href="resources/wari-guide.html">वारी मार्गदर्शक</a></li>
                    <li><a href="community/dindi.html">डिंडी नोंदणी</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>संपर्क</h3>
                <p><i class="fas fa-map-marker-alt"></i> पंढरपूर, सोलापूर, महाराष्ट्र</p>
                <p><i class="fas fa-phone"></i> +91 1234567890</p>
                <p><i class="fas fa-envelope"></i> info@warkari.com</p>
            </div>
        </div>

        <div class="copyright">
            <p>&copy; 2023 वारकरी संप्रदाय. सर्व हक्क राखीव.</p>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
        const mainMenu = document.querySelector('.main-menu');

        mobileMenuBtn.addEventListener('click', () => {
            mainMenu.classList.toggle('active');
        });

        // Dropdown toggle for mobile
        const dropdowns = document.querySelectorAll('.dropdown');

        dropdowns.forEach(dropdown => {
            dropdown.addEventListener('click', () => {
                dropdown.classList.toggle('active');
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();

                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>
