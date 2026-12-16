<?php

require_once 'includes/bootstrap.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: transaksi.php');
    exit;
}

verifyCsrf();

$id = $_POST['id'] ?? '';

if (!filter_var($id, FILTER_VALIDATE_INT)) {
    header('Location: transaksi.php');
    exit;
}

$query = "DELETE FROM transaksi
          WHERE id = ? AND user_id = ?";

$stmt = $conn->prepare($query);

$stmt->execute([
    $id,
    $_SESSION['user_id']
]);

header('Location: transaksi.php');
exit;
