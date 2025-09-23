<!DOCTYPE html>
<html lang="pt-BR"> <!-- Define idioma como português do Brasil -->

<head>
    <meta charset="UTF-8"> <!-- Codificação de caracteres UTF-8 -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsivo para mobile -->
    <title>Consulta de Vendas Síncrono</title> <!-- Título da página -->

    <!-- Ícone da página -->
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico">

    <!-- Arquivos de estilo -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css"> <!-- Bootstrap -->
    <link rel="stylesheet" href="css/estilo.css"> <!-- CSS personalizado -->
</head>

<body>
    <div class="container py-4"> <!-- Container principal com padding vertical -->

        <!-- Botão de voltar -->
        <div class="mb-4">
            <a href="../index.html" class="btn btn-secondary">Voltar</a> <!-- Link estilizado como botão -->
        </div>

        <!-- Título principal -->
        <h2 class="mb-4 text-center">Consultar Vendas Síncrono</h2>

        <!-- Container dos formulários -->
        <div class="d-flex flex-column align-items-center">

            <!-- Formulário de consulta por funcionário -->
            <div class="mb-5 w-100" style="max-width: 500px;">
                <form class="d-flex flex-column" action="consultafuncionario.php?consultar=nome" method="post">
                    <!-- Label associado ao select -->
                    <label for="funcionario" class="form-label"><strong>Por Funcionário:</strong></label>

                    <!-- Select de funcionários -->
                    <select class="form-select mb-3" name="funcionario" id="funcionario" required>
                        <option value=""><<< Escolha um Funcionário >>></option> <!-- Placeholder -->
                        <option value="todos">Todos</option> <!-- Opção para consultar todos -->

                        <?php
                        // Inclui arquivo de conexão com o banco de dados
                        include("conecta.inc");

                        // Consulta SQL para buscar nomes únicos de funcionários
                        $response = mysqli_query($con, "SELECT nome FROM tbfuncmes GROUP BY nome");

                        // Verifica se houve erro ou se não há registros
                        if (!$response || mysqli_num_rows($response) < 1) {
                            echo "<script>
                                    alert('Não há funcionários do mês cadastrados!');
                                    location.href='../index.html';
                                  </script>";
                        } else {
                            // Percorre cada registro retornado e gera uma <option> diretamente
                            while ($row = mysqli_fetch_assoc($response)) {
                                echo "<option value='" . $row['nome'] . "'>" . $row['nome'] . "</option>";
                            }
                        }

                        // Fecha a conexão com o banco de dados
                        mysqli_close($con);
                        ?>
                    </select>

                    <!-- Botão para enviar formulário -->
                    <button type="submit" class="btn btn-primary">Consultar</button>
                </form>
            </div>

            <!-- Formulário de consulta por Ano/Mês -->
            <div class="w-100" style="max-width: 500px;">
                <form action="consultafuncionario.php?consultar=data" method="post">
                    <label class="form-label"><strong>Por Ano/Mês:</strong></label>

                    <div class="d-flex gap-2"> <!-- Layout horizontal com espaçamento -->

                        <!-- Select para o ano -->
                        <select class="form-select" name="ano" id="ano" required>
                            <option value=""><<< Escolha o Ano >>></option>
                            <option value="todos">Todos</option>
                            <?php
                            // Gera dinamicamente opções de anos de 2024 a 2034
                            for ($i = 2024; $i <= 2034; $i++) {
                                echo "<option value='$i'>$i</option>";
                            }
                            ?>
                        </select>

                        <!-- Select para o mês -->
                        <select class="form-select" name="mes" id="mes" required>
                            <option value=""><<< Escolha o Mês >>></option>
                            <option value="todos">Todos</option>
                            <?php
                            // Gera dinamicamente opções de 1 a 12
                            for ($i = 1; $i <= 12; $i++) {
                                echo "<option value='$i'>$i</option>";
                            }
                            ?>
                        </select>

                        <!-- Botão para enviar formulário -->
                        <button type="submit" class="btn btn-primary">Consultar</button>
                    </div>
                </form>
            </div>

        </div> <!-- Fim container dos formulários -->
    </div> <!-- Fim container principal -->
</body>
</html>