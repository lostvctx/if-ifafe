<?php

/*para rodar o php passo a passo
1)iniciar o apache
2)colocar a pasta dentro do xampp no htdocs
3) acessar o local host com o browmser acrescido da pasta do seu projeto 
*/


//echo $_POST;
//echo $_GET;

//mostra o conteudo da variavel
// var_dump($_POST);
// var_dump($_GET);

$nome = filter_input(type: INPUT_POST, var_name: "nome", filter: FILTER_UNSAFE_RAW);
$idade = filter_input(type: INPUT_GET, var_name: "idade", filter: FILTER_VALIDATE_FLOAT);


 
if ($idade >= 60) {
    $faixa = "<p> Melhor Idade => ";
    $acesso="<p> bem vindo " . $nome;
  
 }
  else if ($idade >= 26){
     $faixa = "<p> Adulto => ";
     $acesso="<p> bem vindo " . $nome;
  
 }
  
 else if ($idade >= 18){
     $faixa = "<p> Jovem => ";
     $acesso="<p> bem vindo " . $nome;
  
 }
 else if ($idade <= 17){
     $faixa = "<p> Criança => ";
     $acesso="<p> acesso negado. apenas maiores de 18. ";
  
 } else {
    $faixa = "<p> Criança => ";
    $acesso="<p> acesso negado. apenas maiores de 18. ";
 }
  
 $mensagem = "<p> Nome => " . $_GET["nome"] . "</p>" .
    "<p> idade => " . $_GET["idade"].
    $faixa . $acesso;
 

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./../css/style.css">
    <title>acesso por idade</title>
</head>

<body>

    <div id="resultado">
        <h1>acesso por idade</h1>
        <?= $mensagem ?>
    </div>
</body>

</html>