<?php
require_once 'includes/bootstrap.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM transaksi
              WHERE id = ? AND user_id = ?";

    $stmt = $conn->prepare($query);
    $stmt->execute([$id, $_SESSION['user_id']]);
}

header("Location: transaksi.php");
exit;
?>
