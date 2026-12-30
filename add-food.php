
<?php
require 'connect.php';

if (isset($_POST['submit'])) {

    $name = $_POST['item_name'];
    $category = $_POST['category'];
    $price = $_POST['price'];

    $sql = "INSERT INTO restaurant_menu_practice
            (item_name, category, price, available)
            VALUES (?, ?, ?, TRUE)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$name, $category, $price]);

    echo "Food item added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Food</title>
</head>
<body>

<h1>Add New Food Item</h1>

<form method="POST">

    Food Name:
    <input type="text" name="item_name" required>
    <br><br>

    Category:
    <input type="text" name="category" required>
    <br><br>

    Price:
    <input type="number" name="price" required>
    <br><br>

    <button type="submit" name="submit">Add Food</button>

</form>

</body>
</html>
