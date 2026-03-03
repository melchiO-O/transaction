<?php
session_start();

$errors = $_SESSION['errors']    ?? [];
$old    = $_SESSION['old_input'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_input']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Transaction</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container">

    <?php foreach ($errors as $err): ?>
        <div class="error"><?= htmlspecialchars($err) ?></div>
    <?php endforeach; ?>

    <h2>Add Transaction</h2>

    <form method="post" action="create.php">
        <div class="field">
            <label for="item">Item:</label>
            <input type="text" id="item" name="item" placeholder="e.g. Apple"
                   value="<?= htmlspecialchars($old['item'] ?? '') ?>">
        </div>
        <div class="field">
            <label for="price">Price:</label>
            <input type="number" id="price" name="price" step="0.01" placeholder="₱ 0.00"
                   value="<?= htmlspecialchars($old['price'] ?? '') ?>">
        </div>
        <div class="field">
            <label for="qty">Quantity:</label>
            <input type="number" id="qty" name="qty" placeholder="0"
                   value="<?= htmlspecialchars($old['qty'] ?? '') ?>">
        </div>
        <button type="submit">Submit</button>
    </form>

    <a class="link-secondary" href="read.php">View Transactions &rarr;</a>
</div>
</body>
</html>