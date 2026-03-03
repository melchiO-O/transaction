<?php
require 'db.php';
require 'functions.php';

$id = $_GET['id'] ?? null;
if (!$id) redirectTo('read.php');

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$data) redirectTo('read.php');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item  = trim($_POST['item']  ?? '');
    $price = $_POST['price'] ?? '';
    $qty   = $_POST['qty']   ?? '';

    if (isEmpty($item))            { $errors[] = 'Item name is required.'; }
    if (isEmpty($price))           { $errors[] = 'Price is required.'; }
    elseif (!validateNumber($price)){ $errors[] = 'Price must be a non-negative number.'; }
    if (isEmpty($qty))             { $errors[] = 'Quantity is required.'; }
    elseif (!validateNumber($qty)) { $errors[] = 'Quantity must be a non-negative number.'; }

    if (empty($errors)) {
        $total = computeTotal($price, $qty);
        $stmt = $pdo->prepare(
            "UPDATE transactions SET item=:item, price=:price, qty=:qty, total=:total WHERE id=:id"
        );
        $stmt->execute([':item'=>$item,':price'=>$price,':qty'=>$qty,':total'=>$total,':id'=>$id]);
        redirectTo('read.php');
    }

    $data['item']  = $_POST['item'];
    $data['price'] = $_POST['price'];
    $data['qty']   = $_POST['qty'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaction</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container">

    <?php foreach ($errors as $err): ?>
        <div class="error"><?= htmlspecialchars($err) ?></div>
    <?php endforeach; ?>

    <h2>Edit Transaction</h2>

    <form method="post" action="update.php?id=<?= htmlspecialchars($id) ?>">
        <div class="field">
            <label for="item">Item:</label>
            <input type="text" id="item" name="item"
                   value="<?= htmlspecialchars($data['item']) ?>">
        </div>
        <div class="field">
            <label for="price">Price:</label>
            <input type="number" id="price" name="price" step="0.01"
                   value="<?= htmlspecialchars($data['price']) ?>">
        </div>
        <div class="field">
            <label for="qty">Quantity:</label>
            <input type="number" id="qty" name="qty"
                   value="<?= htmlspecialchars($data['qty']) ?>">
        </div>
        <button type="submit">Update</button>
    </form>

    <a class="link-secondary" href="read.php">&larr; Back to Transactions</a>
</div>
</body>
</html>