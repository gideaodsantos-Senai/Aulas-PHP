<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cadastro de Agência Bancária</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous" />
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgb(0 0 0 / 0.1);
        }

        fieldset {
            border: none;
            padding: 0;
            margin: 0;
        }

        legend {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 25px;
            color: #0d6efd;
            text-align: center;
        }

        .form-label {
            font-weight: 600;
            color: #212529;
        }

        .form-control {
            border: 1.5px solid #ced4da;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 6px rgba(13, 110, 253, 0.4);
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
            padding: 14px 0;
            font-weight: 600;
            border-radius: 10px;
            font-size: 1.2rem;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }

        .inicio {
            max-width: 600px;
            margin: 20px auto;
            text-align: left;
        }

        .inicio a {
            text-decoration: none;
            color: #0d6efd;
            font-weight: 600;
            font-size: 1rem;
            transition: color 0.3s ease;
        }

        .inicio a:hover {
            color: #0a58ca;
        }

        .alert {
            max-width: 600px;
            margin: 20px auto;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
        }
    </style>
</head>

<body>
    <div class="inicio">
        <a href="index.php">&larr; Início</a>
    </div>

    <div class="container">
        <form method="post" enctype="multipart/form-data" novalidate>
            <fieldset>
                <legend>Cadastro de Agência</legend>

                <div class="mb-3">
                    <label for="numero" class="form-label">Número da Agência:</label>
                    <input type="text" class="form-control" name="numero" id="numero"
                        placeholder="Digite o número da agência EX: 000-000-00" required />
                </div>

                <div class="form-group">
                    <label for="instituicao">Instituição</label>
                    <select name="instituicao" id="instituicao" class="form-select">

                        <?php
                        $sv = "localhost";
                        $user = "root";
                        $pass = "";
                        $db = "bancaria";

                        $con = mysqli_connect($sv, $user, $pass, $db);

                        $resulta = "select * from instituicao";
                        $consulta = mysqli_query($con, $resulta);

                        while ($linha = mysqli_fetch_array($consulta)) {
                            echo "<option value='" . $linha['nome'] . "'>" . $linha['nome'] . "</option>";
                        }

                        mysqli_close($con);

                        ?>

                    </select>
                    <br>
                </div>

                <div class="mb-3">
                    <label for="endereco" class="form-label">Endereço:</label>
                    <textarea class="form-control" name="endereco" id="endereco" rows="3"
                        placeholder="Digite o endereço completo da agência" required></textarea>
                </div>

                <div class="form-group">
                    <label for="idinstituicao">ID da Instituição</label>
                    <select name="idinstituicao" id="idinstituicao" class="form-select">

                        <?php
                        $sv = "localhost";
                        $user = "root";
                        $pass = "";
                        $db = "bancaria";

                        $con = mysqli_connect($sv, $user, $pass, $db);

                        $resulta = "select * from instituicao";
                        $consulta = mysqli_query($con, $resulta);

                        while ($linha = mysqli_fetch_array($consulta)) {
                            echo "<option value='" . $linha['idinstituicao'] . "'>" . $linha['idinstituicao'] . "</option>";
                        }

                        mysqli_close($con);

                        ?>

                    </select>
                    <br>
                </div>

                <button type="submit" class="btn btn-primary">Cadastrar Agência</button>
            </fieldset>
        </form>
    </div>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>

</body>

<?php
$servername = "localhost";
$database = "bancaria";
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
echo "<p class='text'>Conectado com Sucesso</p>";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = $_POST["numero"];
    $instituicao = $_POST["instituicao"];
    $endereco = $_POST["endereco"];
    $idinstituicao = $_POST["idinstituicao"];

    $sql = "insert into agencia (
                numero,
                instituicao,
                endereco,
                instituicao_idinstituicao
                ) values (
                '$numero',
                '$instituicao',
                '$endereco',
                '$idinstituicao'            
                ); ";


    if (mysqli_query($conn, $sql)) {
        echo "<p class='text'>Comando executado com sucesso</p>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
    mysqli_close($conn);


}

?>

</html>