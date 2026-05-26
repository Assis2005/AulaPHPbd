<?php

include 'conexao.php';

$sqlUltimo = "SELECT MAX(concurso) as ultimo FROM mega_sena";
$resultUltimo = $conn->query($sqlUltimo);
$ultimo = $resultUltimo->fetch_assoc()['ultimo'];

$sql = "
SELECT numero, COUNT(*) as total
FROM (

    SELECT bola1 as numero FROM mega_sena
    UNION ALL
    SELECT bola2 FROM mega_sena
    UNION ALL
    SELECT bola3 FROM mega_sena
    UNION ALL
    SELECT bola4 FROM mega_sena
    UNION ALL
    SELECT bola5 FROM mega_sena
    UNION ALL
    SELECT bola6 FROM mega_sena

) numeros

GROUP BY numero
ORDER BY total DESC
";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Mega Sena</title>

<style>

body{
    font-family: Arial;
    background:#f4f4f4;
    padding:20px;
}

.container{
    background:white;
    padding:20px;
    border-radius:10px;
}

table{
    width:100%;
    border-collapse: collapse;
}

th, td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}

th{
    background:#198754;
    color:white;
}

</style>

</head>
<body>

<div class="container">

<h1>Estatísticas Mega-Sena</h1>

<p>
Último concurso:
<strong><?php echo $ultimo; ?></strong>
</p>

<table>

<tr>
    <th>Número</th>
    <th>Quantidade</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?php echo $row['numero']; ?></td>
    <td><?php echo $row['total']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>