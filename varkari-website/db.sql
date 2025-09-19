-- Create database
CREATE DATABASE IF NOT EXISTS varkari_sampradaya;
USE varkari_sampradaya;

-- Navigation table
CREATE TABLE IF NOT EXISTS navigation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    text VARCHAR(255) NOT NULL,
    icon VARCHAR(50) NOT NULL,
    link VARCHAR(255) NOT NULL,
    parent_id INT DEFAULT NULL,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Hero content table
CREATE TABLE IF NOT EXISTS hero_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title TEXT NOT NULL,
    description TEXT NOT NULL,
    button_text VARCHAR(255) NOT NULL,
    button_link VARCHAR(255) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Featured content table
CREATE TABLE IF NOT EXISTS featured_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    button_text VARCHAR(255) NOT NULL,
    button_link VARCHAR(255) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    is_active BOOLEAN DEFAULT true,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Events table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(255) NOT NULL,
    button_text VARCHAR(255) NOT NULL,
    button_link VARCHAR(255) NOT NULL,
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample navigation data
INSERT INTO navigation (text, icon, link, parent_id, sort_order) VALUES
('होम', 'fas fa-home', 'home.html', NULL, 1),
('प्रार्थना', 'fas fa-hands-praying', 'prayers.html', NULL, 2),
('मंदिर', 'fas fa-temple-hindu', 'temples.html', NULL, 3),
('उत्सव', 'fas fa-music', 'festivals.html', NULL, 4),
('पूजा', 'fas fa-pray', 'puja.html', NULL, 5),
('समुदाय', 'fas fa-users', 'community.html', NULL, 6),
('संसाधने', 'fas fa-book', '#', NULL, 7),
('संपर्क', 'fas fa-envelope', 'contact.html', NULL, 8),
('दैनंदिन विधी', '', 'prayers/daily.html', 2, 1),
('अभंग गीते', '', 'prayers/abhangs.html', 2, 2),
('वारी भजने', '', 'prayers/wari.html', 2, 3),
('पूजा वेळापत्रक', '', 'temples/schedule.html', 3, 1),
('दान', '', 'temples/donation.html', 3, 2),
('स्वयंसेवक', '', 'temples/volunteer.html', 3, 3),
('पंढरपूर मंदिर', '', 'temples/pandharpur.html', 3, 4),
('देहू मंदिर', '', 'temples/dehu.html', 3, 5),
('आळंदी मंदिर', '', 'temples/alandi.html', 3, 6),
('शिर्डी मंदिर', '', 'temples/shirdi.html', 3, 7),
('दैनंदिन पूजा', '', 'puja/daily.html', 5, 1),
('संस्कार', '', 'puja/samskara.html', 5, 2),
('व्रते', '', 'puja/vrat.html', 5, 3),
('सर्व कार्यक्रम', '', 'community/events.html', 6, 1),
('डिंडी नोंदणी', '', 'community/dindi.html', 6, 2),
('इतिहास', '', 'about/history.html', 7, 1),
('संत चरित्र', '', 'saints/index.html', 7, 2),
('पुस्तके', '', 'resources/books.html', 7, 3),
('वारी मार्गदर्शक', '', 'resources/wari-guide.html', 7, 4);

-- Insert sample hero content
INSERT INTO hero_content (title, description, button_text, button_link, image_url) VALUES
('वारकरी संप्रदायात आपले स्वागत आहे', 'विठ्ठल भक्तांचा हा पवित्र संप्रदाय महाराष्ट्राच्या मानसिकतेत रुजलेला आहे. संत ज्ञानेश्वर, संत नामदेव, संत एकनाथ, संत तुकाराम या संतांच्या मार्गदर्शनाखाली वारकरी पंथ विकसित झाला.', 'अधिक जाणून घ्या', 'about/history.html', 'https://images.unsplash.com/photo-1603034203013-57a375c1ab19?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80');

-- Insert sample featured content
INSERT INTO featured_content (title, description, button_text, button_link, image_url, sort_order) VALUES
('अभंग गीते', 'संत तुकाराम, संत ज्ञानेश्वर यांची अभंग गीते ऐका व वाचा. भक्तीभावाने ओतप्रोत भरलेली ही गीते आपल्या आध्यात्मिक प्रवासास मदत करतील.', 'अभंग ऐका', 'prayers/abhangs.html', 'https://images.unsplash.com/photo-1604644401890-0bd678c83788?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80', 1),
('पंढरपूर वारी', 'आषाढी एकादशीच्या निमित्ताने पंढरपूरला जाणारी वारी हा वारकरी संप्रदायाचा सर्वात महत्त्वाचा उत्सव. वारीची माहिती, मार्गदर्शक तसेच नोंदणी करा.', 'वारी मार्गदर्शक', 'resources/wari-guide.html', 'https://images.unsplash.com/photo-1589998059171-988d887df646?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80', 2),
('संत चरित्र', 'वारकरी संतांचे जीवनचरित्र जाणून घ्या. संत ज्ञानेश्वर, संत तुकाराम, संत एकनाथ, संत नामदेव या संतांचे जीवन व तत्त्वज्ञान याबद्दल अधिक वाचा.', 'संत चरित्र', 'saints/index.html', 'https://images.unsplash.com/photo-1622119347153-3a7d2d1b3d3e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80', 3);

-- Insert sample events
INSERT INTO events (title, event_date, description, location, button_text, button_link) VALUES
('आषाढी एकादशी', '2023-06-20', 'पंढरपूर येथे विठ्ठल रुक्मिणीच्या दर्शनासाठी लाखो भाविक जमतात. या दिवशी वारी पंढरपूरला पोहोचते.', 'पंढरपूर, सोलापूर', 'अधिक माहिती', 'festivals.html'),
('कार्तिकी एकादशी', '2023-11-15', 'दुसरी महत्त्वाची एकादशी. या दिवशी पंढरपूरला भाविकांची गर्दी असते.', 'पंढरपूर, सोलापूर', 'अधिक माहिती', 'festivals.html'),
('संत तुकाराम जयंती', '2023-04-10', 'संत तुकाराम महाराज यांच्या जयंतीनिमित्त विशेष कार्यक्रमाचे आयोजन देहू येथे केले जाते.', 'देहू, पुणे', 'अधिक माहिती', 'community/events.html');