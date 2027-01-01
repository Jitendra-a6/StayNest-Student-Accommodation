# StayNest – Student Accommodation Website

## 1. Project Overview

StayNest is a responsive student accommodation website
designed to help students find suitable accommodation
near their educational institutions.

Students can explore properties, apply filters, view
property details, shortlist properties and manage
their profiles.

## 2. Project Objectives

- Provide an easy-to-use accommodation platform.
- Display property information dynamically.
- Allow students to search and filter properties.
- Enable students to shortlist properties.
- Provide an admin panel to manage properties and students.
- Integrate React for a dynamic property listing interface.

## 3. Technologies Used

- HTML
- CSS
- Bootstrap
- JavaScript
- PHP
- MySQL
- AJAX / Fetch API
- React
- Node.js and Vite
- Git and GitHub

## 4. Main Features

### Student Module
- Student registration and login.
- View available accommodation.
- Search and filter properties.
- View property details and amenities.
- Shortlist and remove properties.
- Update student profile.
- Upload profile photo.
- Receive notifications.

### Admin Module
- Admin login and dashboard.
- Add, edit and delete properties.
- View registered students.
- View student interests.
- Manage notifications.
- View admin activity logs.

### React Integration
A React-based property listing interface fetches
property information from the PHP API.

It includes search, city, gender and budget filters,
loading indicators and responsive property cards.

### AJAX Integration
The website uses asynchronous requests to update
property listings without reloading the entire page.

## 5. Database Design

Database Name: staynest_db

Main tables:

- users
- properties
- amenities
- property_amenities
- interested_users
- admin_activity_logs
- notifications

The database uses relationships and foreign keys
to maintain data consistency.

## 6. Project Setup

1. Install XAMPP and start Apache and MySQL.
2. Place the project inside the htdocs folder.
3. Open phpMyAdmin.
4. Create a database named staynest_db.
5. Import database.sql.
6. Configure the database connection in config/db.php.
7. Open the website:

http://localhost/student-accommodation/

8. For the React development interface, open the
   react-app folder and run:

   npm.cmd install
   npm.cmd run dev

## 7. Project Repository

GitHub:
https://github.com/Jitendra-a6/StayNest-Student-Accommodation

## 8. Screenshots

The screenshots folder contains:

- listing.png
- property-details.png
- ajax-filter.png

## 9. Conclusion

StayNest provides a student-friendly platform for
finding and managing accommodation.

The project combines PHP, MySQL, JavaScript, AJAX
and React to create a responsive and dynamic
web application.