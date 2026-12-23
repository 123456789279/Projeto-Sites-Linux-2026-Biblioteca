<?php

echo "Versao PHP: " . PHP_VERSION . "\n";

echo "Arquivo php.ini: ";
var_dump(php_ini_loaded_file());

echo "Extensao mysqli: ";
var_dump(extension_loaded("mysqli"));

echo "<br>Extensao pdo_mysql: ";
var_dump(extension_loaded("pdo_mysql"));

?>
