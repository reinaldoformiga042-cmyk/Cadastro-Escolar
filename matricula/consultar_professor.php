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

// Executa consulta SQL para pegar todos os professores
$sql = "SELECT * FROM professor";
$result = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Professores</title>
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
        .btn-voltar {
            background-color: #28a745;
            color: white;
            padding: 8px 14px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            font-weight: bold;
        }
        .btn-voltar:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <h1>Professores Cadastrados</h1>

    <?php
    if ($result && $result->num_rows > 0) {
        echo "<table>";
        echo "<tr>
                <th>ID Professor</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Ações</th>
              </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . htmlspecialchars($row["id_prof"]) . "</td>
                    <td>" . htmlspecialchars($row["nome"]) . "</td>
                    <td>" . htmlspecialchars($row["email"]) . "</td>
                    <td>
                        <a class='btn-atualizar' href='editar_professor.php?id=" . $row["id_prof"] . "'>Atualizar</a>
                        <form method='POST' action='remover_professor.php' style='display:inline;' onsubmit='return confirm(\"Deseja realmente remover este professor?\");'>
                            <input type='hidden' name='id_prof' value='" . $row["id_prof"] . "'>
                            <button type='submit' class='btn-remover'>Remover</button>
                        </form>
                    </td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Nenhum professor encontrado.</p>";
    }

    $con->close();
    ?>

    <p style="margin-top: 20px;">
        <a href="index.html" class="btn-voltar">⬅ Voltar ao sistema</a>
    </p>
</body>
</html>