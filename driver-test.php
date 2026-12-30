<?php
echo "PHP version: " . PHP_VERSION . "<br>";
echo "PHP configuration: " . php_ini_loaded_file() . "<br>";
echo "PDO MySQL loaded: ";

var_dump(extension_loaded('pdo_mysql'));

echo "<br>Available PDO drivers: ";
print_r(PDO::getAvailableDrivers());
?>