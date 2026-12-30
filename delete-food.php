
<?php
require 'connect.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM restaurant_menu_practice WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$id]);

    echo "Food item deleted successfully!";
}
?>

<h1>Delete Food Item</h1>

<form method="GET">
    Enter Food ID:
    <input type="number" name="id" required>

    <button type="submit">Delete Food</button>
</form>
