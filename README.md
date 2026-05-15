# Task 5 - Final Project and Certification

## Internship Program
ApexPlanet Software Pvt. Ltd. - 45 Days Web Development Internship

## Project Overview
A fully functional and secure blog web application built using PHP and MySQL
combining all features from Tasks 1 to 4.

## Features
- User Registration with password hashing and form validation
- User Login with session management
- Role Based Access Control (Admin and Editor)
- Create, Read, Update and Delete blog posts
- Search posts by title or content
- Pagination to display limited posts per page
- Responsive design using Bootstrap 5
- PDO Prepared Statements to prevent SQL injection
- XSS prevention using htmlspecialchars()
- Delete confirmation popup
- Role badge display for logged in user

## User Roles
- Admin - Can Add, Edit and Delete posts
- Editor - Can only view posts

## Technologies Used
- PHP
- MySQL
- PDO
- HTML
- CSS
- Bootstrap 5

## Database
- Database Name: blog
- Tables: posts, users (with role column)

## Files
- db.php - Secure database connection using PDO
- index.php - View all posts with search and pagination
- register.php - User registration with validation
- login.php - User login with validation
- create.php - Add new post (admin only)
- edit.php - Edit existing post (admin only)
- delete.php - Delete post (admin only)
- logout.php - Logout user
- README.md - Project documentation

## How to Run
1. Install XAMPP
2. Start Apache and MySQL
3. Create database named blog
4. Create posts and users tables
5. Add role column to users table
6. Open http://localhost/apexplanet-task5/login.php

## Security Measures
- PDO Prepared Statements
- Password Hashing
- Form Validation
- XSS Prevention
- Role Based Access Control
- Session Management