<?php

include 'conexao.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $concurso = $_POST['concurso'];
    $data = $_POST['data_sorteio'];

    $bola1 = $_POST['bola1'];
    $bola2 = $_POST['bola2'];
    $bola3 = $_POST['bola3'];
    $bola4 = $_POST['bola4'];
    $bola5 = $_POST['bola5'];
    $bola6 = $_POST['bola6'];

    $sql = "INSERT INTO mega_sena (
        concurso,
        data_sorteio,
        bola1,
        bola2,
        bola3,
        bola4,
        bola5,
        bola6
    )
    VALUES (
        '$concurso',
        '$data',
        '$bola1',
        '$bola2',
        '$bola3',
        '$bola4',
        '$bola5',
        '$bola6'
    )";

    if($conn->query($sql)){
        $msg = "Concurso cadastrado!";
    } else {
        $msg = "Erro: " . $conn->error;
    }
}

?>

<form method="POST">

<input type="number" name="concurso" placeholder="Concurso">

<input type="date" name="data_sorteio">

<input type="number" name="bola1" placeholder="Bola 1">
<input type="number" name="bola2" placeholder="Bola 2">
<input type="number" name="bola3" placeholder="Bola 3">
<input type="number" name="bola4" placeholder="Bola 4">
<input type="number" name="bola5" placeholder="Bola 5">
<input type="number" name="bola6" placeholder="Bola 6">

<button type="submit">
Cadastrar
</button>

</form>