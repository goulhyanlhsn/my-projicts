<?php
require 'db.php';

$id = $_GET['id'] ?? null;
$field = $_GET['field'] ?? null;

$allowedFields = ['is_online', 'is_visible'];

if ($id && in_array($field, $allowedFields)) {
    $pdo->query("UPDATE artisans SET $field = NOT $field WHERE id = " . intval($id));
}

header("Location: dashboard.php");
exit;
