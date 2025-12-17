<?php
$con = mysqli_connect("localhost", "root", "", "biblioteca");

if (!$con) {
    die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
}

if (isset($_GET['id_emprestimo']) && isset($_GET['id_livro'])) {
    $idEmprestimo = (int)$_GET['id_emprestimo'];
    $idLivro = (int)$_GET['id_livro'];

    // 1. Atualiza o status do livro para 'Disponivel'
    $sql_update_livro = "UPDATE livros SET status = 'Disponivel' WHERE idlivros = '$idLivro'";
    $resultado_livro = mysqli_query($con, $sql_update_livro);
    
    if ($resultado_livro) {
        // Agora, remova o registro de empréstimo (ou marque como devolvido)
        $sql_delete_emprestimo = "DELETE FROM emprestimos WHERE idemprestimos = '$idEmprestimo'";
        // Se você não quiser deletar o histórico, comente a linha acima e adicione uma coluna 'status' ao emprestimo
        // e mude o status para 'Devolvido'.
        $resultado_emprestimo = mysqli_query($con, $sql_delete_emprestimo);

        if ($resultado_emprestimo) {
            echo "<script>alert('Devolução registrada com sucesso! Livro disponível novamente.'); window.location.href='lista_emprestimo.php';</script>";
        } else {
             echo "<script>alert('Erro ao finalizar o registro de empréstimo: " . mysqli_error($con) . "'); window.location.href='lista_emprestimo.php';</script>";
        }

    } else {
        echo "<script>alert('Erro ao atualizar o status do livro: " . mysqli_error($con) . "'); window.location.href='lista_emprestimo.php';</script>";
    }

    mysqli_close($con);

} else {
    echo "<script>alert('Parâmetros de devolução inválidos.'); window.location.href='lista_emprestimo.php';</script>";
}
?>