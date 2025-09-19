# वारकरी संप्रदाय Website

A responsive website for the Varkari Sampradaya community with PHP integration.

## Features

- Responsive design for all devices
- Dynamic content loading from JSON data
- Navigation with dropdown menus
- Hero section with call-to-action
- Featured content cards
- Upcoming events section
- Footer with quick links

## Setup Instructions

### Option 1: Using Local PHP Server (No Database)

1. Extract all files to a folder on your computer
2. Make sure you have PHP installed
3. Open terminal/command prompt and navigate to the project folder
4. Run: `php -S localhost:8000`
5. Open your browser and go to: `http://localhost:8000`

### Option 2: Using XAMPP/WAMP (With Database)

1. Install XAMPP or WAMP on your computer
2. Start Apache and MySQL services
3. Extract all files to the `htdocs` folder (for XAMPP: `C:\xampp\htdocs\varkari-website`)
4. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
5. Create a new database named `varkari_sampradaya`
6. Import the `db.sql` file to set up the database structure and sample data
7. Open your browser and go to: `http://localhost/varkari-website`

### Option 3: Using Live Server

If you're using VS Code with the Live Server extension:
1. Extract all files to a folder
2. Open the folder in VS Code
3. Right-click on `index.php` and select "Open with Live Server"

## File Structure

- `index.php` - Main website page with PHP integration
- `config.php` - Configuration and database connection settings
- `styles.css` - All styling for the website
- `db.sql` - Database structure and sample data
- `README.md` - This file

## Customization

1. To modify content, edit the JSON data in `index.php`
2. To change styling, edit `styles.css`
3. To modify database structure, edit `db.sql`

## Technologies Used

- HTML5
- CSS3 (with Flexbox and Grid)
- PHP
- MySQL (optional)
- Font Awesome Icons
- Google Fonts (Hind Kolhapur)