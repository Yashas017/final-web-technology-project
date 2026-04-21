# Student Marketplace

Student Marketplace is a capstone-ready PHP and MySQL web application where students can register, log in, and post campus items for sale.

## Features

- Responsive multi-page design
- User registration and login
- Session management
- Cookie support for remembered email
- Product CRUD operations
- Image upload for product listings
- Search and category filtering
- Contact form with validation

## Project Structure

- `config/` - database and app configuration
- `includes/` - shared helpers and layout files
- `assets/` - CSS and JavaScript
- `uploads/` - uploaded product images
- `database.sql` - MySQL schema and sample data

## Local Setup

1. Install XAMPP, WAMP, or another PHP + MySQL stack.
2. Copy the `student-marketplace` folder into your web server root such as `htdocs`.
3. Create a MySQL database by importing `database.sql`.
4. Update database credentials in `config/config.php` if needed.
5. Start Apache and MySQL.
6. Open `http://localhost/student-marketplace/`.

## Demo Login

- Email: `demo@student.com`
- Password: `password`

## Suggested Viva Explanation

This project demonstrates:

- HTML and CSS for layout and responsive design
- JavaScript for client-side validation
- PHP for authentication, validation, sessions, cookies, and CRUD
- MySQL for storing users and products
- File upload handling for product images
