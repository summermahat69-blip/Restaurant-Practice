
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
    <title>My Restaurant</title>

    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #f5f5f5;
        }

        header {
            background: #333;
            color: white;
            padding: 20px;
            text-align: center;
        }

        nav {
            background: #222;
            padding: 15px;
            text-align: center;
        }

        nav a {
            color: white;
            margin: 15px;
            text-decoration: none;
        }

        .container {
            width: 85%;
            margin: 30px auto;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #333;
            color: white;
        }

        a {
            color: blue;
        }
    </style>
</head>

<body>
    <h2>Welcome to Our Restaurant</h2>

<header>
    <h1>My Restaurant</h1>
    <p>Welcome to our restaurant!</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="#menu">Menu</a>
    <a href="add-food.php">Add Food</a>
</nav>

<div class="container">

    <h2 id="menu">Our Food Menu</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Food Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Availability</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($menuItems as $item): ?>
        <tr>
            <td><?= $item['id'] ?></td>

            <td><?= htmlspecialchars($item['item_name']) ?></td>

            <td><?= htmlspecialchars($item['category']) ?></td>

            <td>Rs. <?= htmlspecialchars((string)$item['price']) ?></td>

            <td>
                <?= $item['available'] ? 'Available' : 'Not Available' ?>
            </td>

            <td>
                <a href="update-food.php?id=<?= $item['id'] ?>">Edit</a> |

<a href="delete-food.php?id=<?= $item['id'] ?>">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

</div>

</body>
</html>
