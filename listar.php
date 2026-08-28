<?php
 
// Informa que a resposta será enviada no formato JSON
header("Content-Type: application/json; charset=UTF-8");
 
try {
    // Realiza a conexão com o banco via PDO
    $conexao = new PDO(
        "mysql:host=localhost;dbname=lanchonete;charset=utf8mb4",
        "root",
        "12345678"
    );
    // Configura o PDO para apresentar os erros
    $conexao->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION);
 
  //verifica se o método da requisição é GET
 if ($_SERVER['REQUEST_METHOD'] =="GET") {
 
 //MONTA O COMANDO SQL PARA LISTAR OS REGISTROS
 $sql = "SELECT * FROM produto";
 
 //executa o comando SQL
 $comando = $conexao->query($sql);
 
 //transformar os registros em um array
 $produtos = $comando->fetchAll(PDO::FETCH_ASSOC);
 
 //retorna os registros em formato JSON
 echo json_encode($produtos, JSON_UNESCAPED_UNICODE);
 } else {
    //mensagem caso não seja uma requisição GET
    echo json_encode(["mensagem" => "Utilize o método GET"]);
 }
 
 }catch (PDOException $erro) {
 
   //apresenta o erro no formato JSON
   echo json_encode(["erro" => $erro->getMessage()
   ]);
   
}
  //Encerrra a conexão
  $conexao = null;
  ?>
 