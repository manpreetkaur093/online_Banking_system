# Online Banking System

## Project Description

The **Online Banking System** is a web-based application developed using **PHP, MySQL, HTML, CSS, and Bootstrap**.
This project allows users to create bank accounts, manage their balance, and perform banking operations online.
It also includes an **Admin panel** to manage the system.

This project is designed for learning purposes and demonstrates how basic banking operations can be implemented using web technologies.

---

## Features

### User Features

* User Registration
* User Login
* View Dashboard
* Check Account Balance
* Deposit Money
* Withdraw Money
* Transfer Money to Another Account
* View Transaction History
* Logout

### Admin Features

* Admin Registration
* Admin Login
* Admin Dashboard
* View All Users
* Monitor Transactions

---

## Technologies Used

* PHP
* MySQL
* HTML5
* CSS3
* Bootstrap
* XAMPP (Apache & MySQL)

---

## Project Structure

```
banking_system
│
├── index.php
├── login.php
├── register.php
├── logout.php
│
├── config
│   └── db.php
│
├── user
│   ├── dashboard.php
│   ├── deposit.php
│   ├── withdraw.php
│   ├── transfer.php
│   └── transactions.php
│
└── admin
    └── dashboard.php
```

---

## Database Setup

1. Open phpMyAdmin
2. Create a database named:

```
banking_system
```

3. Import the SQL file or create the required tables (`users`, `admin`, `transactions`).

---

## Installation Steps

1. Install XAMPP
2. Start **Apache** and **MySQL**
3. Copy the project folder into:

```
htdocs/
```

4. Open your browser and go to:

```
http://localhost/banking_system
```

---

## Future Improvements

* Password encryption
* Email verification
* Transaction notifications
* Responsive UI improvements
* Mobile-friendly interface

---

## Author

Developed by MANPREET KAUR

---

## License

This project is for educational purposes only.
