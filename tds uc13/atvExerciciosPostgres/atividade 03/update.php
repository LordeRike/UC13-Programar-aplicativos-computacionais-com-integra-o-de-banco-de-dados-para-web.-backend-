<?php
    include 'conexao.php';
    $conn = Obterconexao();

    $updateID = $_POST["update"];
    $updateD = $_POST["descricao"];
    $updateV = $_POST["valor"];
    $updateQ = $_POST["qtd"];

    $query = 'update produto set descricao = $1, valor = $2, quantidade = $3  where id = $4';

    $stmt = pg_prepare($conn, "update_query", $query);

    if ($stmt) {
        $result = pg_execute($conn, "update_query", array($updateD, $updateV, $updateQ, $updateID));
    
        if ($result) {
            echo "Dados atualizados com sucesso!";
            echo '<br><br><a href="index.html"><button type="button">Voltar ao Início</button></a>';
        } else {
            echo "Ocorreu um erro ao inserir os dados.";
            echo '<br><br><a href="index.html"><button type="button">Voltar ao Início</button></a>';
        }
    } else {
        echo "Ocorreu um erro ao preparar a consulta.";
    }
?>