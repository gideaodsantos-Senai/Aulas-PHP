<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="arquivos/">
</head>
<style>
    * {
        text-align: center;
    }
    table {
        background-color:rgb(216, 216, 216);
    }
</style>

<body>
    <form method="post">
        <div>
            <input type="text" name="Nome" placeholder="Nome" required>
        </div>
        <div>
            <input type="email" name="email" placeholder="Email" required>
        </div>
        <div>
            <input type="tel" name="telefonefilho" placeholder="Celular" required>
        </div>
        <div>
            <input type="tel" name="telefonemae" placeholder="Celular da Mãe ou Pai">
        </div>
        <div>
            <input type="password" name="senha" placeholder="Senha" required>
        </div>
        <div>
            <input type="number" name="RG" placeholder="Digite seu CPF" maxlength="13" required>
        </div>
        <div>
            <select name="lista" text="País" required>
                <option>Selecione uma opção</option>
                <option value="Afghanistan">Afeganistão</option>
                <option value="Åland Islands">Ilhas Aland</option>
                <option value="Albania">Albânia</option>
                <option value="Algeria">Argélia</option>
                <option value="American Samoa">Samoa Americana</option>
                <option value="Andorra">Andorra</option>
                <option value="Angola">Angola</option>
               <option value="Zimbabwe">Zimbábue</option>
            </select>
        </div>
        <input type="submit" name="Cadastro" value="Cadastrar">
    </form>

    <?php
    if($_SERVER["REQUEST_METHOD"]=='POST'){
        $nome = $_POST["Nome"];
        $email = $_POST["email"];
        $tel1 = $_POST["telefonefilho"];
        $tel2 = $_POST["telefonemae"];
        $senha = $_POST["senha"];
        $rg = $_POST["RG"];
        $pais = $_POST["lista"];
    
        $linha = "$nome | $email | $tel1 | $tel2 | $senha | $rg | $pais \n";
    
        file_put_contents("arquivos/registros.txt", $linha, FILE_APPEND);
    }

    $arquivo = "arquivos/registros.txt";

    if (file_exists($arquivo)) {
        $linhas = file($arquivo);
        $dados_linhas = [];
        $max_campos = 0;

        // Processa todas as linhas
        foreach ($linhas as $linha) {
            $dados = explode('|', trim($linha));
            $dados_linhas[] = $dados;
            if (count($dados) > $max_campos) {
                $max_campos = count($dados);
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
            for ($i = 0; $i < $max_campos; $i++) {
                $valor = isset($linha_dados[$i]) ? htmlspecialchars($linha_dados[$i]) : '';
                echo "<td>$valor</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "Arquivo não encontrado.";
    }
    ?>
</body>
</html>