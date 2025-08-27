<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include 'db.php';

if (isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO books (title, author, genre) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $_POST['title'], $_POST['author'], $_POST['genre']);
    $stmt->execute();
}

if (isset($_POST['update'])) {
    $stmt = $conn->prepare("UPDATE books SET title=?, author=?, genre=? WHERE book_id=?");
    $stmt->bind_param("sssi", $_POST['title'], $_POST['author'], $_POST['genre'], $_POST['book_id']);
    $stmt->execute();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM books WHERE book_id=$id");
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = $conn->query("SELECT * FROM books WHERE book_id=$id")->fetch_assoc();
}

$books = $conn->query("SELECT * FROM books");
?>
<!DOCTYPE html>
<html>
<head><title>Books</title>
<style>
    body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; padding: 40px; }
    .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #1b72e8; }
    input, select { width: 100%; padding: 10px; margin: 10px 0; }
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
    <h2><?= $edit ? 'Edit Book' : 'Add Book' ?></h2>
    <form method="post">
        <input type="hidden" name="book_id" value="<?= $edit['book_id'] ?? '' ?>">
        <input type="text" name="title" placeholder="Title" required value="<?= $edit['title'] ?? '' ?>">
        <input type="text" name="author" placeholder="Author" required value="<?= $edit['author'] ?? '' ?>">
        <input type="text" name="genre" placeholder="Genre" required value="<?= $edit['genre'] ?? '' ?>">
        <input type="submit" name="<?= $edit ? 'update' : 'add' ?>" value="<?= $edit ? 'Update' : 'Add' ?> Book">
    </form>

    <h3>Book List</h3>
    <table>
        <tr><th>ID</th><th>Title</th><th>Author</th><th>Genre</th><th>Status</th><th>Actions</th></tr>
        <?php while($b = $books->fetch_assoc()): ?>
        <tr>
            <td><?= $b['book_id'] ?></td>
            <td><?= htmlspecialchars($b['title']) ?></td>
            <td><?= htmlspecialchars($b['author']) ?></td>
            <td><?= htmlspecialchars($b['genre']) ?></td>
            <td><?= $b['status'] ?></td>
            <td>
                <a href="?edit=<?= $b['book_id'] ?>" class="btn">Edit</a>
                <a href="?delete=<?= $b['book_id'] ?>" onclick="return confirm('Delete this book?')" class="btn">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
