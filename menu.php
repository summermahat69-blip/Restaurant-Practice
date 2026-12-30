
<?php
require 'connect.php';

$stmt = $pdo->query(
    'SELECT * FROM restaurant_menu_practice ORDER BY id'
);

$menuItems = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restaurant Menu</title>
</head>
<body>

    <h1>Our Restaurant Menu</h1>

    <table border="1">
        <tr>
            <th>Food Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Availability</th>
        </tr>

        <?php foreach ($menuItems as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['item_name']) ?></td>
            <td><?= htmlspecialchars($item['category']) ?></td>
            <td>Rs. <?= htmlspecialchars((string)$item['price']) ?></td>
            <td>
                <?= $item['available'] ? 'Available' : 'Not Available' ?>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

</body>
</html>
