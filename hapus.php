<?php
require_once 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $stmt = $mysqli->prepare("DELETE FROM stock WHERE id_stock = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: index.php');
exit;
