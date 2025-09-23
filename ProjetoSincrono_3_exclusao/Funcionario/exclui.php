<!DOCTYPE html>
<html lang="pt-BR"> <!-- Define idioma como português do Brasil -->

<head>
    <meta charset="UTF-8"> <!-- Codificação de caracteres UTF-8 -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsivo para mobile -->
    <title>Exclusão de Vendas Síncrono</title>

    <!-- Ícone da página -->
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />

    <!-- Arquivos de estilo -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css"> <!-- Bootstrap -->
    <link rel="stylesheet" href="css/estilo.css"> <!-- CSS personalizado -->
</head>

<body>
    <div class="container p-4"> <!-- Container principal com padding -->

        <!-- Botão de voltar e título -->
        <div class="mb-5">
            <a href="../index.html" class="btn btn-secondary mb-3">Voltar</a> <!-- Botão de voltar -->
            <h2>Excluir Vendas Síncrono</h2>
        </div>

        <!-- Container da tabela de registros -->
        <div class="d-flex flex-column align-items-center">
            <div class="mb-5 w-100">

                <?php
                // Inclui arquivo de conexão com o banco de dados
                include("conecta.inc");

                // Consulta todos os registros da tabela tbfuncmes
                $sql = "SELECT codigo, nome, vrvenda, vrbonus, segmento, mes, ano FROM tbfuncmes";
                $response = mysqli_query($con, $sql);

                // Verifica se a consulta retornou registros
                if (!$response || mysqli_num_rows($response) < 1) {
                    echo "<script>
                            alert('Não há funcionários/vendas cadastradas!');
                            location.href='../index.html';
                          </script>";
                    // Fecha a conexão e sai do script
                    mysqli_close($con);
                    exit;
                } else {
                    // Formulário para exclusão de registros
                    echo "<form method='post' action='excluifuncionario.php'>";
                    
                    // Tabela com registros
                    echo "<table class='table table-bordered table-striped mt-3'>
                            <thead class='table-dark'>
                                <tr>
                                    <th>Código</th>
                                    <th>Nome</th>
                                    <th>Valor de Vendas</th>
                                    <th>Valor de Bônus</th>
                                    <th>Segmento</th>
                                    <th>Mês</th>
                                    <th>Ano</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>";

                    // Loop para exibir cada registro em uma linha da tabela
                    while ($row = mysqli_fetch_assoc($response)) {
                        echo "<tr>
                                <td>".$row['codigo']."</td>
                                <td>".$row['nome']."</td>
                                <td>R$ ".number_format($row['vrvenda'], 2, ',', '.')."</td>
                                <td>R$ ".number_format($row['vrbonus'], 2, ',', '.')."</td>
                                <td>".$row['segmento']."</td>
                                <td>".$row['mes']."</td>
                                <td>".$row['ano']."</td>
                                <td>
                                    <!-- Botão de exclusão com confirmação -->
                                    <button type='submit' name='codigo' value='".$row['codigo']."' 
                                            class='btn btn-danger btn-sm'
                                            onclick=\"return confirm('Tem certeza que deseja excluir este registro?');\">
                                        Excluir
                                    </button>
                                </td>
                              </tr>";
                    }

                    echo "</tbody></table>";
                    echo "</form>";

                    // Fecha a conexão com o banco de dados
                    mysqli_close($con);
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>