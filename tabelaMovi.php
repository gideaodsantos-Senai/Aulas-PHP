<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela de Movimentação</title>
    <!-- Bootstrap CSS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container my-4">
        <fieldset class="mb-3 p-3 border rounded">
            <div class="inicio mb-3">
                <a href="index.php" class="btn btn-primary">Inicio</a>
            </div>
        </fieldset>

        <?php
        $servername = "localhost";
        $database = "bancaria";
        $username = "root";
        $password = "";
        $conn = mysqli_connect($servername, $username, $password, $database);
        if (!$conn) {
            die("<div class='alert alert-danger'>Falha na conexão: " . mysqli_connect_error() . "</div>");
        }
        echo "<div class='alert alert-success'>Conectado com sucesso</div>";
        $sql = " select movimentacao.idmovimentacao,
		movimentacao.contabancaria_idcontabancaria,
		correncliente.nome,
		movimentacao.descricao,
        movimentacao.valor,
        movimentacao.formapagamento,
        movimentacao.data,
        movimentacao.hora
from
		movimentacao
inner join correncliente on movimentacao.idmovimentacao = correncliente.idcorrencliente;";

        $resultado = mysqli_query($conn, $sql) or die("<div class='alert alert-danger'>Erro ao retornar dados</div>");
        echo "<fieldset class='border p-3 rounded'>";
        echo "<legend class='float-none w-auto px-2'>Tabela de Movimentação</legend>";
        echo "<div class='table-responsive'>";
        echo "<table class='table table-striped table-bordered'>";
        echo "<thead class='table-dark'>";
        echo "<tr>";
        echo "<th>ID da Movimentação</th>";
        echo "<th>ID da Conta Bancária</th>";
        echo "<th>Nome do Cliente</th>";
        echo "<th>Descrição</th>";
        echo "<th>Valor</th>";
        echo "<th>Forma de Pagamento</th>";
        echo "<th>Data</th>";
        echo "<th>Hora</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        while ($linha = mysqli_fetch_assoc($resultado)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($linha['idmovimentacao']) . "</td>";
            echo "<td>" . htmlspecialchars($linha['contabancaria_idcontabancaria']) . "</td>";
            echo "<td>" . htmlspecialchars($linha['nome']) . "</td>";
            echo "<td>" . htmlspecialchars($linha['descricao']) . "</td>";
            echo "<td>" . htmlspecialchars($linha['valor']) . "</td>";
            echo "<td>" . htmlspecialchars($linha['formapagamento']) . "</td>";
            echo "<td>" . htmlspecialchars($linha['data']) . "</td>";
            echo "<td>" . htmlspecialchars($linha['hora']) . "</td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
        echo "</div>"; // table-responsive
        echo "</fieldset>";
        if (mysqli_query($conn, $sql)) {
            echo "<div class='alert alert-success mt-3'>Comando executado com sucesso</div>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . $sql . "<br>" . mysqli_error($conn) . "</div>";
        }
        mysqli_close($conn);
        ?>
    </div>
    <!-- Bootstrap Bundle JS (Popper + Bootstrap JS) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>