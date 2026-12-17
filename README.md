# e-Seva – Cop Friendly

A web-based e-Seva platform designed to simplify communication between citizens and police departments by providing an online system for submitting and managing complaints.

## About the Project

e-Seva – Cop Friendly is a PHP and MySQL-based web application that helps citizens submit complaints online and enables administrators to manage complaint records through a dedicated dashboard.

The project aims to make the complaint submission process more accessible, organized, and convenient.

## Features

- **User Registration:** Allows users to create an account.
- **Secure Login:** Password-based authentication with OTP email verification.
- **Complaint Submission:** Enables registered users to submit complaints online.
- **User Dashboard:** Provides an interface for users to access the application.
- **Admin Login:** Separate authentication for administrators.
- **Admin Dashboard:** Allows administrators to view and manage complaint records.
- **Database Integration:** Stores user and complaint information using MySQL.

## Tech Stack

| Category | Technologies |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Development Environment | XAMPP |
| Email Integration | PHPMailer |

##  Project Structure

```text
e-seva-cop-friendly/
│
├── index.html
├── login.html
├── login.php
├── register.php
├── dashboard.php
├── admin_login.php
├── admin_check.php
├── admin_dashboard.php
├── submit_complaint.php
├── verify_otp.php
├── db.php
├── eseva.sql
├── assets/
├── uploads/
└── README.md
```

*The structure above is representative; your repository may contain additional files and folders.*

## How to Run Locally

1. Install [XAMPP](https://www.apachefriends.org/).
2. Clone this repository:

   ```bash
   git clone https://github.com/Pavithra-67/e-seva-cop-friendly.git
   ```

3. Move the project folder into the XAMPP `htdocs` directory.
4. Start Apache and MySQL from the XAMPP Control Panel.
5. Open phpMyAdmin:

   `http://localhost/phpmyadmin`

6. Create a database named `eseva`.
7. Import the `eseva.sql` file into the database.
8. Configure the database connection in `db.php`.
9. Configure email settings in `mail_config.php` using authorized SMTP credentials.
10. Open the application:

   `http://localhost/eseva_cop_friendly/`

   Replace the folder name in the URL with your actual project folder name.

## Security Notes

- Never commit email passwords, app passwords, or other sensitive credentials.
- Keep configuration files containing secrets out of public repositories.
- Use secure password hashing for user and administrator passwords.
- Configure your own authorized SMTP credentials before enabling OTP email verification.

## Project Objective

To provide a simple digital platform that improves accessibility to complaint submission and helps organize communication between citizens and police administration.

## Contributors

- **Pavithra Sankari** — [GitHub](https://github.com/Pavithra-67) | [LinkedIn](https://www.linkedin.com/in/pavithra-sankari-e/)
- **Praveen Kumar** — [GitHub](https://github.com/praveenk3139)

---

*Collaboratively developed as a web development project using PHP and MySQL.*
