<?php
// Database configuration
$host = 'localhost';
$dbname = 'bk1';
$username = 'root';
$password = '';

// Create connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

session_start();

// Handle user registration
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $password]);
        $_SESSION['message'] = "Registration successful! Please login.";
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    } catch(PDOException $e) {
        $error = "Email already exists!";
    }
}

// Handle user login
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Handle post creation
if (isset($_POST['post']) && isset($_SESSION['user_id'])) {
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];
    
    // Handle image upload
    $image_path = null;
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $target_file;
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO posts (user_id, content, image_path) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $content, $image_path]);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Fetch all posts for feed
$posts = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("
        SELECT posts.*, users.name 
        FROM posts 
        JOIN users ON posts.user_id = users.id 
        ORDER BY posts.created_at DESC
    ");
    $stmt->execute();
    $posts = $stmt->fetchAll();
}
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
        
        /* Auth Forms */
        .auth-container {
            max-width: 500px;
            margin: 2rem auto;
            padding: 2rem;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .auth-container h2 {
            color: var(--primary);
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        
        .form-group input {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        
        .error {
            color: red;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .success {
            color: green;
            margin-bottom: 1rem;
            text-align: center;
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
            cursor: pointer;
        }
        
        .btn:hover {
            background-color: transparent;
            color: var(--accent);
        }
        
        /* Post Form */
        .post-form {
            margin-bottom: 2rem;
        }
        
        .post-form textarea {
            width: 100%;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            resize: vertical;
            min-height: 100px;
            margin-bottom: 1rem;
            font-family: inherit;
        }
        
        .post-form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .file-upload {
            position: relative;
        }
        
        .file-upload input {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .file-upload-label {
            display: inline-block;
            padding: 0.5rem 1rem;
            background-color: #f0f0f0;
            border-radius: 5px;
            cursor: pointer;
        }
        
        /* Posts Feed */
        .posts-feed {
            display: grid;
            gap: 1.5rem;
        }
        
        .post {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .post-header {
            padding: 1rem;
            background-color: #f9f9f9;
            display: flex;
            align-items: center;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-weight: bold;
        }
        
        .post-user {
            font-weight: 600;
        }
        
        .post-time {
            font-size: 0.8rem;
            color: #777;
            margin-left: auto;
        }
        
        .post-content {
            padding: 1rem;
        }
        
        .post-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
        }
        
        .post-actions {
            padding: 0.5rem 1rem;
            border-top: 1px solid #e0e0e0;
            display: flex;
            gap: 1rem;
        }
        
        .post-action {
            color: #777;
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .post-action:hover {
            color: var(--primary);
        }
        
        /* Features */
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
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="?logout=true"><i class="fas fa-sign-out-alt"></i> लॉगआउट</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <!-- Show login/register forms if not logged in -->
            <div class="auth-container">
                <h2>लॉगिन</h2>
                <?php if (isset($error)): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="success"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="email">ईमेल</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="password">पासवर्ड</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit" name="login" class="btn">लॉगिन</button>
                </form>
            </div>
            
            <div class="auth-container">
                <h2>नवीन खाते तयार करा</h2>
                <form method="POST">
                    <div class="form-group">
                        <label for="name">नाव</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="reg_email">ईमेल</label>
                        <input type="email" id="reg_email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="reg_password">पासवर्ड</label>
                        <input type="password" id="reg_password" name="password" required>
                    </div>
                    <button type="submit" name="register" class="btn">नोंदणी करा</button>
                </form>
            </div>
        <?php else: ?>
            <!-- Show user dashboard if logged in -->
            <section class="hero">
                <h1>वारकरी संप्रदायात आपले स्वागत आहे, <?php echo $_SESSION['user_name']; ?>!</h1>
                <p>विठ्ठल भक्तांचा हा पवित्र संप्रदाय महाराष्ट्राच्या मानसिकतेत रुजलेला आहे. संत ज्ञानेश्वर, संत नामदेव, संत एकनाथ, संत तुकाराम या संतांच्या मार्गदर्शनाखाली वारकरी पंथ विकसित झाला.</p>
            </section>
            
            <section>
                <h2>तुमचे विचार शेअर करा</h2>
                <form class="post-form" method="POST" enctype="multipart/form-data">
                    <textarea name="content" placeholder="तुमचे विचार इथे लिहा..." required></textarea>
                    <div class="post-form-actions">
                        <div class="file-upload">
                            <label class="file-upload-label">
                                <i class="fas fa-image"></i> प्रतिमा निवडा
                                <input type="file" name="image" accept="image/*">
                            </label>
                        </div>
                        <button type="submit" name="post" class="btn">पोस्ट करा</button>
                    </div>
                </form>
                
                <h2>समुदाय फीड</h2>
                <div class="posts-feed">
                    <?php if (count($posts) > 0): ?>
                        <?php foreach ($posts as $post): ?>
                            <div class="post">
                                <div class="post-header">
                                    <div class="user-avatar"><?php echo strtoupper(substr($post['name'], 0, 1)); ?></div>
                                    <div class="post-user"><?php echo $post['name']; ?></div>
                                    <div class="post-time"><?php echo date('d M Y, h:i A', strtotime($post['created_at'])); ?></div>
                                </div>
                                <div class="post-content">
                                    <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                                    <?php if ($post['image_path']): ?>
                                        <img src="<?php echo $post['image_path']; ?>" alt="Post image" class="post-image">
                                    <?php endif; ?>
                                </div>
                                <div class="post-actions">
                                    <div class="post-action"><i class="fas fa-heart"></i> आवड</div>
                                    <div class="post-action"><i class="fas fa-comment"></i> प्रतिक्रिया</div>
                                    <div class="post-action"><i class="fas fa-share"></i> शेअर</div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>अजण कोणत्याही पोस्ट उपलब्ध नाहीत. पहिले पोस्ट तयार करा!</p>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>
        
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