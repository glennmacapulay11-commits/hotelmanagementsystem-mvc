# Hotel Management System (PHP MVC)

A room reservation CRUD web application built with plain PHP (PDO), MySQL, HTML, CSS, and Bootstrap 5 following the MVC architecture.

## Features
- Custom front-controller router (`public/index.php` + `App.php`)
- Shared PDO database connection (`Database.php`) with prepared statements
- Full CRUD operations (`Create`, `Read`, `Update`, `Delete`) with Post/Redirect/Get
- Server-side validation and HTML output escaping

## Setup on XAMPP
1. Place the `hotel-mvc` folder inside `C:\xampp\htdocs\hotel-mvc`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open `http://localhost/phpmyadmin`, create `hotel_db`, and import `hotel_db.sql`.
4. Open `http://localhost/hotel-mvc/public/bookings`.