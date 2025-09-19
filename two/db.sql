-- Create the database
CREATE DATABASE IF NOT EXISTS bhakti_app;

-- Use the newly created database
USE bhakti_app;

-- Create the users table
CREATE TABLE IF NOT EXISTS users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Create a table for posts
CREATE TABLE IF NOT EXISTS posts (
    id INT(11) NOT NULL AUTO_INCREMENT,
    user_id INT(11) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert some sample data into the users table
INSERT INTO users (name, email, password) VALUES
('Sant Dnyaneshwar', 'dnyaneshwar@bhakti.com', 'hashed_password_1'),
('Sant Tukaram', 'tukaram@bhakti.com', 'hashed_password_2'),
('Sant Eknath', 'eknath@bhakti.com', 'hashed_password_3');

-- Insert some sample data into the posts table
INSERT INTO posts (user_id, content) VALUES
(1, 'अमृतानुभव: जीवन आणि भक्तीचा अनुपम अनुभव.'),
(2, 'अभंग: भक्तीचा सोपा आणि सरळ मार्ग.'),
(3, 'भारुड: आध्यात्मिक विचारांना लोकांपर्यंत पोहोचवण्याचा मनोरंजक मार्ग.');
