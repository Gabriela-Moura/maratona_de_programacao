<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MDC</title>
</head>
<body>
    <form action="mdc.php" method="post">
    <label>🔴Valor a:</label>
    <p><input type="number" name="Primeiro número" required>
    <br>
    <label>🔴Valor b:</label>
    <p><input type="number" name="Segundo número" required>
    <br>
    <button type="submit">MDC</button>
</body>
</html>
<?php
    $valor1 = $_POST['valor1'];
    $valor2 = $_POST['valor2'];
?>