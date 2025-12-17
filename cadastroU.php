<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca - Cadastro de Usuários</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --cor-escura: #042608;
            --cor-media: #2a5c0b;
            --cor-acento: #808f12;
        }

        body {
            background-color: #f4f6f4;
            color: var(--cor-escura);
        }

        .card-form {
            border-top: 5px solid var(--cor-media);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-custom {
            background-color: var(--cor-media);
            color: white;
            border: none;
        }

        .btn-custom:hover {
            background-color: var(--cor-acento);
            color: var(--cor-escura);
        }

        .form-control:focus {
            border-color: var(--cor-media);
            box-shadow: 0 0 0 0.25rem rgba(42, 92, 11, 0.25);
        }

        a.link-voltar {
            color: var(--cor-media);
            text-decoration: none;
            font-weight: bold;
        }

        a.link-voltar:hover {
            color: var(--cor-acento);
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <a href="inicio.html" class="link-voltar mb-3 d-inline-block">&larr; Voltar para o Início</a>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card card-form">
                    <div class="card-header text-white text-center py-3" style="background-color: var(--cor-escura);">
                        <h3 class="mb-0">Cadastro de Usuário</h3>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="nome" class="form-label fw-bold">Nome Completo</label>
                                <input type="text" class="form-control" id="nome" name="nome"
                                    placeholder="Nome Completo" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">E-mail</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="E-mail"
                                    required>
                            </div>

                            <div class="mb-4">
                                <label for="obs" class="form-label fw-bold">Observação</label>
                                <textarea class="form-control" id="obs" name="obs" rows="2"
                                    placeholder="Observação sobre o Usuário" required></textarea>
                            </div>

                            <div class="d-grid">
                                <input type="submit" value="Cadastrar Usuário" class="btn btn-custom btn-lg">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    $servername = "localhost";
    $database = "biblioteca";
    $username = "root";
    $password = "";

    $conn = mysqli_connect($servername, $username, $password, $database);

    if ($conn && $_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["nome"];
        $email = $_POST["email"];
        $obs = $_POST["obs"];

        $sql = "INSERT INTO usuarios (nome, email, obs) VALUES ('$nome', '$email', '$obs')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Usuário cadastrado com sucesso!'); window.location.href='inicio.html';</script>";
        } else {
            echo "<div class='container mt-3 alert alert-danger'>Erro: " . mysqli_error($conn) . "</div>";
        }
        mysqli_close($conn);
    }
    ?>
</body>

</html>