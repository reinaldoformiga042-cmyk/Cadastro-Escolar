<?php
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $host = "localhost";
    $port = 3303;
    $user = "root";
    $password = "alunolab"; 
    $dbname = "matricula_escolar";

    // Cria conexão
    $con = new mysqli($host, $user, $password, $dbname, $port);

    if ($con->connect_error) {
        die("Erro de conexão: " . $con->connect_error);
    }

    // Apaga o aluno pelo ID
    $sql = "DELETE FROM aluno WHERE id_aluno = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Aluno removido com sucesso!'); window.location.href='consultar_aluno.php';</script>";
    } else {
        echo "<script>alert('Erro ao remover aluno.'); window.history.back();</script>";
    }

    $stmt->close();
    $con->close();
} else {
    echo "<script>alert('ID não informado.'); window.history.back();</script>";
}
