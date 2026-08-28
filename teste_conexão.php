<?php
// Dados do banco de dados
$servidor = "localhost";
$banco = "lanchonete";
$usuario = "root";
$senha = "12345678";

try {
    //realiza a conexão com o banco via PDO
    $conexão =  new PDO(
"mysql:host=$servidor;dbname=$banco;charset=utf8mb4",
$usuario,
$senha
    );

    //exibe uma mensagem caso a conexão funcione
    echo "Conexão realizada com sucesso!";
} catch (PDOException $erro){
    //exige uma mensagem caso a conexão falhe
    echo "Erro na conexão: " . $erro->getMessage();
}
?>