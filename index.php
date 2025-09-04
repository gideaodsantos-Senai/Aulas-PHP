<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
    <link rel="stylesheet" href="../aulaPHP/_css.css">
</head>

<body>
    <form method="post" enctype="multipart/form-data"> 
        <div class="container">
            <fieldset>
                <legend>Dados do Usuario</legend>
                <div>
                    <div class="nome">
                        Nome:<input name="nome" class="info" type="text" placeholder= "Digite seu nome">
                        <br>
                    </div>

                    <div class="nascimento">
                        Data de nascimento:<input name="data" class="info" type="date">
                        <br>
                    </div>

                    <div class="telefone">
                        Telefone:<input name="telefone" class="info" type="number" placeholder= "Digite seu Telefone">
                        <br>
                    </div>

                    <div class="endereco">
                        Endereço:<input name="endereco" class="info" type="text" placeholder= "Digite seu Endereço">
                        <br>
                    </div>
    
                </div>

            </fieldset>

            <fieldset class="dados">
                <legend>Dados Horas e Pagamento</legend>
                <div>
                    <div class="horas">
                        Horas Trabalhas:<input name="horas" class="info" type="number" placeholder= "Digite suas Horas Trabalhadas">
                        <br>
                    </div>

                    <div class="salario">
                        Quanto recebe por Hora:<input name="salario" class="info" type="number" placeholder= "Digite quanto recebe por hora">
                        <br>
                    </div>

                    <div class= "selecArquivo">
                        Selecione o arquivo <br>
                        <input type="file" name="arquivo"> <br> <br>
                    </div>

            </fieldset>
        </div>

        <input style="border: 0cap;"  class="enviar" type="submit">

    </form>

</body>

</html>