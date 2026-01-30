<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

<h2>Products</h2>

<!-- Start of Task-2 -->
<form method="GET" action="add.php">
    <button type="submit">Add Product</button>
</form>

<br>

<p>No products found.</p>

<br>

<form method="POST" action="../auth/logout.php">
    <button type="submit">Logout</button>
</form>

</body>
</html>
