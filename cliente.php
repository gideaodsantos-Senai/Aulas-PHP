<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cadastro de Cliente</title>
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
    </style>
</head>

<body>
    <div class="inicio">
        <a href="index.php">&larr; Início</a>
    </div>

    <div class="container">
        <form method="post" action="" novalidate>
            <fieldset>
                <legend>Cadastro de Cliente</legend>

                <div class="mb-3">
                    <label for="nome" class="form-label">Nome Completo:</label>
                    <input type="text" class="form-control" name="nome" id="nome"
                        placeholder="Digite o nome completo do cliente" required />
                </div>

                <div class="mb-3">
                    <label for="nascimento" class="form-label">Data de Nascimento:</label>
                    <input type="date" class="form-control" name="nascimento" id="nascimento" required />
                </div>

                <div class="mb-3">
                    <label for="endereco" class="form-label">Endereço:</label>
                    <textarea class="form-control" name="endereco" id="endereco" rows="3"
                        placeholder="Digite o endereço completo (rua, número, bairro, cidade, CEP)" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="cpf" class="form-label">CPF:</label>
                    <input type="text" class="form-control" name="cpf" id="cpf"
                        placeholder="Digite o CPF (ex: 000.000.000-00)" pattern="\d{3}\.\d{3}\.\d{3}-\d{2}"
                        title="Formato: 000.000.000-00" required />
                </div>

                <div class="mb-3">
                    <label for="telefone" class="form-label">Telefone:</label>
                    <input type="tel" class="form-control" name="telefone" id="telefone"
                        placeholder="Digite o telefone (ex: (11) 99999-9999)"
                        pattern="\(?\d{2}\)?[-.\s]?\d{4,5}[-.\s]?\d{4}" title="Formato: (11) 99999-9999" required />
                </div>

                <button type="submit" class="btn btn-primary">Cadastrar Cliente</button>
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
    $nome = $_POST["nome"];
    $nascimento = $_POST["nascimento"];
    $endereco = $_POST["endereco"];
    $cpf = $_POST["cpf"];
    $telefone = $_POST["telefone"];

    $sql = "insert into correncliente (
                nome,
                nascimento,
                endereco,
                cpf,
                telefone
                ) values (
                '$nome',
                '$nascimento',
                '$endereco',
                '$cpf',
                '$telefone'            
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