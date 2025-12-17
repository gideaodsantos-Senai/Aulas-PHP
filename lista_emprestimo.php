<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Relatório de Empréstimos</title>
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

        .header-catalogo {
            background-color: var(--cor-escura);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-bottom: 4px solid var(--cor-acento);
        }

        .table-custom thead th {
            background-color: var(--cor-media);
            color: white;
            border: none;
        }

        a.link-voltar {
            color: var(--cor-media);
            text-decoration: none;
            font-weight: bold;
            padding: 10px;
            display: inline-block;
        }
        .btn-devolver {
            background-color: #ffc107;
            color: var(--cor-escura);
            border: none;
            padding: 5px 10px;
            font-size: 0.9rem;
        }

        .btn-devolver:hover {
            background-color: #e0a800;
            color: var(--cor-escura);
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <a href="inicio.html" class="link-voltar mb-2">&larr; Voltar para o Início</a>

        <div class="header-catalogo text-center">
            <h1 class="mb-0">Relatório de Empréstimos</h1>
            <p class="mb-0 text-white-50">Status calculado: Prazo máximo de 10 dias entre datas</p>
            <p class="mb-0 text-white-50">Registros de empréstimos ativos. Ao Devolver, o registro é removido e o livro devolvido.
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom table-striped mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="py-3 px-4">Leitor</th>
                                <th class="py-3">Livro</th>
                                <th class="py-3 text-center">Data Empréstimo</th>
                                <th class="py-3 text-center">Data Devolução</th>
                                <th class="py-3 text-center">Situação</th>
                                <th class="py-3 text-center">Ação</th>
                            </tr>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $con = mysqli_connect("localhost", "root", "", "biblioteca");

                            if ($con) {
                                $sql = "SELECT e.idemprestimos, e.data_emprestimo, e.data_devolucao, u.nome, c.titulo, l.idlivros
                                        FROM emprestimos e
                                        JOIN usuarios u ON e.usuario_idusuario = u.idusuario
                                        JOIN livros l ON e.livros_idlivros = l.idlivros
                                        JOIN cadastrol c ON l.cadastroL_idcadastroL = c.idcadastroL
                                        ORDER BY e.data_emprestimo ASC";

                                $consulta = mysqli_query($con, $sql);

                                if (mysqli_num_rows($consulta) > 0) {
                                    while ($linha = mysqli_fetch_array($consulta)) {

                                        $dataEmp = strtotime($linha['data_emprestimo']);
                                         $dataDevPrev = strtotime($linha['data_devolucao']);
                                        $dataDev = strtotime($linha['data_devolucao']);

                                        $diferencaSegundos = $dataDev - $dataEmp;

                                        $diasCorridos = floor($diferencaSegundos / 86400);

                                        // LÓGICA DO LIMITE DE 10 DIAS
                                        if ($diasCorridos > 10) {
                                            $textoStatus = "Em atraso";
                                            $classeBadge = "bg-danger"; // Vermelho
                                            $detalhe = "<br><small>Levou " . $diasCorridos . " dias</small>";
                                        } else {
                                            $textoStatus = "Em dia";
                                            $classeBadge = "bg-success"; // Verde
                                            $detalhe = "<br><small>Levou " . $diasCorridos . " dias</small>";
                                        }

                                        echo "<tr>";
                                        echo "<td class='px-4 fw-semibold'>" . $linha['nome'] . "</td>";
                                        echo "<td>" . $linha['titulo'] . "</td>";
                                        // Formata as datas para o padrão brasileiro (Dia/Mês/Ano)
                                        echo "<td class='text-center'>" . date('d/m/Y', $dataEmp) . "</td>";
                                        echo "<td class='text-center'>" . date('d/m/Y', $dataDevPrev) . "</td>";
                                        echo "<td class='text-center'><span class='badge rounded-pill $classeBadge px-3 py-2'>" . $textoStatus . "</span>$detalhe</td>";
                                        // Botão de Devolver com os IDs
                                        echo "<td class='text-center'>";
                                        echo "<a href='processa_devolucao.php?id_emprestimo=" . $linha['idemprestimos'] . "&id_livro=" . $linha['idlivros'] . "' 
                                              class='btn btn-devolver btn-sm rounded-pill'
                                              onclick=\"return confirm('Tem certeza que deseja registrar a devolução de " . addslashes($linha['titulo']) . "?')\">Devolver</a>";
                                        echo "</td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center py-4'>Nenhum registro de empréstimo encontrado.</td></tr>";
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