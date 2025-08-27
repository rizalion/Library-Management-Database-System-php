<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Library Dashboard</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            height: 100%;
        }

        .bg {
            background-image: url('libimg/img22.jpg');
            background-size: cover;
            background-position: center;
            filter: blur(0px);
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .nav {
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        .nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #1b72e8;
            font-weight: bold;
            padding: 10px 18px;
            border-radius: 6px;
            transition: background 0.3s;
        }

        .nav a:hover {
            background-color: #1b72e8;
            color: white;
        }

        .main-content {
            max-width: 900px;
            margin: 100px auto 0;
            background: rgba(240, 248, 255, 0.85);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        h1 {
            margin-top: 0;
            font-size: 32px;
            color: #1b72e8;
        }

        p {
            font-size: 16px;
            color: #333;
            line-height: 1.7;
            text-align: justify;
            text-justify: inter-word;
        }
    </style>
</head>
<body>
    <div class="bg"></div>

    <div class="nav">
        <a href="books.php">Books</a>
        <a href="members.php">Members</a>
        <a href="borrowings.php">Borrowings</a>
        <a href="contact.php">Contact</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main-content">
        <h1>Welcome to Wah Library</h>
        <p>
            Welcome to Wah Library — a digital portal for managing and accessing books, members, and borrowings efficiently. Whether you are a librarian looking to streamline your workflow or a book enthusiast seeking structured access, this system is designed to help you manage your literary world smoothly. 
            <br><br>
            From classic novels to the latest scientific journals, Wah Library lets you track and organize your collection, manage lending operations, and keep your readers engaged. Knowledge is power, and we empower you to manage it with elegance.
        </p>
    </div>
</body>
</html>
