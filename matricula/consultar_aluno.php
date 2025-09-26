<?php
$host = "localhost";
$port = 3303;
$user = "root";
$password = "alunolab"; 
$dbname = "matricula_escolar";

// Cria a conexão
$con = new mysqli($host, $user, $password, $dbname, $port);

// Verifica erro na conexão
if ($con->connect_error) {
    die("Falha na conexão: " . $con->connect_error);
}

// Executa consulta SQL
$sql = "SELECT * FROM aluno";
$result = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Alunos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 20px auto;
            background-color: #f4f4f4;
            padding: 20px;
            border-radius: 8px;
        }
        h1 {
            text-align: center;
            color: #0B3C61;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background-color: #0B3C61;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #eaeaea;
        }
        .btn {
            text-decoration: none;
            color: white;
            padding: 6px 10px;
            border-radius: 4px;
            display: inline-block;
        }
        .btn-atualizar {
            background-color: #007bff;
        }
        .btn-atualizar:hover {
            background-color: #0056b3;
        }
        .btn-remover {
            background-color: #dc3545;
            margin-left: 5px;
        }
        .btn-remover:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <h1>Alunos Cadastrados</h1>

    <?php
    if ($result && $result->num_rows > 0) {
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>Nome</th>
                <th>CPF</th>
                <th>Data de Nascimento</th>
                <th>Sexo</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>ID Endereço</th>
                <th>Ações</th>
              </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["id_aluno"] . "</td>
                    <td>" . htmlspecialchars($row["nome"]) . "</td>
                    <td>" . htmlspecialchars($row["cpf"]) . "</td>
                    <td>" . htmlspecialchars($row["data_nasc"]) . "</td>
                    <td>" . htmlspecialchars($row["sexo"]) . "</td>
                    <td>" . htmlspecialchars($row["email"]) . "</td>
                    <td>" . htmlspecialchars($row["telefone"]) . "</td>
                    <td>" . htmlspecialchars($row["id_endereco"]) . "</td>
                    <td>
                        <a class='btn btn-atualizar' href='editar_aluno.php?id=" . $row["id_aluno"] . "'>Atualizar</a>
                        <a class='btn btn-remover' href='remover_aluno.php?id=" . $row["id_aluno"] . "' onclick=\"return confirm('Tem certeza que deseja remover este aluno?');\">Remover</a>
                    </td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Nenhum aluno encontrado.</p>";
    }

    $con->close();
    ?>

    <p style="margin-top: 20px;"><a href="index.html" style="background-color: #28a745; padding: 8px 12px; color: white; border-radius: 4px; text-decoration: none;">⬅ Voltar ao sistema</a></p>
</body>
</html>
