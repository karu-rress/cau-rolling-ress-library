# [CAU] Rolling Ress Library

This repository contains the project files for the **[50076] Digital Information Security Technology** course at Chung-Ang University in Spring 2023. The project is a web application for a library system, allowing users to browse, borrow, and manage books securely.


## Features
- User can browse the list of books stored in the database and borrow them.
- User registration and login functionality with passwords securely hashed using SHA-256.
- Logged-in users can borrow and return books.
- Advanced search functionality with AND/OR conditions.
- Admin account can manage book information and borrowing status.
  - Admin can switch between admin and user modes on the detailed page of each book.
- Displays a list of newly added books, showing the top 50% of books sorted by the latest additions.
- Users can return borrowed books in bulk through the My Page section.
- Detailed book pages display additional information using LEFT JOIN queries.
- Search functionality allows users to specify AND/OR search options using radio buttons.


## Course Information

| Field | Details |
|---|---|
| **Course Title** | **Digital Information Security Technology**<br>전자정보 보안기술 |
| **Institution** | Chung-Ang University |
| **Department** | Dept. of Industrial Security |
| **Semester** | Spring 2023 |
| **Grade** | A+ |


## Requirements
- PHP
- mysql, with account ID: `server`, password: `2023ABCD`

## Getting Started
1. Clone this repository
2. Run `runme.exe -i` to set up the `library` database and create an account.
3. Run the web server and navigate to `index.html` in your browser.


## Project Structure
```
.                 // runme.exe, index.html, library_db.sql, readme.md
├───account       // User account management pages
├───books         // Book related pages
├───db            // PHP scripts for database
├───htmls         // html code snippets
├───manage        // Pages for admin
├───resources     // Resources such as images
├───scripts       // TypeScript scripts
│   └───js        // JavaScript scripts compiled from TypeScript
└───styles        // CSS files
```

## Implementation Details
**Security Measures**
- By default, the `bind_param()` method is used for prepared statements. However, in cases where parameters are variable, such as in search environments, this function cannot be used.
- Therefore, in this project, TypeScript (JavaScript) and PHP are used to filter out special characters that could be used for SQL Injection on both the client and server sides.
- Unauthorized users attempting to access pages without permission will receive a 403 Error, blocking the connection.
- User information is managed using cookies on both the client and server sides.
- If an inappropriate ISBN is entered in the address bar, a 404 Error will be returned, blocking access.
