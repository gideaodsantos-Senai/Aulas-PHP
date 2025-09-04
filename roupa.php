<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roupa</title>
    <link rel="stylesheet" href="roupa.css">


</head>

<style>
    img {
        width: 30px;
        height: 30px;
    }

    .planta {
        height: 300px;
        width: 100px;
    }

    body {
        background-image: linear-gradient(90deg, #d8d8d8, #ffffffff, #d8d8d8);
        background-attachment: fixed;
        background-repeat: no-repeat;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    html {
        width: 100%;
        height: 87%;
    }

    .info {

        justify-content: center;
        border-style: inset;
        border-color: #a87b05;
        border-radius: 10px;
        height: 20px;
        width: 300px;
        text-align: center;
    }

    fieldset {
        background-image: linear-gradient(90deg, #ffffffff, #fff8f6ff, #f0fdfbff, #fff8f6ff, #ffffffff);
        background-attachment: fixed;
        color: rgb(0, 0, 0);
        display: flex;
        justify-content: center;
        text-align: center;
        height: 30%;
        width: 0%;
        border-style: inset;
        border-width: 7px;
        border-radius: 15px;
        border-color: #a87b05;
    }

    .container {
        display: flex;
        justify-content: center;
        flex-direction: column;
    }

    fieldset legend {
        color: #664300;
        font-family: brush script mt;
        font-size: 32px;
    }

    .enviar {
        border: 4px;
        border-style: inset;
        border-radius: 10px;
        border-color: #a87b05;
        background-color: #f0fdfbff;
        justify-self: center;
        height: 30px;
        width: 100px;
    }


    ::placeholder {
        color: #a87b05;
        display: flex;
        text-align: center;
    }
</style>

<body>
    <form method="post" enctype="multipart/form-data">
        <div class="container">
            <fieldset><img class="planta" src="planta.webp" alt="">
                <legend><img src="vestido.png" alt="">Sistema de Roupas<img src="roupa.png" alt=""></legend>
                <div>

                    <div class="marca">
                        Marca:<input name="marca" class="info" type="int" placeholder="Digite a Marca">
                        <br>
                    </div>

                    <div class="tamanho">
                        Tamanho:<input name="tamanho" class="info" type="text" placeholder="Digite o Tamanho">
                        <br>
                    </div>

                    <div class="logo">
                        Logo:<input name="logo" class="info" type="text" placeholder="Digite a Logo">
                        <br>
                    </div>

                    <div class="categoria">
                        Categoria:<input name="categoria" class="info" type="text" placeholder="Categoria da Roupa">
                        <br>
                    </div>

                    <div class="preco">
                        Preço:<input name="preco" class="info" type="text" placeholder="Preço">
                        <br>
                    </div>

                    <div class="estoque">
                        Estoque:<input name="estoque" class="info" type="text" placeholder="Digite o Estoque">
                        <br>
                    </div>

                    <input class="enviar" type="submit" required>

                </div>

            </fieldset>


            <?php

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

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $marca = $_POST["marca"];
                $tamanho = $_POST["tamanho"];
                $logo = $_POST["logo"];
                $categoria = $_POST["categoria"];
                $preco = $_POST["preco"];
                $estoque = $_POST["estoque"];

                // Inserir dados na tabela
                //         $sql = "insert into trabalhoroupa (
                //     marca,
                //     tamanho,
                //     logo,
                //     categoria,
                //     preco,
                //     estoque
                //     ) values (
                //      '$marca',
                //      '$tamanho',
                //      '$logo',
                //      '$categoria',
                //      '$preco',
                //      '$estoque'
                //  );";
                
                // // Mostrar a tabela no site
                // $sql = "select * from trabalhoroupa";
                // $resultado = mysqli_query($conn, $sql) or die("Erro ao retornar dados");

                // // Loop para ler todos os regristos
                // $registro = mysqli_fetch_array($resultado);

                // while ($linha = mysqli_fetch_assoc($resultado)) {
                //     echo $linha['idpessoa'];
                //     echo $linha['marca'];
                //     echo $linha['logo'];
                //     echo $linha['categoria'];
                //     echo $linha['preco'];
                //     echo $linha['estoque'];
                // }
                // mysqli_close($conn);

                if (mysqli_query($conn, $sql)) {
                    echo "<br>Comando executado com sucesso";
                } else {
                    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
                }
                mysqli_close($conn);
            }

            ?>
</body>

</html>