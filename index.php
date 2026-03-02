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
<h2>Add Transaction</h2>
 
 <form method="post" action="create.php">
     Item: <input type="text" name="item" required><br>
     Price: <input type="number" name="price" required><br>
     Quantity: <input type="number" name="qty" required><br>
     <button type="submit">Save</button>
 </form>
 
 <a href="read.php">View Transactions</a>
 </div>
</body>
</html>
