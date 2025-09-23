<?php
// Inclui arquivo de conexão com o banco de dados
include("conecta.inc");

// Verifica se foi enviado o código do registro a ser excluído
if (isset($_POST['codigo'])) {
    // Recebe o código enviado via POST
    $codigo = (int) $_POST['codigo']; // Convertido para inteiro para evitar SQL Injection simples

    // Monta a query de exclusão
    $sql = "DELETE FROM tbfuncmes WHERE codigo = $codigo";

    // Executa a query
    if (mysqli_query($con, $sql)) {
        // Sucesso: alerta e redireciona de volta para a página de exclusão
        echo "<script>
                alert('Registro excluído com sucesso!');
                window.location.href='exclui.php';
              </script>";
    } else {
        // Erro: alerta e redireciona de volta para a página de exclusão
        echo "<script>
                alert('Erro ao excluir registro!');
                window.location.href='exclui.php';
              </script>";
    }

    // Fecha a conexão com o banco de dados
    mysqli_close($con);
} else {
    // Se nenhum código foi enviado, redireciona de volta
    header("Location: exclui.php");
    exit;
}
?>