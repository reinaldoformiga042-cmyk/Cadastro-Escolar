<?php
$host = "localhost";
$port = 3303;
$user = "root";
$password = "alunolab"; 
$dbname = "matricula_escolar";

$con = new mysqli($host, $user, $password, $dbname, $port);
if ($con->connect_error) {
    die("Falha na conexão: " . $con->connect_error);
}

$sql = "SELECT * FROM turma";
$result = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Turmas</title>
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
        a, .btn-atualizar {
            text-decoration: none;
            color: white;
            background-color: #007bff;
            padding: 6px 10px;
            border-radius: 4px;
            display: inline-block;
            margin-right: 5px;
        }
        a:hover, .btn-atualizar:hover {
            background-color: #0056b3;
        }
        button.btn-remover {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 4px;
            cursor: pointer;
        }
        button.btn-remover:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <h1>Turmas Cadastradas</h1>

    <?php
    if ($result && $result->num_rows > 0) {
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>ID Curso</th>
                <th>Código</th>
                <th>Turno</th>
                <th>Ano</th>
                <th>Semestre</th>
                <th>Vagas</th>
                <th>Ações</th>
              </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["id_turma"] . "</td>
                    <td>" . htmlspecialchars($row["id_curso"]) . "</td>
                    <td>" . htmlspecialchars($row["codigo"]) . "</td>
                    <td>" . htmlspecialchars($row["turno"]) . "</td>
                    <td>" . htmlspecialchars($row["ano"]) . "</td>
                    <td>" . htmlspecialchars($row["semestre"]) . "</td>
                    <td>" . htmlspecialchars($row["vagas"]) . "</td>
                    <td>
                        <a class='btn-atualizar' href='editar_turma.php?id=" . $row["id_turma"] . "'>Atualizar</a>
                        <form method='POST' action='remover_turma.php' style='display:inline;' onsubmit='return confirm(\"Deseja realmente remover esta turma?\");'>
                            <input type='hidden' name='id_turma' value='" . $row["id_turma"] . "'>
                            <button type='submit' class='btn-remover'>Remover</button>
                        </form>
                    </td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Nenhuma turma encontrada.</p>";
    }
    $con->close();
    ?>

    <p style="margin-top: 20px;"><a href="index.html" style="background-color: #28a745; color:white; padding: 8px 12px; border-radius: 4px; text-decoration:none;">⬅ Voltar ao sistema</a></p>
</body>
</html>