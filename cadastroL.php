<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca - Cadastro de Livros</title>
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

        .form-control:focus,
        .form-select:focus {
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
    <?php
    // Conexão unificada para evitar erros de variáveis indefinidas ($con vs $conn)
    $conn = mysqli_connect("localhost", "root", "", "biblioteca");
    if (!$conn) {
        die("<div class='alert alert-danger'>Falha na conexão: " . mysqli_connect_error() . "</div>");
    }
    ?>

    <div class="container mt-5 mb-5">
        <a href="inicio.html" class="link-voltar mb-3 d-inline-block">&larr; Voltar para o Início</a>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card card-form">
                    <div class="card-header text-white text-center py-3" style="background-color: var(--cor-escura);">
                        <h3 class="mb-0">Cadastro de Livros</h3>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="titulo" class="form-label fw-bold">Título do Livro</label>
                                <input type="text" class="form-control" id="titulo" name="titulo"
                                    placeholder="Digite o título do livro" required>
                            </div>

                            <div class="mb-3">
                                <label for="autor" class="form-label fw-bold">Autor</label>
                                <select name="autor" id="autor" class="form-select" required>
                                    <option value="" selected disabled>Selecione um autor...</option>
                                    <?php
                                    $consulta = mysqli_query($conn, "SELECT idautor, nome FROM autor ORDER BY nome ASC");
                                    while ($linha = mysqli_fetch_array($consulta)) {
                                        echo "<option value='" . $linha['idautor'] . "'>" . $linha['nome'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="editora" class="form-label fw-bold">Editora</label>
                                <select name="editora" id="editora" class="form-select" required>
                                    <option value="" selected disabled>Selecione uma editora...</option>
                                    <?php
                                    $consulta = mysqli_query($conn, "SELECT ideditora, nome FROM editora ORDER BY nome ASC");
                                    while ($linha = mysqli_fetch_array($consulta)) {
                                        echo "<option value='" . $linha['ideditora'] . "'>" . $linha['nome'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="data" class="form-label fw-bold">Data de Publicação</label>
                                <input type="date" class="form-control" id="data" name="data" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-custom btn-lg">Cadastrar Livro</button>
                            </div>
                        </form>

                        <div class="mt-3">
                            <?php
                            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                                $titulo = mysqli_real_escape_string($conn, $_POST["titulo"]);
                                $idAutor = $_POST["autor"]; // Recebe o ID diretamente do Select
                                $idEditora = $_POST["editora"]; // Recebe o ID diretamente do Select
                                $data = $_POST["data"];

                                // Inserção na tabela cadastrol utilizando os IDs selecionados
                                $sql = "INSERT INTO cadastrol (titulo, autor_idautor, editora_ideditora, anoPubli) 
                                        VALUES ('$titulo', '$idAutor', '$idEditora', '$data')";

                                if (mysqli_query($conn, $sql)) {
                                    $novoIdCadastro = mysqli_insert_id($conn);

                                    // Inserção na tabela livros (Acervo)
                                    $sql2 = "INSERT INTO livros (cadastroL_idcadastroL, status) VALUES ('$novoIdCadastro', 'Disponivel')";

                                    if (mysqli_query($conn, $sql2)) {
                                        echo "<div class='alert alert-success'>Livro cadastrado com sucesso no sistema e acervo!</div>";
                                    } else {
                                        echo "<div class='alert alert-danger'>Erro ao inserir no acervo: " . mysqli_error($conn) . "</div>";
                                    }
                                } else {
                                    echo "<div class='alert alert-danger'>Erro ao cadastrar dados do livro: " . mysqli_error($conn) . "</div>";
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php mysqli_close($conn); ?>
</body>

</html>