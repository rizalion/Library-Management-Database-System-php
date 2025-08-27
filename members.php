<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include 'db.php';

if (isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO members (name, email, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $_POST['name'], $_POST['email'], $_POST['phone']);
    $stmt->execute();
}

if (isset($_POST['update'])) {
    $stmt = $conn->prepare("UPDATE members SET name=?, email=?, phone=? WHERE member_id=?");
    $stmt->bind_param("sssi", $_POST['name'], $_POST['email'], $_POST['phone'], $_POST['member_id']);
    $stmt->execute();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM members WHERE member_id=$id");
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = $conn->query("SELECT * FROM members WHERE member_id=$id")->fetch_assoc();
}

$members = $conn->query("SELECT * FROM members");
?>
<!DOCTYPE html>
<html>
<head><title>Members</title>
<style>
    body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; padding: 40px; }
    .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #1b72e8; }
    input { width: 100%; padding: 10px; margin: 10px 0; }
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
    <h2><?= $edit ? 'Edit Member' : 'Register Member' ?></h2>
    <form method="post">
        <input type="hidden" name="member_id" value="<?= $edit['member_id'] ?? '' ?>">
        <input type="text" name="name" placeholder="Name" required value="<?= $edit['name'] ?? '' ?>">
        <input type="email" name="email" placeholder="Email" required value="<?= $edit['email'] ?? '' ?>">
        <input type="text" name="phone" placeholder="Phone" required value="<?= $edit['phone'] ?? '' ?>">
        <input type="submit" name="<?= $edit ? 'update' : 'add' ?>" value="<?= $edit ? 'Update' : 'Register' ?>">
    </form>

    <h3>Member List</h3>
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
        <?php while($m = $members->fetch_assoc()): ?>
        <tr>
            <td><?= $m['member_id'] ?></td>
            <td><?= htmlspecialchars($m['name']) ?></td>
            <td><?= htmlspecialchars($m['email']) ?></td>
            <td><?= htmlspecialchars($m['phone']) ?></td>
            <td>
                <a href="?edit=<?= $m['member_id'] ?>" class="btn">Edit</a>
                <a href="?delete=<?= $m['member_id'] ?>" onclick="return confirm('Delete this member?')" class="btn">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
