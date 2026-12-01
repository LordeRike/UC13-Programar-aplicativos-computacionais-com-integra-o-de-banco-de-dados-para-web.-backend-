<?php
    include 'conexao.php';
    $conn = Obterconexao();

    $delete = $_POST["delete"];

    $query = 'delete from produto where id = $1';

    $stmt = pg_prepare($conn, "update_query", $query);

    if ($stmt) {
        $result = pg_execute($conn, "update_query", array($delete));
    
        if ($result) {
            echo "Dados excluidos com sucesso!";
            echo '<br><br><a href="index.html"><button type="button">Voltar ao Início</button></a>';
        } else {
            echo "Ocorreu um erro ao inserir os dados.";
            echo '<br><br><a href="index.html"><button type="button">Voltar ao Início</button></a>';
        }
    } else {
        echo "Ocorreu um erro ao preparar a consulta.";
    }
?>