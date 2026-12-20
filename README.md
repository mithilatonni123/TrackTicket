
# 🚆 TrackTicket – Online Train Ticket Management System

**TrackTicket** is a web-based train ticket management system developed using **PHP and MySQL**. It allows passengers to search for trains, book tickets, complete simulated payments, and download QR-coded PDF tickets. It also provides a dedicated admin panel for managing trains, classes, announcements, and passenger feedback.

---

## 📌 Table of Contents

- [✨ Features](#-features)
- [🛠️ Tech Stack](#️-tech-stack)
- [📁 Project Structure](#-project-structure)
- [⚙️ Installation and Setup](#️-installation-and-setup)
- [🚀 Usage](#-usage)
- [🗄️ Database Structure](#️-database-structure)
- [⚠️ Limitations](#️-limitations)
- [🔮 Future Improvements](#-future-improvements)
- [👩‍💻 Author](#-author)
- [📄 License](#-license)

---

## ✨ Features

### 👤 Passenger Module

- 📝 Passenger registration and login
- 🔐 Secure session-based authentication
- 🚆 Search trains by route and class
- 🎫 Book tickets with travel date and passenger count
- 💺 Seat capacity validation
- 💳 Simulated ticket payment
- 📱 QR code generation for tickets
- 📄 Download QR-coded PDF tickets
- ❌ Cancel ticket bookings
- ⭐ Submit passenger feedback
- 📢 View travel announcements

### 🛠️ Admin Module

- 🔐 Admin registration and login
- 📊 Dashboard with an overview of the system
- 🚆 Add, update, and manage trains
- 💺 Manage available classes
- 🔗 Manage train-class relationships and fares
- 📢 Create and manage announcements
- 💬 View passenger feedback

---

## 🛠️ Tech Stack

| Category | Technologies |
|---|---|
| Backend | PHP |
| Database | MySQL |
| Frontend | HTML, CSS |
| PDF Generation | FPDF |
| QR Code Generation | PHP QR Code |
| Local Development | XAMPP (Apache & MySQL) |
| Database Management | phpMyAdmin |
| Version Control | Git & GitHub |

---

## 📁 Project Structure

```text
TrackTicket/
│
├── admin/                       # Admin panel
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── dashboard.php
│   ├── manage_trains.php
│   ├── manage_classes.php
│   ├── manage_train_classes.php
│   ├── manage_announcements.php
│   └── view_feedbacks.php
│
├── users/                       # Passenger module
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
│   │
│   ├── fpdf/                    # PDF generation library
│   └── phpqrcode/               # QR code library
│
├── includes/                    # Shared configuration files
│   ├── db.php                   # Database connection
│   └── navbar.php               # Navigation component
│
├── index.php                    # Homepage and train search
├── ottms_db.sql                 # Database schema
└── README.md                    # Project documentation
```

---

## ⚙️ Installation and Setup

Follow these steps to run TrackTicket on your local machine.

### 1. Prerequisites

Install the following:

- [XAMPP](https://www.apachefriends.org/) – Apache, MySQL, and PHP
- [Git](https://git-scm.com/) – For cloning the repository
- A web browser

### 2. Clone the Repository

Open Git Bash or your terminal and navigate to the XAMPP `htdocs` directory.

```bash
cd C:/xampp/htdocs
```

Clone the repository:

```bash
git clone https://github.com/mithilatonni123/TrackTicket.git
```

### 3. Start XAMPP

1. Open the XAMPP Control Panel.
2. Start **Apache**.
3. Start **MySQL**.

### 4. Create and Import the Database

1. Open phpMyAdmin:

   `http://localhost/phpmyadmin`

2. Create a database named:

   `ottms_db`

3. Select the database.
4. Import the `ottms_db.sql` file from the project directory.

### 5. Configure the Database Connection

Open:

`includes/db.php`

Configure your MySQL connection:

```php
$conn = new mysqli("localhost", "root", "", "ottms_db");
```

Update the database username and password if your local MySQL configuration is different.



### 🛠️ Admin Workflow

1. Navigate to `/admin/register.php`.
2. Create an admin account.
3. Log in through `/admin/login.php`.
4. Access the admin dashboard.
5. Add trains and available classes.
6. Configure train-class relationships and fares.
7. Publish announcements.
8. Review passenger feedback.

**Note:** The provided SQL file does not contain sample train records. Admins must add trains and their associated classes before passengers can make bookings.

### 👤 Passenger Workflow

1. Register through `/users/register.php`.
2. Log in to your passenger account.
3. Search for available trains.
4. Select a train, travel date, and class.
5. Enter the number of passengers.
6. Complete the simulated payment.
7. Generate and download the QR-coded PDF ticket.
8. View or cancel bookings when applicable.
9. Submit feedback.

---

## 🗄️ Database Structure

TrackTicket uses a MySQL database named `ottms_db`.

| Table Name | Description |
|---|---|
| `users` | Stores passenger account information |
| `admins` | Stores administrator account information |
| `trains` | Stores train details and information |
| `train_classes` | Stores train-class associations and fares |
| `bookings` | Stores passenger ticket bookings |
| `announcements` | Stores admin announcements |
| `feedbacks` | Stores passenger feedback |

---



- 




