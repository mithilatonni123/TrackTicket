# 🚆 TrackTicket – Online Train Ticket Management System

TrackTicket is a web-based Online Train Ticket Management System built with PHP and MySQL. It allows passengers to search trains, book tickets, make QR-based payments, and download PDF tickets, while giving administrators full control over trains, classes, announcements, and user feedback

## ✨ Features
👤 Passenger
Register, log in, and log out
Search trains by route and class
Book tickets with date, seat-count, and capacity validation
Simulated payment with a QR code
Download the ticket as a PDF
Cancel a booking
Submit feedback
View announcements

### Admin
-Secure admin registration and login
-Dashboard overview
-Manage trains
-Manage classes and train classes
-Post and manage announcements
-View passenger feedback
    - Secure admin login
    - Dashboard overvie
    - Manage trains and train classes
    - Post announcements
    
    - View passenger feedback

## 🛠️ Tech Stack
Layer	      Technology
Backend	       PHP
Database	     MySQL
Frontend	    HTML, CSS
PDF tickets	   FPDF
QR codes	     PHP QR Code
Local server	XAMPP (Apache + MySQL)


## 📁 Project Structure

TrackTicket/
├── index.php            # Public train listing and search
├── admin/               # Admin panel
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── dashboard.php
│   ├── manage_trains.php
│   ├── manage_classes.php
│   ├── manage_train_classes.php
│   ├── manage_announcements.php
│   └── view_feedbacks.php
├── users/               # Passenger pages
│   ├── register.php
│   ├── login.php
│   ├── dashboard.php
│   ├── search.php
│   ├── book.php
│   ├── payment.php
│   ├── ticket.php
│   ├── download_ticket.php
│   ├── cancel_ticket.php
│   ├── feedback.php
│   ├── fpdf/            # PDF library
│   └── phpqrcode/       # QR code library
├── includes/            # Database connection and navbar
│   ├── db.php
│   └── navbar.php
└── ottms_db.sql         # Database schema

## ⚙️ Installation

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Clone the repository into `htdocs`:
   ```bash
   git clone https://github.com/<your-username>/TrackTicket.git
   ```
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), create a database named `ottms_db`, and import `ottms_db.sql`.
4. Enable the GD extension: in `php.ini`, set `extension=gd`, then restart Apache.
5. Check the database settings in `includes/db.php` (default: host `localhost`, user `root`, empty password).
6. Add some trains and train classes through the admin panel, because the SQL file does not include sample trains.
7. Open `http://localhost/TrackTicket/index.php` in your browser.

`



