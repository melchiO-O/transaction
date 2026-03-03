<?php
session_start();
require 'db.php';
require 'functions.php';

$item  = trim($_POST['item']  ?? '');
$price = $_POST['price'] ?? '';
$qty   = $_POST['qty']   ?? '';

$errors = [];

if (isEmpty($item)) {
    $errors[] = 'Item name is required.';
}
if (isEmpty($price)) {
    $errors[] = 'Price is required.';
} elseif (!validateNumber($price)) {
    $errors[] = 'Price must not be anegative number.';
}
if (isEmpty($qty)) {
    $errors[] = 'Quantity is required.';
} elseif (!validateNumber($qty)) {
    $errors[] = 'Quantity must not be 0 or a negative number.';
}

if (!empty($errors)) {
    $_SESSION['errors']    = $errors;
    $_SESSION['old_input'] = compact('item', 'price', 'qty');
    redirectTo('index.php');
}

$total = computeTotal($price, $qty);

$stmt = $pdo->prepare(
    "INSERT INTO transactions (item, price, qty, total) VALUES (:item, :price, :qty, :total)"
);
$stmt->execute([
    ':item'  => $item,
    ':price' => $price,
    ':qty'   => $qty,
    ':total' => $total,
]);

redirectTo('read.php');