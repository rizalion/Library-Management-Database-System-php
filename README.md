# 📚 Library Management Database System (PHP & MySQL)

A **web-based library management system** built using **PHP, MySQL, HTML, and CSS**.  
It helps librarians efficiently manage books, members, and borrowing records while ensuring smooth operations and reduced manual work.


## 🚀 Features
- 📖 **Book Management**: Add, edit, delete, and view books  
- 👥 **Member Management**: Register, update, delete, and view members  
- 🔄 **Borrowing Management**: Issue, return, and track books  
- 🔐 **Secure Admin Login** with session handling  
- 📩 **Contact Form** with database storage  
- 🗂️ Full CRUD operations (Create, Read, Update, Delete)  

---

## 🧠 Database Design
The system uses a **normalized database (3NF)** for minimal redundancy and data integrity.  

**Tables include:**  
- `books (book_id, title, author, genre, status)`  
- `members (member_id, name, email, phone)`  
- `borrowings (borrow_id, book_id, member_id, borrow_date, return_date)`  

---

## 🛠️ Technologies Used
- **Frontend:** HTML, CSS  
- **Backend:** PHP  
- **Database:** MySQL  

---

## 🧾 CRUD & Joins
- **CRUD operations** across all modules (books, members, borrowings)  
- **Joins** implemented to show borrowing details (which member borrowed which book)  

---

## 📘 How to Run
1. Clone this repository:  
   ```bash
   git clone https://github.com/your-username/library-management-system-php.git
   ```
2. Import `library.sql` into your MySQL database.  
3. Update database credentials in `config.php`.  
4. Run on a local server (e.g., XAMPP, WAMP).  


## 📃 Conclusion
This Library Management System simplifies library operations by digitalizing book, member, and borrowing management. It ensures data accuracy with a normalized relational database and offers a user-friendly interface for administrators.

---
