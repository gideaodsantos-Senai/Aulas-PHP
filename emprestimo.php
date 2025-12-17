<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Realizar Empréstimo</title>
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

        a.link-voltar {
            color: var(--cor-media);
            text-decoration: none;
            font-weight: bold;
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
                        <h3 class="mb-0">Novo Empréstimo</h3>
                    </div>
                    <div class="card-body p-4">
                        <form action="processa_emprestimo.php" method="POST">

                            <div class="mb-3">
                                <label class="form-label fw-bold">Usuário:</label>
                                <select name="usuario" class="form-select" required>
                                    <option value="" disabled selected>Selecione...</option>
                                    <?php
                                    $con = mysqli_connect("localhost", "root", "", "biblioteca");
                                    if ($con) {
                                        $sqlUsers = "SELECT * FROM usuarios";
                                        $resUsers = mysqli_query($con, $sqlUsers);
                                        while ($u = mysqli_fetch_array($resUsers)) {
                                            echo "<option value='" . $u['idusuario'] . "'>" . $u['nome'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Livro Disponível:</label>
                                <select name="livro" class="form-select" required>
                                    <option value="" disabled selected>Selecione...</option>
                                    <?php
                                    if ($con) {
                                        $sqlLivros = "SELECT l.idlivros, c.titulo 
                                                      FROM livros l
                                                      JOIN cadastrol c ON l.cadastroL_idcadastroL = c.idcadastroL
                                                      WHERE l.status = 'Disponivel'";
                                        $resLivros = mysqli_query($con, $sqlLivros);
                                        while ($l = mysqli_fetch_array($resLivros)) {
                                            echo "<option value='" . $l['idlivros'] . "'>" . $l['titulo'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Data Empréstimo:</label>
                                    <input type="date" name="data_emprestimo" class="form-control"
                                        value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Data Devolução (Previsão ou Entrega):</label>
                                    <input type="date" name="data_devolucao" class="form-control"
                                        value="<?php echo date('Y-m-d', strtotime('+10 days')); ?>" required>
                                    <div class="form-text text-danger">Regra da biblioteca: Limite máximo de 10 dias.
                                    </div>
                                </div>

                                <div class="d-grid mt-3">
                                    <input type="submit" value="Salvar Empréstimo" class="btn btn-custom btn-lg">
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    $con = mysqli_connect("localhost", "root", "", "biblioteca");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $idUsuario = $_POST['usuario'];
        $idLivro = $_POST['livro'];
        // Pega exatamente as datas que você definiu no formulário
        $dataEmp = $_POST['data_emprestimo'];
        $dataDev = $_POST['data_devolucao'];

        // Salva no banco exatamente como você digitou
        $sql = "INSERT INTO emprestimos (usuario_idusuario, livros_idlivros, data_emprestimo, data_devolucao) 
            VALUES ('$idUsuario', '$idLivro', '$dataEmp', '$dataDev')";

        mysqli_query($con, $sql);

        // Atualiza status do livro
        mysqli_query($con, "UPDATE livros SET status = 'Indisponivel' WHERE idlivros = '$idLivro'");

        echo "<script>alert('Empréstimo salvo!'); window.location.href='inicio.html';</script>";
    }
    ?>
</body>

</html>