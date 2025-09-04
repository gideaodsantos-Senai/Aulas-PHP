<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informações</title> 
    <link rel="stylesheet" href="../aulaPHP/_css2.css">
</head>
<body>
    <form method="POST" action="informacoes.php">
        Pesquisar Nome: <input name="pesquisar1" type="text">
        Pesquisar Número: <input name="pesquisar2" type="number">
        Pesquisar Sálario: <input type="number" name="salario" >
         <input name="enviar" type="submit">
         <br><br>
    </form>
<?php
$archive = "arquivoE.txt";

    if ($_SERVER["REQUEST_METHOD"] == "POST"){

        $pesquisar1 = $_POST["pesquisar1"];
        $pesquisar2 = $_POST["pesquisar2"];
        $salario1 = $_POST["salario"];
      
        
    if (file_exists($archive)) {
        $linhas = file($archive);
        $dados_linhas = [];
        $max_campos = 0;

        // Processa todas as linhas
        foreach ($linhas as $linha) {
            $dados = explode('|', trim($linha));
            $dados_linhas[] = $dados;
            if (count($dados) > $max_campos) {
                $max_campos = 8;
            }
        }

        // Gera a tabela única
        echo "<table border='1' cellpadding='8' cellspacing='0'>";

        // Cabeçalhos genéricos
        echo "<tr>";
            for ($i = 1; $i <= $max_campos; $i++) {
            echo "<th>Campo $i</th>";
        }
        echo "</tr>";

        // Linha de dados
        foreach ($dados_linhas as $linha_dados) {
            
            echo "<tr>";
            if($pesquisar1 == $linha_dados[0] || $pesquisar1 == null && $pesquisar2 == $linha_dados[4] || $pesquisar2 == null || $salario1 == $linha_dados[7] || $salario1 == null && $linha_dados[7] >= 5000) {
        
            for ($i = 0; $i < $max_campos; $i++) {
                $valor = isset($linha_dados[$i]) ? htmlspecialchars($linha_dados[$i]) : '';
                echo "<td>$valor</td>"; 

                
                //faz mostrar a img
                if($i == 6){
                    echo "<td><img src='$valor' width='100px'></td>";
                }
            
            }
            echo "</tr>";
        }
        }
        echo "</table>";
    } else {
        echo "Arquivo não encontrado.";
    }
}
    

    // if (file_exists($archive)) {
    //     $pesquisar = $_GET["pesquisar"];
    //     foreach ($dados_linhas as $linha_dados) {
            
    //     } if ($pesquisar == "pesquisar") {
    //             echo $i;
    //     }
    // }

    ?>
    </body>
</html>