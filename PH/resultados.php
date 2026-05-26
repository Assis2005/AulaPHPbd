<?php

include 'conexao.php';

$sql = "SELECT * FROM mega_sena ORDER BY concurso DESC LIMIT 20";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){

    echo $row['concurso'] . " - ";

    echo $row['bola1'] . " ";
    echo $row['bola2'] . " ";
    echo $row['bola3'] . " ";
    echo $row['bola4'] . " ";
    echo $row['bola5'] . " ";
    echo $row['bola6'];

    echo "<br><br>";
}
?>