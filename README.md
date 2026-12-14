# CSAMZ Student Management System

A PHP and MySQL web application for managing student records at Collegio Santo Antonio Maria Zaccaria TSS.

## Features

- Register students (Create)
- View all students, newest first (Read)
- Search by registration number, full name, or trade
- Edit student information (Update)
- Delete student records with a confirmation prompt (Delete)
- Duplicate registration number and email checks
- Green success alerts and friendly error messages
- Responsive CSS3 interface
- PDO prepared statements, output escaping, and CSRF protection

## Technologies

- PHP 8+
- MySQL
- PDO
- HTML5
- CSS3
- Git and GitHub

## Requirements

- XAMPP (Apache and MySQL)
- PHP with PDO MySQL enabled
- A web browser

## Installation on XAMPP

1. Copy the `csamz-student-system` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql` using the Import tab, or open it in the SQL tab and run it.
5. Check the database username and password in `db.php`. The default XAMPP settings are username `root` and an empty password.
6. Open `http://localhost/csamz-student-system/`.

## Database

Database: `csamz_tss_db`

Table: `students`

| Column | Type | Rules |
|---|---|---|
| id | INT | Primary key, auto increment |
| reg_number | VARCHAR(20) | Not null, unique |
| full_name | VARCHAR(100) | Not null |
| email | VARCHAR(100) | Not null, unique |
| trade | VARCHAR(100) | Not null |
| created_at | TIMESTAMP | Defaults to current timestamp |

## Project structure

```text
csamz-student-system/
├── assets/
│   └── style.css
├── database.sql
├── db.php
├── functions.php
├── index.php
├── create.php
├── edit.php
├── update.php
├── delete.php
└── README.md
```

## Team collaboration

Update the names and GitHub usernames below before submission.

### Student A
- Name: ADD STUDENT A NAME
- GitHub username: ADD STUDENT A USERNAME
- Responsibility: Create and Read (registration form and student list)

### Student B
- Name: ADD STUDENT B NAME
- GitHub username: ADD STUDENT B USERNAME
- Responsibility: Search, Edit and Delete

## GitHub workflow

- Student A creates the public repository `csamz-student-system`.
- Student A invites Student B as a collaborator.
- Student A works on `feature-create-read`.
- Student B works on `feature-crud`.
- Both students push their branches and open pull requests.
- Review and merge both pull requests into `main`.

## Security and validation

- Database operations use PDO prepared statements.
- Student values are escaped with `htmlspecialchars()` before display.
- Required fields and email format are validated.
- Database unique constraints prevent duplicate registration numbers and emails.
- Create, update, and delete requests use a session CSRF token.
- Delete is performed using POST, not a URL link.

## Notes

This is a classroom practical project. It does not include user login or role-based access control. Do not expose a publicly hosted copy containing real student personal information without adding appropriate authentication and access controls.
