<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela</title>

    <style>
        body {
            background-image: linear-gradient(90deg, #d8d8d8, #fffbcfff, #d8d8d8);
        }

        fieldset {
            border: none;
        }

        legend {
            font-size: 38px;
            text-align: center;
            color: #664300;
        }

        img {
            width: 40px;
            height: 40px;
        }

        table {
            display: flex;
            justify-self: center;
            border-radius: 10px;
            border: 7px #f9bd5c;
            border-style: inset;
            text-align: center;
        }

        th {
            border: 2px solid #a87b05;
            background-color: #664300;
            color: #000000ff;
        }

        td {
            border: 2px solid #a87b05;
            background-color: #a87b05;
        }

        .text {
            display: flex;
            justify-self: center;
            text-align: center;
        }
    </style>
</head>

<body>

</body>

</html>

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
echo "<p class='text'>Conectado com sucesso</p>";

// Mostrar a tabela no site
$sql = "select * from trabalhoroupa";
$resultado = mysqli_query($conn, $sql) or die("Erro ao retornar dados");

// Loop para ler todos os regristos
$registro = mysqli_fetch_array($resultado);
echo "<fieldset>";
echo "<legend>Tabela de Roupas <img src='roupa.png'></legend>";
echo "<table>";

echo "<th>";
echo "ID";
echo "</th>";

echo "<th>";
echo "Marca";
echo "</th>";

echo "<th>";
echo "Logo";
echo "</th>";

echo "<th>";
echo "Categoria";
echo "</th>";

echo "<th>";
echo "Preço";
echo "</th>";

echo "<th>";
echo "Estoque";
echo "</th>";
while ($linha = mysqli_fetch_assoc($resultado)) {

    echo "<tr>";

    echo "<td>";
    echo $linha['idpessoa'];
    echo "</td>";



    echo "<td>";
    echo $linha['marca'];
    echo '</td>';



    echo '<td>';
    echo $linha['logo'];
    echo '</td>';



    echo '<td>';
    echo $linha['categoria'];
    echo '</td>';



    echo '<td>';
    echo $linha['preco'];
    echo '</td>';



    echo '<td>';
    echo $linha['estoque'];
    echo '</td>';

    echo "</tr>";
}
echo "</fieldset";
echo "</table>";

if (mysqli_query($conn, $sql)) {
    echo "<p class='text'>Comando executado com sucesso</p>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
mysqli_close($conn);


?>