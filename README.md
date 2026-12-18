# 🎬 Theater Management System

A web-based Theater Management System developed using PHP, MySQL, HTML, CSS, and JavaScript. The application provides a platform for customers to explore movies, view details, select seats, and book tickets, while administrators can manage movie information.

## 📌 Project Overview

The Theater Management System is designed to simplify movie ticket booking and theater management through a web-based application.

It provides separate functionalities for customers and administrators. Customers can register, log in, browse available movies, view movie details, select seats, and manage their bookings. Administrators can manage movie information through the administration module.

The project uses PHP for server-side processing and MySQL for database management.

## 🎯 Project Objectives

- Develop an online movie ticket booking platform.
- Simplify the movie browsing and booking process.
- Provide customer registration and authentication.
- Allow customers to select seats for movie shows.
- Maintain booking history.
- Provide administrative functionality for movie management.
- Store application information using a MySQL database.

## 🚀 Features

### 👤 Customer Module

- User registration and login.
- Browse available movies.
- View movie details.
- Select seats for booking.
- Book movie tickets.
- View booking history.
- Logout functionality.

### ⚙️ Admin Module

- Administrator access.
- Add and manage movie information.
- Manage movie-related details.

### 🎟️ Booking Module

- Movie selection.
- Seat selection.
- Ticket booking.
- Booking history management.

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| HTML | Webpage structure |
| CSS | Styling and layout |
| JavaScript | Client-side interactions |
| PHP | Backend development |
| MySQL | Database management |
| XAMPP | Local development server |
| phpMyAdmin | Database administration |

## 📸 Application Screenshots

Screenshots of the application are included below.

### 1. Home Page
![Home Page](screenshots/homepage.png)

### 2. Login Page
![Login Page](screenshots/login.png)

### 3. Registration Page
![Registration Page](screenshots/register.png)

### 4. Movie Details Page
![Movie Details](screenshots/movie-details.png)

### 5. Seat Selection Page
![Seat Selection](screenshots/seat-selection.png)

### 6. Booking Page
![Booking Page](screenshots/booking.png)

### 7. Booking History
![Booking History](screenshots/booking-history.png)

### 8. Admin Movie Management
![Admin Movie Management](screenshots/admin.png)

## 💻 Installation and Setup

### Prerequisites

- XAMPP
- PHP
- MySQL
- Web browser

### Step 1: Clone the Repository

```bash
git clone https://github.com/sana2006-dotcom/Theater-Management-System.git
```

### Step 2: Move the Project

Copy the project folder into the XAMPP `htdocs` directory.

```text
C:\xampp\htdocs\theaterproject
```

### Step 3: Start XAMPP

Open XAMPP Control Panel and start:

- Apache
- MySQL

### Step 4: Configure the Database

1. Open phpMyAdmin.
2. Create the database required by the application.
3. Import the project's SQL database file.
4. Update the database connection settings in the project's configuration file.

### Step 5: Run the Application

Open your browser and visit:

```text
http://localhost/theaterproject/
```

## 📂 Project Structure

```text
Theater-Management-System/
│
├── assets/
├── config/
├── images
├── includes/
├── uploads/
│
├── admin_add_movie.php
├── booking.php
├── booking_history.php
├── index.php
├── login.php
├── logout.php
├── movie_details.php
├── register.php
├── seat_selection.php
│
└── README.md

🔮 Future Enhancements

Online payment gateway integration.

Email confirmation for ticket bookings.

Advanced search and movie filtering.

Improved admin dashboard.

Movie reviews and ratings.

Enhanced responsive user interface.

Real-time seat availability updates.

👨‍💻 Author

**Sana Badager**

Computer Science Student | Aspiring AI Engineer

📜 Project Information

This project was developed as an academic project to gain practical experience in web development, backend programming, database management, and application development.

