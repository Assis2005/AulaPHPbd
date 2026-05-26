<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "csv_db 5"
);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

?>