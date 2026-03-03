<?php
require 'db.php';
$stmt = $pdo->query("SELECT * FROM transactions ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction List</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container">

    <h2>Transaction List</h2>

    <div class="table-wrap">
        <?php if (empty($rows)): ?>
            <p style="color:#8a6652;">No transactions yet. <a href="index.php">Add one!</a></p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['item']) ?></td>
                <td>₱<?= number_format($row['price'], 2) ?></td>
                <td><?= htmlspecialchars($row['qty']) ?></td>
                <td>₱<?= number_format($row['total'], 2) ?></td>
                <td>
                    <a class="action-edit" href="update.php?id=<?= $row['id'] ?>">Edit</a>
                    &nbsp;|&nbsp;
                    <a class="action-delete" href="delete.php?id=<?= $row['id'] ?>"
                       onclick="return confirm('Delete this transaction?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
     <a href="index.php" class="link-add">+ Add New</a>
</div>
</body>
</html>