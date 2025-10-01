<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
</head>
<body>
    <?php
    $op1 = trim($_GET['op1']);
    $op2 = trim($_GET['op2']);
    $op = trim($_GET['op']);
    switch ($op) {
        case '+':
            $resultado = $op1 + $op2;
            break;
        case '-':
            $resultado = $op1 - $op2;
            break;
        case '*':
            $resultado = $op1 * $op2;
            break;
        case '/':
            $resultado = $op1 / $op2;
            break;
    }
    ?>
    <?php if (isset($resultado)): ?>
        <h3>La resultado de <?= "$op1  $op  $op2" ?> es <?= $resultado ?> </h3>
    <?php else: ?>
        <h3>Error: el operador es incorrecto.</h3>
        <?php endif ?>
    


</body>
</html>