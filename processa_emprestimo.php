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