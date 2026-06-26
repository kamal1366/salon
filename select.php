<?php

$conn = new mysqli("localhost", "root", "", "js_first");

if ($conn->connect_error) {
  die("Connection failed");
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 2;
$offset = ($page - 1) * $limit;

// گرفتن داده‌ها
$sql = "SELECT * FROM reserv ORDER BY id DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// تعداد کل رکوردها
$totalResult = $conn->query("SELECT COUNT(*) as total FROM reserv");
$totalRow = $totalResult->fetch_assoc();
$total = $totalRow['total'];

$totalPages = ceil($total / $limit);

echo json_encode([
    "data" => $data,
    "totalPages" => $totalPages,
    "currentPage" => $page
]);