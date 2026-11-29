# LibraryHub-
library-management-system

# Library Management System

A library management system with a **PHP + MySQL web app** and a **Java console version**. Both use the same `library_db` database.

## Features
- Add books and members
- Search books by title or author
- Issue books to members (5-day loan period)
- Return books with automatic late fine (Rs. 10 per late day)
- Dashboard showing books on loan, available books, overdue count and member count
- Java console menu for adding books and members, viewing books, issuing and returning

## Tech Stack
- Java (JDBC)
- PHP (PDO, with transactions)
- MySQL / MariaDB
- HTML, CSS

## Project Structure
```
├── config.php          # DB settings and library rules
├── database.sql        # Database and table creation
├── index.php           # Dashboard
├── books.php           # Add and search books
├── members.php         # Add members
├── issue.php           # Issue a book
├── return.php          # Return a book
├── style.css
├── includes/           # Shared PHP helpers and layout
└── java/               # Java console version
```

## Setup

### Web App (PHP)
1. Install XAMPP (or any PHP + MySQL setup).
2. Copy the project folder into `htdocs/`.
3. Start Apache and MySQL from the XAMPP control panel.
4. Open phpMyAdmin and import `database.sql`.
5. Check the database settings in `config.php`. The XAMPP default is user `root` with no password.
6. Open `http://localhost/library-management-system/` in your browser.

### Java Console App
1. Import `database.sql` and make sure MySQL is running.
2. Download MySQL Connector/J and place the `.jar` file inside `java/`.
3. Check the username and password in `DBConnection.java`.
4. Compile and run from the `java/` folder:
   ```
   javac DBConnection.java LibraryApp.java
   java -cp ".;mysql-connector-j-x.x.x.jar" LibraryApp
   ```
   On Linux or macOS, use `:` instead of `;` in the classpath.

## Library Rules
- Loan period: 5 days
- Late fine: Rs. 10 per day
- A book can be issued only when it is available

## Known Limitations
- No login system yet
- Database password is empty, so this is for local use only
- Java version does not check whether the member exists before issuing a book
- Books cannot be edited or deleted yet
