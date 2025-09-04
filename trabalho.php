<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabalho Formulario</title>
    <link rel="stylesheet" href="main.css">
</head>

<body>

    <form method="post" enctype="multipart/form-data">
        <div class="container">
            <fieldset>
                <legend>Dados do Usuario</legend>
                <div>

                    <div class="nome">
                        ID:<input name="id" class="info" type="int" placeholder="Digite seu ID">
                        <br>
                    </div>

                    <div class="nome">
                        Nome:<input name="nome" class="info" type="text" placeholder="Digite seu nome">
                        <br>
                    </div>

                    <div class="nascimento">
                        CPF<input name="cpf" class="info" type="text" placeholder="Digite seu CPF">
                        <br>
                    </div>

                    <div class="telefone">
                        RG<input name="rg" class="info" type="text" placeholder="Digite seu RG">
                        <br>
                    </div>

                    <div class="endereco">
                        Endereço:<input name="endereco" class="info" type="text" placeholder="Digite seu Endereço">
                        <br>
                    </div>

                    <div class="endereco">
                        Bairro:<input name="bairro" class="info" type="text" placeholder="Digite seu Bairro">
                        <br>
                    </div>

                    <div class="endereco">
                        CEP<input name="cep" class="info" type="text" placeholder="Digite seu CEP">
                        <br>
                    </div>

                    <input style="border: 0cap;" class="enviar" type="submit">

                </div>

            </fieldset>

            <?php

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id = $_POST["id"];
                $nome = $_POST["nome"];
                $cpf = $_POST["cpf"];
                $rg = $_POST["rg"];
                $endereco = $_POST["endereco"];
                $bairro = $_POST["bairro"];
                $cep = $_POST["cep"];
            }

            $servername = "localhost";
            $database = "banco01";
            $username = "root";
            $password = "";

            $conn = mysqli_connect(
                $servername,
                $username,
                $password,
                $database
            );

            if (!$conn) {
                die("Falha na conexão: " . mysqli_connect_error());
            }
            echo "Conectado com sucesso";


            $sql = "insert into trabalhoformulario (
        idpessoanova,
        pessoanova_nome,
        pessoanova_cpf,
        pessoanova_rg,
        pessoanova_endereco ,
        pessoanova_bairro,
        pessoanova_cep
        ) values (
            '$id',
            '$nome',
            '$cpf',
            '$rg',
            '$endereco',
            '$bairro',
            '$cep'
        );";

            if (mysqli_query($conn, $sql)) {
                echo "<br>Comando executado com sucesso";
            } else {
                echo "Error: " . $sql . "<br>" . mysqli_error($conn);
            }

            mysqli_close($conn);

            ?>

</body>

</html>