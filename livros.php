<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca - Catálogo</title>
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
            font-family: 'Segoe UI', sans-serif;
        }

        .header-catalogo {
            background-color: var(--cor-escura);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-bottom: 4px solid var(--cor-acento);
        }

        /* Tabela Personalizada */
        .table-custom thead th {
            background-color: var(--cor-media);
            color: white;
            border: none;
        }

        .table-custom tbody tr:hover {
            background-color: rgba(128, 143, 18, 0.1);
            /* Cor de acento bem clara */
        }

        /* Badges de Status */
        .badge-disponivel {
            background-color: var(--cor-media);
            color: white;
        }

        .badge-indisponivel {
            background-color: #dc3545;
            color: white;
        }

        /* Vermelho padrão para indisponível */

        a.link-voltar {
            color: var(--cor-media);
            text-decoration: none;
            font-weight: bold;
            padding: 10px;
            display: inline-block;
        }

        a.link-voltar:hover {
            color: var(--cor-acento);
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <a href="inicio.html" class="link-voltar mb-2">&larr; Voltar para o Início</a>

        <div class="header-catalogo text-center">
            <h1 class="mb-0">Catálogo de Livros e Disponibilidade</h1>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom table-striped mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="py-3 px-4">Título do Livro</th>
                                <th class="py-3">Autor</th>
                                <th class="py-3">Editora</th>
                                <th class="py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $con = mysqli_connect("localhost", "root", "", "biblioteca");

                            if ($con) {
                                $sql = "SELECT 
                                            c.titulo, 
                                            a.nome AS nome_autor, 
                                            e.nome AS nome_editora,
                                            l.status
                                        FROM livros l
                                        INNER JOIN cadastrol c ON l.cadastroL_idcadastroL = c.idcadastroL
                                        INNER JOIN autor a ON c.autor_idautor = a.idautor
                                        INNER JOIN editora e ON c.editora_ideditora = e.ideditora
                                        ORDER BY l.idlivros DESC";

                                $consulta = mysqli_query($con, $sql);

                                if (mysqli_num_rows($consulta) > 0) {
                                    while ($linha = mysqli_fetch_array($consulta)) {
                                        echo "<tr>";
                                        echo "<td class='px-4 fw-semibold'>" . $linha['titulo'] . "</td>";
                                        echo "<td>" . $linha['nome_autor'] . "</td>";
                                        echo "<td>" . $linha['nome_editora'] . "</td>";

                                        // Lógica visual para o status com Badges do Bootstrap
                                        $classeBadge = ($linha['status'] == 'Disponivel') ? 'badge-disponivel' : 'badge-indisponivel';

                                        echo "<td class='text-center'><span class='badge rounded-pill $classeBadge px-3 py-2'>" . $linha['status'] . "</span></td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='text-center py-4 text-muted'>Nenhum livro no acervo.</td></tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>