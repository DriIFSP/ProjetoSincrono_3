<!DOCTYPE html>
<html lang="pt-BR"> <!-- Define idioma como português do Brasil -->

<head>
    <meta charset="UTF-8"> <!-- Codificação de caracteres UTF-8 -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsivo para mobile -->
    <title>Consulta Síncrona</title>

    <!-- Ícone da página -->
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />

    <!-- Arquivos de estilo -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css"> <!-- Bootstrap -->
    <link rel="stylesheet" href="css/estilo.css"> <!-- CSS personalizado -->
</head>

<body>
    <?php
    // Inclui arquivo de conexão com o banco de dados
    include("conecta.inc");

    // Recebe o parâmetro de filtro da URL (nome ou data)
    $consultar = $_GET['consultar'] ?? '';

    // Inicializa a variável $response
    $response = null;

    // Filtro por funcionário (nome)
    if ($consultar === 'nome' && $_SERVER["REQUEST_METHOD"] === "POST") {
        $nome = $_POST["funcionario"] ?? '';

        // Monta consulta SQL
        if ($nome === 'todos') {
            $response = mysqli_query($con, "SELECT * FROM tbfuncmes");
        } else {
            $response = mysqli_query($con, "SELECT * FROM tbfuncmes WHERE nome='$nome'");
        }
    }

    // Filtro por data (ano/mes)
    if ($consultar === 'data' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $ano = $_POST['ano'] ?? '';
        $mes = $_POST['mes'] ?? '';

        if ($ano === 'todos' && $mes === 'todos') {
            $response = mysqli_query($con, "SELECT * FROM tbfuncmes");
        } elseif ($ano !== 'todos' && $mes === 'todos') {
            $response = mysqli_query($con, "SELECT * FROM tbfuncmes WHERE ano=$ano");
        } elseif ($ano === 'todos' && $mes !== 'todos') {
            $response = mysqli_query($con, "SELECT * FROM tbfuncmes WHERE mes='$mes'");
        } else {
            $response = mysqli_query($con, "SELECT * FROM tbfuncmes WHERE ano=$ano AND mes='$mes'");
        }
    }

    // Verifica se a consulta retornou algum registro
    $rows = mysqli_num_rows($response ?? null);
    if ($rows < 1) {
        echo "<script>
                alert('Não há dados!');
                location.href='consulta.php';
              </script>";
        // Fecha a conexão antes de sair
        mysqli_close($con);
        exit; // Evita continuar executando o resto do HTML
    }
    ?>

    <!-- Se chegou até aqui, temos registros -->
    <div class="container p-4">
        <!-- Botão de voltar -->
        <div class="mb-4">
            <a href="./consulta.php" class="btn btn-secondary">Voltar</a>
        </div>

        <!-- Container para exibir os registros -->
        <div class="my-4 d-flex flex-column align-items-center justify-content-center">

            <?php
            // Percorre todos os registros retornados pelo select
            while ($row = mysqli_fetch_array($response)) {
            ?>
                <div class="d-flex flex-column border border-5 p-2 rounded mb-4 w-100" style="max-width: 600px;">
                    <!-- Exibe a imagem responsiva -->
                    <img src="./<?php echo $row['caminhoimg'] ?>" alt="Imagem do funcionário" class="img-fluid w-50 mx-auto d-block rounded mb-3">

                    <!-- Tabela com informações do registro -->
                    <table class="table table-bordered text-center">
                        <thead class="table-light">
                            <tr>
                                <th>NOME</th>
                                <th>MÊS</th>
                                <th>ANO</th>
                                <th>VALOR VENDA</th>
                                <th>VALOR BÔNUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?php echo $row['nome'] ?></td>
                                <td><?php echo $row['mes'] ?></td>
                                <td><?php echo $row['ano'] ?></td>
                                <td><?php echo $row['vrvenda'] ?></td>
                                <td><?php echo $row['vrbonus'] ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php
            }
            // Fecha a conexão com o banco de dados
            mysqli_close($con);
            ?>
        </div>
    </div>
</body>
</html>