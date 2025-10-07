<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="ordenacao.php" method="post">
    <label>🔴Número 1:</label>
    <p><input type="number" name="valor1" required>
    <br>
    <label>🔴Número 2:</label>
    <p><input type="number" name="valor2" required>
    <br>
    <label>🔴Número 3:</label>
    <p><input type="number" name="valor3" required>
    <br>
    <label>🔴Número 4:</label>
    <p><input type="number" name="valor4" required>
    <br>
    <label>🔴Número 5:</label>
    <p><input type="number" name="valor5" required>
    <br>
    <button type='submit'>Ordenação</button>
</body>
</html>
<?php
    $valor1 = $_POST['valor1'];
    $valor2 = $_POST['valor2'];
    $valor3 = $_POST['valor3'];
    $valor4 = $_POST['valor4'];
    $valor5 = $_POST['valor5'];
    if ($valor1 < $valor2 && $valor2 < $valor3 && $valor3 < $valor4 && $valor4 < $valor5) {
    echo "$valor1, $valor2, $valor3, $valor4, $valor5";
}
    if ($valor2 < $valor3 && $valor2 < $valor3 && $valor3 < $valor4 && $valor4 < $valor5) {
    echo "$valor1, $valor2, $valor3, $valor4, $valor5";
}
    if ($valor1 < $valor2 && $valor2 < $valor3 && $valor3 < $valor4 && $valor4 < $valor5) {
    echo "$valor1, $valor2, $valor3, $valor4, $valor5";
}
    if ($valor1 < $valor2 && $valor2 < $valor3 && $valor3 < $valor4 && $valor4 < $valor5) {
    echo "$valor1, $valor2, $valor3, $valor4, $valor5";
}
    if ($valor1 < $valor2 && $valor2 < $valor3 && $valor3 < $valor4 && $valor4 < $valor5) {
    echo "$valor1, $valor2, $valor3, $valor4, $valor5";
}
?>