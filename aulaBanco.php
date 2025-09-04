<?php

$servername = "localhost";
$database = "banco01";
$username = "root";
$password = "";

//Criar Conexão
$conn = mysqli_connect($servername, $username,
                      $password, $database);

//Verificar conexão
if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}

echo "Conectado com sucesso";

$sql = "insert into a2 (
    idperson,
    username,
    idade
)values (
    '1',
    'Gideao',
    '17'
);" ;


if (mysqli_query($conn, $sql)) {
    echo "<br>Comando executado com sucesso";
} else {
    echo "Error: " . $sql . "<br>" .mysqli_error($conn);
}

mysqli_close($conn);
?>