<?php
$user = $_GET["user"];
$com = filter_input(INPUT_GET, "com", FILTER_VALIDATE_FLOAT);
$idade = filter_input(INPUT_GET, "ida", FILTER_VALIDATE_FLOAT);
if ($com==false) {
$mensagem = "ERRO: Valores inválidos!!!";
} else {
    if($idade >= 65 and $com >= 1000){
    $valor = ($com-((10 * $com)/100));
    $mensagem = "<p> nome=>" . $_GET["user"] . "</p>" .
                "<p> idade=>" . $_GET["ida"] . "</p>" .
                "<p> valor da compra=>" . $_GET["com"] . "</p>" .
                "O valor a ser pago é R$ " .$valor;
} else {
    $valor = $com;
    $mensagem = "<p> nome=>" . $_GET["user"] . "</p>" .
                "<p> valor da compra=>" . $_GET["com"] . "</p>" .
                "O valor a ser pago é R$ " .$valor;
}


}
?>
 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pagamento</title>
    <link rel="stylesheet" href="./../css/style.css">
</head>
<body>
    <h1>pagamento:</h1>
    <div id="resultado">
 
     <?= $mensagem; ?>
 
    </div>
 
</body>
</html>