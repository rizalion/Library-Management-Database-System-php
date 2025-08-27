<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include 'db.php';

if (isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO borrowings (member_id, book_id, borrow_date, return_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $_POST['member_id'], $_POST['book_id'], $_POST['borrow_date'], $_POST['return_date']);
    $stmt->execute();
    $conn->query("UPDATE books SET status='Borrowed' WHERE book_id=" . $_POST['book_id']);
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM borrowings WHERE borrow_id=$id");
}

$members = $conn->query("SELECT * FROM members");
$books = $conn->query("SELECT * FROM books WHERE status='Available'");
$borrowings = $conn->query("SELECT b.borrow_id, m.name AS member, bk.title AS book, b.borrow_date, b.return_date 
                            FROM borrowings b 
                            JOIN members m ON b.member_id = m.member_id 
                            JOIN books bk ON b.book_id = bk.book_id");
?>
<!DOCTYPE html>
<html>
<head><title>Borrowings</title>
<style>
    body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; padding: 40px; }
    .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #1b72e8; }
    select, input { width: 100%; padding: 10px; margin: 10px 0; }
    input[type="submit"], .btn { background: #1b72e8; color: white; border: none; padding: 10px 20px; cursor: pointer; }
    .btn:hover { background: #125ab6; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { padding: 10px; border: 1px solid #ccc; }
    th { background: #1b72e8; color: white; }
</style>
</head>
<body>
<div class="container">
    <a href="index.php" style="text-decoration:none;">&larr; Back</a>
    <h2>Borrow Book</h2>
    <form method="post">
        <select name="member_id" required>
            <option value="">Select Member</option>
            <?php while($m = $members->fetch_assoc()): ?>
                <option value="<?= $m['member_id'] ?>"><?= htmlspecialchars($m['name']) ?></option>
            <?php endwhile; ?>
        </select>
        <select name="book_id" required>
            <option value="">Select Book</option>
            <?php while($b = $books->fetch_assoc()): ?>
                <option value="<?= $b['book_id'] ?>"><?= htmlspecialchars($b['title']) ?></option>
            <?php endwhile; ?>
        </select>
        <input type="date" name="borrow_date" required>
        <input type="date" name="return_date" required>
        <input type="submit" name="add" value="Borrow Book">
    </form>

    <h3>Borrowed Books</h3>
    <table>
        <tr><th>ID</th><th>Member</th><th>Book</th><th>Borrow Date</th><th>Return Date</th><th>Action</th></tr>
        <?php while($row = $borrowings->fetch_assoc()): ?>
        <tr>
            <td><?= $row['borrow_id'] ?></td>
            <td><?= htmlspecialchars($row['member']) ?></td>
            <td><?= htmlspecialchars($row['book']) ?></td>
            <td><?= $row['borrow_date'] ?></td>
            <td><?= $row['return_date'] ?></td>
            <td><a class="btn" href="?delete=<?= $row['borrow_id'] ?>" onclick="return confirm('Delete this record?')">Delete</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
