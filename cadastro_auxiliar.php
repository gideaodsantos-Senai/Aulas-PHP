<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca - Cadastro Auxiliar</title>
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
            mb-4;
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
    </style>
</head>

<body>
    <?php
    $conn = mysqli_connect("localhost", "root", "", "biblioteca");
    if (!$conn) {
        die("Erro na conexão: " . mysqli_connect_error());
    }

    $mensagem = "";

    // Processar Cadastro de Autor
    if (isset($_POST['cadastrar_autor'])) {
        $nome = mysqli_real_escape_string($conn, $_POST['nome']);
        $nacionalidade = mysqli_real_escape_string($conn, $_POST['nacionalidade']);
        $biografia = mysqli_real_escape_string($conn, $_POST['biografia']);
        $nascimento = $_POST['nascimento'];
        $site = mysqli_real_escape_string($conn, $_POST['site']);

        $sql = "INSERT INTO autor (
                nome,
                nacionalidade,
                biografia,
                nascimento,
                site
                ) VALUES (
                '$nome',
                '$nacionalidade', 
                '$biografia', 
                '$nascimento', 
                '$site')";

        $mensagem = mysqli_query($conn, $sql) ?
            "<div class='alert alert-success'>Autor cadastrado com sucesso!</div>" :
            "<div class='alert alert-danger'>Erro ao cadastrar autor: " . mysqli_error($conn) . "</div>";
    }

    // Processar Cadastro de Editora
    if (isset($_POST['cadastrar_editora'])) {
        $nome = mysqli_real_escape_string($conn, $_POST['nome_ed']);
        $nacionalidade = mysqli_real_escape_string($conn, $_POST['nacionalidade_ed']);
        $dataFunda = $_POST['dataFunda'];
        $biografia = mysqli_real_escape_string($conn, $_POST['biografia_ed']);

        $sql = "INSERT INTO editora (
                nome, 
                nacionalidade, 
                dataFunda, 
                biografia
                ) VALUES (
                '$nome', 
                '$nacionalidade', 
                '$dataFunda', 
                '$biografia')";

        $mensagem = mysqli_query($conn, $sql) ?
            "<div class='alert alert-success'>Editora cadastrada com sucesso!</div>" :
            "<div class='alert alert-danger'>Erro ao cadastrar editora: " . mysqli_error($conn) . "</div>";
    }
    ?>

    <div class="container mt-4 mb-5">
        <a href="inicio.html" class="link-voltar mb-3 d-inline-block">&larr; Voltar para o Início</a>

        <?= $mensagem ?>

        <div class="row">
            <div class="col-lg-6">
                <div class="card card-form">
                    <div class="card-header text-white text-center py-3" style="background-color: var(--cor-escura);">
                        <h4 class="mb-0">Cadastrar Autor</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nome Completo</label>
                                <input type="text" name="nome" class="form-control" maxlength="100"
                                    placeholder="Nome Completo" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nacionalidade</label>
                                <input type="text" name="nacionalidade" class="form-control" placeholder="Nacionalidade"
                                    maxlength="45">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Data de Nascimento</label>
                                <input type="date" name="nascimento" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Site Oficial/Rede Social</label>
                                <input type="url" name="site" class="form-control" placeholder="https://"
                                    maxlength="200">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Biografia Curta</label>
                                <textarea name="biografia" class="form-control" rows="3" maxlength="280"></textarea>
                                <div class="form-text">Máximo 280 caracteres.</div>
                            </div>
                            <button type="submit" name="cadastrar_autor" class="btn btn-custom w-100 btn-lg">Salvar
                                Autor</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card card-form">
                    <div class="card-header text-white text-center py-3" style="background-color: var(--cor-escura);">
                        <h4 class="mb-0">Cadastrar Editora</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nome da Editora</label>
                                <input type="text" name="nome_ed" class="form-control" maxlength="100"
                                    placeholder="Editora" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nacionalidade/Sede</label>
                                <input type="text" name="nacionalidade_ed" class="form-control"
                                    placeholder="Nacionalidade" maxlength="45">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Data de Fundação</label>
                                <input type="date" name="dataFunda" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Sobre a Editora</label>
                                <textarea name="biografia_ed" class="form-control" rows="7" maxlength="300"></textarea>
                                <div class="form-text">Máximo 300 caracteres.</div>
                            </div>
                            <button type="submit" name="cadastrar_editora" class="btn btn-custom w-100 btn-lg">Salvar
                                Editora</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php mysqli_close($conn); ?>
</body>

</html>